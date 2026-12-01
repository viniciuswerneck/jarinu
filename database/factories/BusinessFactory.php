<?php

namespace Database\Factories;

use App\Enums\BusinessStatus;
use App\Models\Business;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Business>
 */
class BusinessFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->optional()->sentence(),
            'address' => fake()->optional()->streetAddress(),
            'neighborhood' => fake()->optional()->citySuffix(),
            'city' => 'Jarinu',
            'state' => 'SP',
            'phone' => fake()->optional()->phoneNumber(),
            'whatsapp' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->safeEmail(),
            'website' => fake()->optional()->url(),
            'instagram' => null,
            'facebook' => null,
            'opening_hours' => null,
            'opening_hours_structured' => null,
            'logo_path' => null,
            'latitude' => null,
            'longitude' => null,
            'osm_type' => null,
            'osm_id' => null,
            'status' => BusinessStatus::PUBLISHED,
            'is_claimed' => false,
        ];
    }
}
