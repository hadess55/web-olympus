<?php

namespace Database\Factories;

use App\Models\Technology;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Technology>
 */
class TechnologyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'category' => fake()->randomElement(array_keys(Technology::CATEGORIES)),
            'iconify_icon' => 'logos:vue',
            'logo_path' => null,
            'badge_color' => fake()->randomElement(array_keys(Technology::BADGE_COLOR_OPTIONS)),
            'invert_on_dark' => false,
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    public function unfeatured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => false,
        ]);
    }
}
