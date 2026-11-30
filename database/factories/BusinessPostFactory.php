<?php

namespace Database\Factories;

use App\Enums\BusinessPostStatus;
use App\Enums\BusinessPostType;
use App\Models\Business;
use App\Models\BusinessPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessPost>
 */
class BusinessPostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'body' => fake()->paragraph(),
            'type' => BusinessPostType::NEWS,
            'status' => BusinessPostStatus::PUBLISHED,
            'published_at' => now(),
        ];
    }
}
