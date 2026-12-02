<?php

namespace App\Models;

use Database\Factories\BusinessImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BusinessImage extends Model
{
    /** @use HasFactory<BusinessImageFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'business_id',
        'path',
        'variants',
        'alt_text',
        'position',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'variants' => 'array',
            'position' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(function (BusinessImage $image) {
            $paths = [$image->path];

            if (is_array($image->variants)) {
                foreach ($image->variants as $variant) {
                    if (is_string($variant) && $variant !== '') {
                        $paths[] = $variant;
                    }
                }
            }

            Storage::disk('public')->delete(array_values(array_unique(array_filter($paths))));
        });
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function url(?string $variant = null): string
    {
        $path = $this->path;

        if ($variant !== null && is_array($this->variants) && is_string($this->variants[$variant] ?? null)) {
            $path = $this->variants[$variant];
        }

        return Storage::disk('public')->url($path);
    }
}
