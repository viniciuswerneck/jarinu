<?php

namespace App\Models;

use App\Enums\ClassifiedStatus;
use Database\Factories\ClassifiedFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Classified extends Model
{
    /** @use HasFactory<ClassifiedFactory> */
    use HasFactory;

    public const MAX_IMAGES = 5;

    public const LIFETIME_DAYS = 30;

    public const RENEW_WINDOW_DAYS = 7;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'neighborhood',
        'city',
        'whatsapp',
        'phone',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'published_at',
        'expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ClassifiedStatus::class,
            'price' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Classified $classified) {
            $classified->images()->get()->each->delete();
        });
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug(Str::limit($title, 60, '')) ?: 'anuncio';

        do {
            $slug = $base.'-'.Str::lower(Str::random(6));
        } while (static::query()->where('slug', $slug)->exists());

        return $slug;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ClassifiedImage::class)->orderBy('position')->orderBy('id');
    }

    public function coverImage(): HasOne
    {
        return $this->hasOne(ClassifiedImage::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @param  Builder<Classified>  $query
     * @return Builder<Classified>
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', ClassifiedStatus::PUBLISHED)
            ->where('expires_at', '>', now());
    }

    public function isVisible(): bool
    {
        return $this->status === ClassifiedStatus::PUBLISHED && $this->expires_at?->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->status === ClassifiedStatus::PUBLISHED && ! $this->expires_at?->isFuture();
    }

    public function canBeRenewed(): bool
    {
        return $this->status === ClassifiedStatus::PUBLISHED
            && $this->expires_at !== null
            && $this->expires_at->lte(now()->addDays(self::RENEW_WINDOW_DAYS));
    }

    public function formattedPrice(): string
    {
        return $this->price === null
            ? 'A combinar'
            : 'R$ '.number_format((float) $this->price, 2, ',', '.');
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->whatsapp);

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) <= 11) {
            $digits = '55'.$digits;
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode("Olá! Vi seu anúncio \"{$this->title}\" no Portal de Jarinu.");
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
