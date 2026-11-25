<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Noli Me Tangere', 'José Rizal', 'Fiction'],
            ['El Filibusterismo', 'José Rizal', 'Fiction'],
            ['The Hobbit', 'J.R.R. Tolkien', 'Fiction'],
            ["Harry Potter and the Philosopher's Stone", 'J.K. Rowling', 'Fiction'],
            ['A Brief History of Time', 'Stephen Hawking', 'Science'],
            ['Cosmos', 'Carl Sagan', 'Science'],
            ['The Selfish Gene', 'Richard Dawkins', 'Science'],
            ['Clean Code', 'Robert C. Martin', 'IT'],
            ['The Pragmatic Programmer', 'Andrew Hunt', 'IT'],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 'IT'],
            ['Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'IT'],
            ['Sapiens', 'Yuval Noah Harari', 'History'],
            ['Guns, Germs, and Steel', 'Jared Diamond', 'History'],
            ['Atomic Habits', 'James Clear', 'Self-Help'],
            ['The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Self-Help'],
        ];

        foreach ($books as $i => [$title, $author, $category]) {
            Book::create([
                'title'            => $title,
                'author'           => $author,
                'category'         => $category,
                'isbn'             => '978-971-0000-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT), // sample ISBNs
                'copies_available' => 3,
            ]);
        }
    }
}
