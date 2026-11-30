<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'section' => Page::SECTION_HISTORY,
            'title' => $title,
            'slug' => Str::slug($title),
            'summary' => fake()->sentence(),
            'body' => "## Seção\n\n".fake()->paragraph(),
            'position' => 0,
            'is_published' => true,
        ];
    }

    public function institutional(): static
    {
        return $this->state(['section' => Page::SECTION_INSTITUTIONAL]);
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false]);
    }
}
