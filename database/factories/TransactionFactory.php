<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'expense',
            'category_id' => fn (array $attributes) => Category::factory()->state([
                'user_id' => $attributes['user_id'],
                'type' => $attributes['type'],
            ]),
            'amount' => fake()->numberBetween(1, 500) * 1000,
            'date' => fake()->dateTimeBetween('-3 months'),
            'description' => fake()->sentence(3),
            'notes' => null,
        ];
    }

    /**
     * Indicate that the transaction is income.
     */
    public function income(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'income',
        ]);
    }

    /**
     * Indicate that the transaction has no category.
     */
    public function uncategorised(): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => null,
        ]);
    }
}
