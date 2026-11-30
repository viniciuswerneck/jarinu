<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));
        $startsAt = now()->addDays(fake()->numberBetween(2, 40))->setTime(19, 0);

        return [
            'category_id' => Category::factory()->state(['type' => 'event']),
            'title' => $title,
            'slug' => Str::slug($title).'-'.$startsAt->format('Y-m-d'),
            'description' => fake()->paragraph(),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
            'location_name' => 'Praça da Matriz',
            'is_published' => true,
            'is_featured' => false,
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false]);
    }
}
