<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // 8 and 9. Borrowing log with status filter (?status=all|borrowed|overdue|returned)
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $borrowings = Borrowing::with('book')
            ->status($status)
            ->latest('borrowed_at')
            ->latest('id')
            ->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    // 6. Borrow form: only books that still have copies
    public function create()
    {
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('books'));
    }

    // 6. Save the borrowing
    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id'            => ['required', 'exists:books,id'],
            'borrower_name'      => ['required', 'string', 'max:255'],
            'borrower_id_number' => ['nullable', 'string', 'max:50'],
            'due_date'           => ['required', 'date', 'after:today'], // Rule #2
        ]);

        $book = Book::findOrFail($data['book_id']);

        // Rule #1: cannot borrow when no copies are available
        if ($book->copies_available < 1) {
            return back()
                ->withInput()
                ->withErrors(['book_id' => 'Sorry, no copies of "' . $book->title . '" are available.']);
        }

        DB::transaction(function () use ($book, $data) {
            Borrowing::create([
                'book_id'            => $book->id,
                'borrower_name'      => $data['borrower_name'],
                'borrower_id_number' => $data['borrower_id_number'] ?? null,
                'borrowed_at'        => today(),
                'due_date'           => $data['due_date'],
            ]);

            $book->decrement('copies_available');
        });

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully.');
    }

    // 7. Return a book
    public function returnBook(Borrowing $borrowing)
    {
        // Rule #5: a returned borrowing cannot be returned again
        if ($borrowing->returned_at !== null) {
            return back()->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update(['returned_at' => today()]);
            $borrowing->book->increment('copies_available');
        });

        return back()->with('success', 'Book returned successfully.');
    }
}
