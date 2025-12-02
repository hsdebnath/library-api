<?php

namespace Database\Factories;

use App\Enums\RentalStatus;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BookRental>
 */
class BookRentalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rentedAt = fake()->dateTimeBetween('-30 days', 'now');
        $dueDate = (clone $rentedAt)->modify('+14 days');

        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'rented_at' => $rentedAt,
            'due_date' => $dueDate,
            'extensions_count' => 0,
            'returned_at' => null,
            'status' => RentalStatus::Active,
        ];
    }

    /**
     * Indicate that the rental has been extended.
     */
    public function extended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RentalStatus::Extended,
            'extensions_count' => 1,
            'due_date' => (clone $attributes['rented_at'])->modify('+21 days'),
        ]);
    }

    /**
     * Indicate that the rental is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RentalStatus::Overdue,
            'rented_at' => now()->subDays(20),
            'due_date' => now()->subDays(6),
        ]);
    }

    /**
     * Indicate that the rental has been completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => RentalStatus::Completed,
            'returned_at' => fake()->dateTimeBetween($attributes['rented_at'], $attributes['due_date']),
        ]);
    }
}
