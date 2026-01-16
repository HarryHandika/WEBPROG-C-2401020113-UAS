@extends('layout')

@section('content')
<div class="card">
    <h1>Profil Saya</h1>
    <p>Informasi akun perpustakaan Anda</p>
    
    <div style="background: #f8fafc; padding: 20px; border-radius: var(--radius-sm); margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 64px; height: 64px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: 700;">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div>
                <h3 style="margin-bottom: 4px;">{{ auth()->user()->name }}</h3>
                <p class="muted">{{ auth()->user()->email }}</p>
                <span style="display: inline-block; background: {{ auth()->user()->isManager() ? 'var(--primary)' : 'var(--success)' }}; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-top: 8px;">
                    {{ auth()->user()->isManager() ? 'MANAGER' : 'MEMBER' }}
                </span>
            </div>
        </div>
    </div>
    
    <div class="grid">
        <a class="btn btn-primary" href="{{ route('account.edit') }}">Edit Profil</a>
        <a class="btn btn-ghost" href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>

    @if(!auth()->user()->isManager() && auth()->user()->borrows->where('returned_at', null)->count() > 0)
    <div class="card" style="margin-top: 24px;">
        <h3 style="margin-bottom: 16px;">Buku yang Dipinjam</h3>
        <ul class="book-list">
            @foreach(auth()->user()->borrows->where('returned_at', null) as $borrow)
                <li class="book-item">
                    <div class="book-info">
                        <h3>{{ $borrow->book->title }}</h3>
                        <span class="copies">Tenggat: {{ \Carbon\Carbon::parse($borrow->due_at)->format('d M Y') }}</span>
                    </div>
                    <form method="POST" action="{{ route('borrows.return', $borrow) }}" style="display: inline;">
                        @csrf
                        <button class="btn btn-primary btn-sm" type="submit">Kembalikan</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
@endsection

