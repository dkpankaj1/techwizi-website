<?php

namespace Database\Factories;

use App\Models\KnowledgeBaseEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KnowledgeBaseEntry>
 */
class KnowledgeBaseEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement([
                'services',
                'contact',
                'business',
                'process',
            ]),
            'question' => fake()->sentence(),
            'answer' => fake()->paragraph(),
            'is_active' => true,
        ];
    }

    /**
     * Mark the entry as inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
