@extends('layouts.app')

@section('title', 'Borrow a Book')

@section('content')
    <h1 class="h3 mb-3">Borrow a Book</h1>

    @if ($books->isEmpty())
        <div class="alert alert-warning">No books are available to borrow right now.</div>
    @else
        <div class="card">
            <div class="card-body">
                <form action="{{ route('borrowings.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="book_id" class="form-label">Book</label>
                        <select id="book_id" name="book_id" class="form-select @error('book_id') is-invalid @enderror">
                            <option value="">-- Select a book --</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ (string) old('book_id', request('book_id')) === (string) $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} ({{ $book->copies_available }} available)
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="borrower_name" class="form-label">Borrower Name</label>
                        <input type="text" id="borrower_name" name="borrower_name"
                               class="form-control @error('borrower_name') is-invalid @enderror"
                               value="{{ old('borrower_name') }}">
                        @error('borrower_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="borrower_id_number" class="form-label">Student / Employee ID</label>
                        <input type="text" id="borrower_id_number" name="borrower_id_number"
                               class="form-control @error('borrower_id_number') is-invalid @enderror"
                               value="{{ old('borrower_id_number') }}">
                        @error('borrower_id_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" id="due_date" name="due_date"
                               class="form-control @error('due_date') is-invalid @enderror"
                               value="{{ old('due_date') }}">
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Borrow Book</button>
                    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    @endif
@endsection
