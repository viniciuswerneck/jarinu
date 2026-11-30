<?php

namespace App\Services\Osm;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use Illuminate\Support\Str;

class OverpassBusinessImporter
{
    /**
     * @var array<string, string>
     */
    private const TAG_CATEGORY_MAP = [
        'pharmacy' => 'farmacias',
        'bakery' => 'padarias',
        'restaurant' => 'restaurantes',
        'fast_food' => 'alimentacao',
        'cafe' => 'alimentacao',
        'bar' => 'alimentacao',
        'supermarket' => 'mercados',
        'convenience' => 'mercados',
        'doctors' => 'saude',
        'clinic' => 'saude',
        'hospital' => 'saude',
        'dentist' => 'saude',
        'veterinary' => 'pet-shop',
        'car_repair' => 'automotivo',
        'fuel' => 'automotivo',
        'school' => 'educacao',
        'hairdresser' => 'beleza-e-estetica',
        'beauty' => 'beleza-e-estetica',
        'clothes' => 'moda-e-acessorios',
        'hardware' => 'construcao-e-reforma',
    ];

    /**
     * @param  array<int, array<string, mixed>>  $elements
     * @return array{imported: int, updated: int, ignored: int}
     */
    public function importElements(array $elements): array
    {
        $imported = 0;
        $updated = 0;
        $ignored = 0;

        foreach ($elements as $element) {
            $tags = $element['tags'] ?? [];
            $name = trim((string) ($tags['name'] ?? ''));

            if ($name === '') {
                $ignored++;

                continue;
            }

            $osmType = (string) ($element['type'] ?? '');
            $osmId = $element['id'] ?? null;

            if ($osmType === '' || $osmId === null) {
                $ignored++;

                continue;
            }

            $osmId = (int) $osmId;
            $existing = Business::query()
                ->where('osm_type', $osmType)
                ->where('osm_id', $osmId)
                ->first();

            $attributes = $this->mapAttributes($element, $tags, $name);

            if ($existing) {
                $existing->fill($attributes);
                $existing->save();
                $updated++;
            } else {
                $attributes['osm_type'] = $osmType;
                $attributes['osm_id'] = $osmId;
                $attributes['slug'] = $this->generateUniqueSlug($name);
                $attributes['status'] = BusinessStatus::PUBLISHED;
                $attributes['is_claimed'] = false;
                Business::query()->create($attributes);
                $imported++;
            }
        }

        return [
            'imported' => $imported,
            'updated' => $updated,
            'ignored' => $ignored,
        ];
    }

    /**
     * @param  array<string, mixed>  $element
     * @param  array<string, mixed>  $tags
     * @return array<string, mixed>
     */
    private function mapAttributes(array $element, array $tags, string $name): array
    {
        $lat = $element['lat'] ?? ($element['center']['lat'] ?? null);
        $lon = $element['lon'] ?? ($element['center']['lon'] ?? null);

        $street = trim((string) ($tags['addr:street'] ?? ''));
        $number = trim((string) ($tags['addr:housenumber'] ?? ''));
        $address = trim($street.($number !== '' ? ', '.$number : ''));

        return [
            'category_id' => $this->resolveCategoryId($tags),
            'name' => $name,
            'description' => $this->nullableString($tags['description'] ?? null),
            'address' => $address !== '' ? $address : null,
            'neighborhood' => $this->nullableString($tags['addr:suburb'] ?? $tags['addr:neighbourhood'] ?? null),
            'city' => $this->nullableString($tags['addr:city'] ?? null) ?? 'Jarinu',
            'state' => $this->nullableString($tags['addr:state'] ?? null) ?? 'SP',
            'phone' => $this->nullableString($tags['phone'] ?? $tags['contact:phone'] ?? null),
            'whatsapp' => $this->nullableString($tags['contact:whatsapp'] ?? null),
            'email' => $this->nullableString($tags['email'] ?? $tags['contact:email'] ?? null),
            'website' => $this->nullableString($tags['website'] ?? $tags['contact:website'] ?? null),
            'instagram' => $this->nullableString($tags['contact:instagram'] ?? null),
            'facebook' => $this->nullableString($tags['contact:facebook'] ?? null),
            'opening_hours' => $this->nullableString($tags['opening_hours'] ?? null),
            'latitude' => $lat !== null ? (float) $lat : null,
            'longitude' => $lon !== null ? (float) $lon : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $tags
     */
    private function resolveCategoryId(array $tags): ?int
    {
        $candidates = [
            $tags['shop'] ?? null,
            $tags['amenity'] ?? null,
            $tags['tourism'] ?? null,
            $tags['office'] ?? null,
            $tags['craft'] ?? null,
        ];

        foreach ($candidates as $value) {
            if (! is_string($value) || $value === '') {
                continue;
            }

            $slug = self::TAG_CATEGORY_MAP[$value] ?? null;
            if ($slug === null) {
                continue;
            }

            $category = Category::query()
                ->where('type', 'guide')
                ->where('slug', $slug)
                ->first();

            if ($category) {
                return $category->id;
            }
        }

        return null;
    }

    private function nullableString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'empresa';
        }

        $slug = $base;
        $suffix = 2;

        while (Business::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
