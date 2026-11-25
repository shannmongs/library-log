@extends('layouts.app')

@section('title', 'Borrowing Log')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Borrowing Log</h1>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
    </div>

    {{-- Status filter --}}
    <div class="btn-group mb-3" role="group" aria-label="Filter by status">
        @foreach (['all' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $key => $label)
            <a href="{{ route('borrowings.index', ['status' => $key]) }}"
               class="btn btn-outline-secondary {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="table-responsive">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Book</th>
                    <th>Borrower</th>
                    <th>Borrowed</th>
                    <th>Due</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrowings as $borrowing)
                    <tr class="{{ $borrowing->status === 'overdue' ? 'table-danger' : '' }}">
                        <td>{{ $borrowing->book->title }}</td>
                        <td>
                            {{ $borrowing->borrower_name }}
                            @if ($borrowing->borrower_id_number)
                                <small class="text-muted">({{ $borrowing->borrower_id_number }})</small>
                            @endif
                        </td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>@include('borrowings._status', ['borrowing' => $borrowing])</td>
                        <td class="text-end">
                            @if ($borrowing->returned_at === null)
                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">Return</button>
                                </form>
                            @else
                                <small class="text-muted">Returned {{ $borrowing->returned_at->format('M d, Y') }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
