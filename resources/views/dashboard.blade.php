@extends('layout')

@section('content')
<div class="card">
    <h1>Dashboard</h1>
    <p>Halo, <strong>{{ auth()->user()->name }}</strong> <span class="muted">({{ auth()->user()->role === 'manager' ? 'Manager' : 'Member' }})</span></p>
    
    <div class="grid">
        <a class="btn btn-primary" href="{{ route('books.index') }}">Lihat Daftar Buku</a>
        <a class="btn btn-ghost" href="{{ route('borrows.index') }}">{{ auth()->user()->isManager() ? 'Kelola Peminjaman' : 'Peminjaman Saya' }}</a>
        @if(auth()->user()->isManager())
            <a class="btn btn-ghost" href="{{ route('books.create') }}">Tambah Buku</a>
        @endif
        <a class="btn btn-ghost" href="{{ route('account.profile') }}">Akun Saya</a>
    </div>

    @if(!auth()->user()->isManager())
    <div class="card" style="margin-top: 24px; background: #f0fdf4; border-color: #bbf7d0;">
        <h3 style="color: var(--success); margin-bottom: 8px;">Sebagai Member Anda dapat:</h3>
        <ul style="color: var(--text-secondary); padding-left: 20px;">
            <li>Melihat dan meminjam buku yang tersedia</li>
            <li>Mengembalikan buku yang dipinjam</li>
            <li>Melihat riwayat peminjaman</li>
        </ul>
    </div>
    @endif
</div>
@endsection

