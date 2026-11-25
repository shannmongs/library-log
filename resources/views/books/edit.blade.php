@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <h1 class="h3 mb-3">Edit Book</h1>

    <div class="card">
        <div class="card-body">
            @include('books._form', [
                'book'   => $book,
                'action' => route('books.update', $book),
                'method' => 'PUT',
                'button' => 'Update Book',
            ])
        </div>
    </div>
@endsection
