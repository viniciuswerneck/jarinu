<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'created_by',
        'title',
        'slug',
        'description',
        'starts_at',
        'ends_at',
        'location_name',
        'address',
        'neighborhood',
        'price_info',
        'organizer',
        'contact',
        'link',
        'image_path',
        'is_published',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(function (Event $event) {
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }
        });
    }

    public static function uniqueSlug(string $title, Carbon $startsAt, ?int $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($title, 60, '')) ?: 'evento';
        $base .= '-'.$startsAt->format('Y-m-d');
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @param  Builder<Event>  $query
     * @return Builder<Event>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @param  Builder<Event>  $query
     * @return Builder<Event>
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        $startOfMonth = now()->startOfMonth();

        return $query->where(function ($query) use ($startOfMonth) {
            $query->where('ends_at', '>=', $startOfMonth)
                ->orWhere(fn ($query) => $query->whereNull('ends_at')->where('starts_at', '>=', $startOfMonth));
        });
    }

    /**
     * @param  Builder<Event>  $query
     * @return Builder<Event>
     */
    public function scopePast(Builder $query): Builder
    {
        $startOfMonth = now()->startOfMonth();

        return $query->where(function ($query) use ($startOfMonth) {
            $query->where('ends_at', '<', $startOfMonth)
                ->orWhere(fn ($query) => $query->whereNull('ends_at')->where('starts_at', '<', $startOfMonth));
        });
    }

    public function isPast(): bool
    {
        return $this->ends_at
            ? $this->ends_at->isPast()
            : $this->starts_at->lt(now()->startOfDay());
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    public function linkUrl(): ?string
    {
        return $this->link && Str::startsWith($this->link, ['http://', 'https://']) ? $this->link : null;
    }

    public function dateLabel(): string
    {
        $start = $this->starts_at->locale('pt_BR');

        if (! $this->ends_at) {
            return $start->translatedFormat('l, j \\d\\e F').', às '.self::hourLabel($start);
        }

        $end = $this->ends_at->locale('pt_BR');

        if ($start->isSameDay($end)) {
            return $start->translatedFormat('l, j \\d\\e F').', das '.self::hourLabel($start).' às '.self::hourLabel($end);
        }

        return $start->translatedFormat('j \\d\\e F').' a '.$end->translatedFormat('j \\d\\e F');
    }

    private static function hourLabel(Carbon $time): string
    {
        return $time->minute === 0 ? $time->format('G\\h') : $time->format('G\\hi');
    }

    public function mapUrl(): string
    {
        $query = collect([$this->location_name, $this->address, $this->neighborhood, 'Jarinu - SP'])->filter()->implode(', ');

        return 'https://www.openstreetmap.org/search?query='.rawurlencode($query);
    }

    public function toIcs(): string
    {
        $escape = fn (?string $value) => str_replace(['\\', ';', ',', "\r\n", "\n"], ['\\\\', '\;', '\\,', '\\n', '\\n'], (string) $value);
        $format = fn (Carbon $date) => $date->copy()->utc()->format('Ymd\\THis\\Z');
        $end = $this->ends_at ?? $this->starts_at->copy()->addHours(2);

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Tem em Jarinu//Agenda//PT-BR',
            'CALSCALE:GREGORIAN',
            'BEGIN:VEVENT',
            'UID:evento-'.$this->id.'@'.parse_url((string) config('app.url'), PHP_URL_HOST),
            'DTSTAMP:'.$format(now()),
            'DTSTART:'.$format($this->starts_at),
            'DTEND:'.$format($end),
            'SUMMARY:'.$escape($this->title),
            'DESCRIPTION:'.$escape(Str::limit($this->description, 500)),
            'LOCATION:'.$escape(collect([$this->location_name, $this->address, 'Jarinu - SP'])->filter()->implode(', ')),
            'URL:'.route('events.show', $this),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $lines)."\r\n";
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
