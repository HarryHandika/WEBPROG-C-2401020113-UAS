@extends('layout')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1>Daftar Buku</h1>
        @auth
            @if(auth()->user()->isManager())
                <a class="btn btn-primary" href="{{ route('books.create') }}">+ Tambah Buku</a>
            @endif
        @endauth
    </div>
    
    @if($books->isEmpty())
        <p style="text-align: center; color: var(--text-secondary); padding: 40px 0;">Tidak ada buku dalam perpustakaan.</p>
    @else
        <ul class="book-list">
        @foreach($books as $book)
            <li class="book-item">
                <div class="book-info">
                    <h3>{{ $book->title }}</h3>
                    <span class="author">{{ $book->author ?? 'Penulis tidak diketahui' }}</span>
                    <span class="copies">Tersedia: {{ $book->availableCopies() }} / {{ $book->copies }}</span>
                </div>
                <div class="book-actions">
                @auth
                    @if($book->availableCopies() > 0)
                        <form style="display:inline" action="{{ route('books.borrow', $book) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary btn-sm">Pinjam</button>
                        </form>
                    @endif
                    @if(auth()->user()->isManager())
                        <a class="btn btn-ghost btn-sm" href="{{ route('books.edit', $book) }}">Edit</a>
                        <form style="display:inline" action="{{ route('books.destroy', $book) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
                        </form>
                    @endif
                @else
                    <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Login untuk Pinjam</a>
                @endauth
                </div>
            </li>
        @endforeach
        </ul>
    @endif
</div>
@endsection

