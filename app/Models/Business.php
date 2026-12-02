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

    /**
     * @return array<int, array{label: string, done: bool, hint: string}>
     */
    public function profileCompletionChecklist(): array
    {
        $hasHours = false;
        $structured = $this->opening_hours_structured;
        if (is_array($structured) && is_array($structured['days'] ?? null)) {
            foreach ($structured['days'] as $intervals) {
                if (is_array($intervals) && $intervals !== []) {
                    $hasHours = true;
                    break;
                }
            }
        }
        if (! $hasHours) {
            $hasHours = is_string($this->opening_hours) && trim($this->opening_hours) !== '';
        }

        $hasImages = $this->relationLoaded('images')
            ? $this->images->isNotEmpty()
            : (array_key_exists('images_count', $this->getAttributes()) ? ((int) $this->images_count > 0) : $this->images()->exists());

        return [
            [
                'label' => 'Descrição da empresa',
                'done' => is_string($this->description) && trim($this->description) !== '',
                'hint' => 'Conte o que sua empresa faz e o que a diferencia.',
            ],
            [
                'label' => 'Logo',
                'done' => is_string($this->logo_path) && trim($this->logo_path) !== '',
                'hint' => 'Ajuda clientes a reconhecer sua marca rapidamente.',
            ],
            [
                'label' => 'Fotos da empresa',
                'done' => $hasImages,
                'hint' => 'Adicione fotos do espaço, produtos ou equipe.',
            ],
            [
                'label' => 'Telefone ou WhatsApp',
                'done' => (is_string($this->phone) && trim($this->phone) !== '') || (is_string($this->whatsapp) && trim($this->whatsapp) !== ''),
                'hint' => 'Facilite o contato direto de quem encontrou sua empresa.',
            ],
            [
                'label' => 'Endereço completo',
                'done' => (is_string($this->address) && trim($this->address) !== '') && (is_string($this->city) && trim($this->city) !== ''),
                'hint' => 'Endereço e cidade ajudam no mapa e nas buscas locais.',
            ],
            [
                'label' => 'Horário de funcionamento',
                'done' => $hasHours,
                'hint' => 'Mostre quando você está aberto e evite visitas perdidas.',
            ],
        ];
    }

    public function profileCompletionPercent(): int
    {
        $items = $this->profileCompletionChecklist();
        $total = count($items);

        if ($total === 0) {
            return 100;
        }

        $done = count(array_filter($items, fn ($item) => $item['done']));

        return (int) round(($done / $total) * 100);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
