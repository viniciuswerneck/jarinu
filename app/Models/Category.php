<?php

namespace App\Models;

use App\Support\CategoryStyle;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public const TYPES = [
        'guide' => 'Guia',
        'classified' => 'Classificados',
        'event' => 'Agenda',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'type',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    /**
     * @return array{bg: string, soft: string, text: string, ring: string, bar: string, icon: string}
     */
    public function style(): array
    {
        return CategoryStyle::for($this);
    }
}
