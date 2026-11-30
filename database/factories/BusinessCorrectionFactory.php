<?php

namespace Database\Factories;

use App\Enums\BusinessCorrectionStatus;
use App\Models\Business;
use App\Models\BusinessCorrection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessCorrection>
 */
class BusinessCorrectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'message' => fake()->sentence(8),
            'status' => BusinessCorrectionStatus::PENDING,
        ];
    }
}
