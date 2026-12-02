<?php

namespace App\Models;

use App\Enums\BusinessReviewStatus;
use App\Enums\BusinessStatus;
use App\Services\Business\OpeningHoursEvaluator;
use App\Support\WhatsApp;
use Carbon\CarbonInterface;
use Database\Factories\BusinessFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Business extends Model
{
    /** @use HasFactory<BusinessFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'address',
        'neighborhood',
        'city',
        'state',
        'phone',
        'whatsapp',
        'email',
        'website',
        'instagram',
        'facebook',
        'opening_hours',
        'opening_hours_structured',
        'logo_path',
        'latitude',
        'longitude',
        'osm_type',
        'osm_id',
        'overture_id',
        'source',
        'source_url',
        'status',
        'is_claimed',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => BusinessStatus::class,
            'is_claimed' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'osm_id' => 'integer',
            'opening_hours_structured' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Business $business) {
            $business->images()->get()->each->delete();
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(BusinessReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(BusinessReview::class)->where('status', BusinessReviewStatus::APPROVED);
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(BusinessCorrection::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(BusinessClaim::class);
    }

    public function responsibles(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function posts(): HasMany
    {
        return $this->hasMany(BusinessPost::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(BusinessImage::class)->orderBy('position');
    }

    public function logoUrl(): ?string
    {
        return $this->logo_path ? Storage::disk('public')->url($this->logo_path) : null;
    }

    public function mapsDirectionsUrl(): ?string
    {
        if ($this->latitude !== null && $this->longitude !== null) {
            return 'https://www.google.com/maps/dir/?api=1&destination='.$this->latitude.','.$this->longitude;
        }

        $query = collect([$this->address, $this->neighborhood, $this->city, $this->state])
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->implode(', ');

        return $query !== '' ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query) : null;
    }

    public function shareUrl(): string
    {
        return route('guide.show', $this);
    }

    /**
     * @return array{state:string,label:string,detail:?string,is_open:bool}
     */
    public function openingStatus(?CarbonInterface $now = null): array
    {
        return app(OpeningHoursEvaluator::class)->forBusiness($this, $now);
    }

    public function isClaimed(): bool
    {
        return $this->is_claimed;
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'empresa';
        }

        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function whatsappUrl(): ?string
    {
        return WhatsApp::url($this->whatsapp, "Olá! Encontrei a {$this->name} no Tem em Jarinu.");
    }

    public static function safeUrl(?string $url): ?string
    {
        return $url && Str::startsWith($url, ['http://', 'https://']) ? $url : null;
    }

    public static function urlLabel(string $url): string
    {
        $host = Str::of((string) parse_url($url, PHP_URL_HOST))->replaceStart('www.', '');
        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return in_array((string) $host, ['instagram.com', 'facebook.com'], true) && $path !== ''
            ? '@'.Str::before($path, '/')
            : (string) $host;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
