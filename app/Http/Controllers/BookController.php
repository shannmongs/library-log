<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // 1. Display all books
    public function index()
    {
        $books = Book::orderBy('title')->get();

        return view('books.index', compact('books'));
    }

    // 2. Add a new book (form)
    public function create()
    {
        return view('books.create');
    }

    // 2. Add a new book (save)
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'author'           => ['required', 'string', 'max:255'],
            'isbn'             => ['required', 'string', 'max:50', 'unique:books,isbn'], // Rule #3
            'category'         => ['nullable', 'string', 'max:100'],
            'copies_available' => ['required', 'integer', 'min:0'],
        ]);

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    // 5. View a book's details and borrowing history
    public function show(Book $book)
    {
        $book->load('borrowings');

        return view('books.show', compact('book'));
    }

    // 3. Edit a book (form)
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // 3. Edit a book (save)
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'author'           => ['required', 'string', 'max:255'],
            // Rule #3, but ignore this book's own ISBN
            'isbn'             => ['required', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
            'category'         => ['nullable', 'string', 'max:100'],
            'copies_available' => ['required', 'integer', 'min:0'],
        ]);

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    // 4. Delete a book
    public function destroy(Book $book)
    {
        // Rule #4: cannot delete a book that still has unreturned borrowings
        if ($book->hasUnreturnedBorrowings()) {
            return redirect()->route('books.index')
                ->with('error', 'Cannot delete "' . $book->title . '" because it still has unreturned borrowings.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
