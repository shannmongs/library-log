{{-- Shared by create and edit. Expects: $action, $method, $button, and $book (or null) --}}
<form action="{{ $action }}" method="POST" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $book?->title) }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="author" class="form-label">Author</label>
        <input type="text" id="author" name="author"
               class="form-control @error('author') is-invalid @enderror"
               value="{{ old('author', $book?->author) }}">
        @error('author')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="isbn" class="form-label">ISBN</label>
        <input type="text" id="isbn" name="isbn"
               class="form-control @error('isbn') is-invalid @enderror"
               value="{{ old('isbn', $book?->isbn) }}">
        @error('isbn')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category" class="form-label">Category</label>
        <input type="text" id="category" name="category" list="categories"
               class="form-control @error('category') is-invalid @enderror"
               value="{{ old('category', $book?->category) }}">
        <datalist id="categories">
            <option value="Fiction">
            <option value="Science">
            <option value="IT">
            <option value="History">
            <option value="Self-Help">
        </datalist>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="copies_available" class="form-label">Copies Available</label>
        <input type="number" id="copies_available" name="copies_available" min="0"
               class="form-control @error('copies_available') is-invalid @enderror"
               value="{{ old('copies_available', $book?->copies_available ?? 1) }}">
        @error('copies_available')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">{{ $button }}</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
</form>
