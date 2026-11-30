<?php

namespace Database\Factories;

use App\Enums\BusinessReviewStatus;
use App\Models\Business;
use App\Models\BusinessReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessReview>
 */
class BusinessReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'user_id' => User::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(),
            'status' => BusinessReviewStatus::PENDING,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => BusinessReviewStatus::APPROVED, 'reviewed_at' => now()]);
    }
}
