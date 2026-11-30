<?php

namespace Database\Factories;

use App\Enums\ClassifiedStatus;
use App\Models\Category;
use App\Models\Classified;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Classified>
 */
class ClassifiedFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory()->state(['type' => 'classified']),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 5000),
            'neighborhood' => 'Centro',
            'city' => 'Jarinu',
            'whatsapp' => '(11) 90000-0000',
            'phone' => null,
            'status' => ClassifiedStatus::PENDING,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => ClassifiedStatus::PUBLISHED,
            'published_at' => now()->subDay(),
            'expires_at' => now()->addDays(Classified::LIFETIME_DAYS - 1),
        ]);
    }
}
