@extends('layout')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="card">
        <h1>Tambah Buku Baru</h1>
        <p>Tambahkan buku baru ke perpustakaan</p>
        
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        
        <form method="POST" action="{{ route('books.store') }}">
            @csrf
            <div class="form-row">
                <label>Judul Buku *</label>
                <input class="form-input" name="title" placeholder="Masukkan judul buku" value="{{ old('title') }}" required>
            </div>
            <div class="form-row">
                <label>Penulis</label>
                <input class="form-input" name="author" placeholder="Nama penulis" value="{{ old('author') }}">
            </div>
            <div class="form-row">
                <label>ISBN</label>
                <input class="form-input" name="isbn" placeholder="Nomor ISBN" value="{{ old('isbn') }}">
            </div>
            <div class="form-row">
                <label>Jumlah Copy *</label>
                <input class="form-input" name="copies" type="number" min="1" value="{{ old('copies', 1) }}" required>
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <a class="btn btn-ghost" href="{{ route('books.index') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Simpan Buku</button>
            </div>
        </form>
    </div>
</div>
@endsection

