<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::orderBy('id')->get();

        // [book index, name, ID number, borrowed X days ago, due in X days, returned X days ago (null = not returned)]
        $rows = [
            // 4 returned
            [0, 'Juan Dela Cruz', '2023-0001', 20, -10, 12],
            [1, 'Maria Santos',   '2023-0002', 18, -8, 9],
            [2, 'Jose Reyes',     '2023-0003', 15, -5, 6],
            [3, 'Ana Garcia',     '2023-0004', 12, -2, 3],
            // 3 currently borrowed (not yet due)
            [4, 'Mark Bautista',  '2023-0005', 2, 5, null],
            [5, 'Liza Mendoza',   '2023-0006', 3, 4, null],
            [6, 'Carlo Ramos',    '2023-0007', 1, 6, null],
            // 3 overdue
            [7, 'Ella Cruz',      '2023-0008', 20, -6, null],
            [8, 'Paolo Torres',   '2023-0009', 25, -11, null],
            [9, 'Grace Flores',   '2023-0010', 16, -2, null],
        ];

        foreach ($rows as [$bookIndex, $name, $idNumber, $borrowedAgo, $dueIn, $returnedAgo]) {
            $book = $books[$bookIndex];

            Borrowing::create([
                'book_id'            => $book->id,
                'borrower_name'      => $name,
                'borrower_id_number' => $idNumber,
                'borrowed_at'        => today()->subDays($borrowedAgo),
                'due_date'           => today()->addDays($dueIn),
                'returned_at'        => $returnedAgo === null ? null : today()->subDays($returnedAgo),
            ]);

            // Keep copies_available accurate for books that are still out
            if ($returnedAgo === null) {
                $book->decrement('copies_available');
            }
        }
    }
}
