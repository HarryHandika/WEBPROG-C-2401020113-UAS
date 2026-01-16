@extends('layout')

@section('content')
<div class="hero">
    <h1>Perpustakaan Digital</h1>
    <p>Selamat datang di e-perpustakaan. Temukan dan pinjam buku favorit Anda dengan mudah.</p>
    
    <div class="hero-stats">
        <div class="hero-stat">
            <div class="value">{{ $booksCount ?? 0 }}</div>
            <div class="label">Total Buku</div>
        </div>
        <div class="hero-stat">
            <div class="value">{{ $membersCount ?? 0 }}</div>
            <div class="label">Anggota</div>
        </div>
        <div class="hero-stat">
            <div class="value">{{ $activeBorrows ?? 0 }}</div>
            <div class="label">Pinjaman Aktif</div>
        </div>
    </div>

    <a class="btn btn-primary" href="{{ route('books.index') }}">Lihat Semua Buku</a>
    @guest
        <a class="btn btn-ghost" href="{{ route('login') }}" style="margin-left: 12px">Masuk / Daftar</a>
    @endguest
</div>

@if(isset($recentBooks) && $recentBooks->count() > 0)
<div class="card" style="margin-top: 32px">
    <h2 style="margin-bottom: 16px">Buku Terbaru</h2>
    <ul class="book-list">
        @foreach($recentBooks as $book)
            <li class="book-item">
                <div class="book-info">
                    <h3>{{ $book->title }}</h3>
                    <span class="author">{{ $book->author ?? 'Penulis tidak diketahui' }}</span>
                </div>
                <a class="btn btn-ghost btn-sm" href="{{ route('books.index') }}">Lihat</a>
            </li>
        @endforeach
    </ul>
</div>
@endif
@endsection

