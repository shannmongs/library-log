<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id'            => Book::factory(),
            'borrower_name'      => fake()->name(),
            'borrower_id_number' => fake()->numerify('2023-####'),
            'borrowed_at'        => today(),
            'due_date'           => today()->addDays(7),
            'returned_at'        => null,
        ];
    }

    public function returned(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => today()->subDays(10),
            'due_date'    => today()->subDays(3),
            'returned_at' => today()->subDays(5),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => today()->subDays(20),
            'due_date'    => today()->subDays(5),
        ]);
    }
}
