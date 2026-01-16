@extends('layout')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <h1>Edit Buku</h1>
        <p>Perbarui informasi buku</p>
        
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        
        <form method="POST" action="{{ route('books.update', $book) }}">
            @csrf @method('PUT')
            <div class="form-row">
                <label>Judul Buku *</label>
                <input class="form-input" name="title" value="{{ old('title', $book->title) }}" required>
            </div>
            <div class="form-row">
                <label>Penulis</label>
                <input class="form-input" name="author" value="{{ old('author', $book->author) }}">
            </div>
            <div class="form-row">
                <label>ISBN</label>
                <input class="form-input" name="isbn" value="{{ old('isbn', $book->isbn) }}">
            </div>
            <div class="form-row">
                <label>Jumlah Copy *</label>
                <input class="form-input" name="copies" type="number" min="1" value="{{ old('copies', $book->copies) }}" required>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <a class="btn btn-ghost" href="{{ route('books.index') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Update Buku</button>
            </div>
        </form>
    </div>
</div>
@endsection

