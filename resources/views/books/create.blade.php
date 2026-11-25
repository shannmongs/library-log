@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
    <h1 class="h3 mb-3">Add Book</h1>

    <div class="card">
        <div class="card-body">
            @include('books._form', [
                'book'   => null,
                'action' => route('books.store'),
                'method' => 'POST',
                'button' => 'Save Book',
            ])
        </div>
    </div>
@endsection
