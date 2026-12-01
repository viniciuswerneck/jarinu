<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\BusinessImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessImage>
 */
class BusinessImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'path' => 'business-images/'.fake()->uuid().'.jpg',
            'variants' => null,
            'alt_text' => null,
            'position' => 0,
        ];
    }
}
