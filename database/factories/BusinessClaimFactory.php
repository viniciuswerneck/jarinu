<?php

namespace Database\Factories;

use App\Enums\BusinessClaimStatus;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessClaim>
 */
class BusinessClaimFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'user_id' => User::factory(),
            'responsible_name' => fake()->name(),
            'responsible_email' => fake()->safeEmail(),
            'responsible_phone' => fake()->phoneNumber(),
            'proof' => fake()->sentence(),
            'message' => fake()->optional()->sentence(),
            'status' => BusinessClaimStatus::PENDING,
            'is_new_business' => false,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ];
    }
}
