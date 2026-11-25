@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ $book->title }}</h1>
        <div>
            <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-primary">Edit</a>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Author</dt>
                <dd class="col-sm-9">{{ $book->author }}</dd>

                <dt class="col-sm-3">ISBN</dt>
                <dd class="col-sm-9">{{ $book->isbn }}</dd>

                <dt class="col-sm-3">Category</dt>
                <dd class="col-sm-9">{{ $book->category ?? '—' }}</dd>

                <dt class="col-sm-3">Copies Available</dt>
                <dd class="col-sm-9">{{ $book->copies_available }}</dd>
            </dl>
        </div>
    </div>

    <h2 class="h5">Borrowing History</h2>
    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Borrower</th>
                    <th>ID Number</th>
                    <th>Borrowed</th>
                    <th>Due</th>
                    <th>Returned</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($book->borrowings->sortByDesc('borrowed_at') as $borrowing)
                    <tr class="{{ $borrowing->status === 'overdue' ? 'table-danger' : '' }}">
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrower_id_number }}</td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>{{ $borrowing->returned_at?->format('M d, Y') ?? '—' }}</td>
                        <td>@include('borrowings._status', ['borrowing' => $borrowing])</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">This book has not been borrowed yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
