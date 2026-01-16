@extends('layout')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1>{{ auth()->user()->isManager() ? 'Kelola Peminjaman' : 'Peminjaman Saya' }}</h1>
        <a class="btn btn-ghost" href="{{ route('dashboard') }}">← Kembali</a>
    </div>
    
    @if($borrows->isEmpty())
        <p style="text-align: center; color: var(--text-secondary); padding: 40px 0;">
            {{ auth()->user()->isManager() ? 'Tidak ada data peminjaman.' : 'Anda belum pernah meminjam buku.' }}
        </p>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border);">
                        <th style="padding: 12px; text-align: left; color: var(--text-secondary); font-weight: 600;">Buku</th>
                        @if(auth()->user()->isManager())
                        <th style="padding: 12px; text-align: left; color: var(--text-secondary); font-weight: 600;">Anggota</th>
                        @endif
                        <th style="padding: 12px; text-align: left; color: var(--text-secondary); font-weight: 600;">Tanggal Pinjam</th>
                        <th style="padding: 12px; text-align: left; color: var(--text-secondary); font-weight: 600;">Tenggat</th>
                        <th style="padding: 12px; text-align: left; color: var(--text-secondary); font-weight: 600;">Status</th>
                        <th style="padding: 12px; text-align: right; color: var(--text-secondary); font-weight: 600;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($borrows as $borrow)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 16px 12px;">
                            <strong>{{ $borrow->book->title }}</strong>
                            <div class="muted" style="font-size: 13px;">{{ $borrow->book->author ?? '-' }}</div>
                        </td>
                        @if(auth()->user()->isManager())
                        <td style="padding: 16px 12px;">
                            {{ $borrow->user->name }}
                            <div class="muted" style="font-size: 13px;">{{ $borrow->user->email }}</div>
                        </td>
                        @endif
                        <td style="padding: 16px 12px;">
                            {{ \Carbon\Carbon::parse($borrow->borrowed_at)->format('d M Y') }}
                        </td>
                        <td style="padding: 16px 12px;">
                            {{ \Carbon\Carbon::parse($borrow->due_at)->format('d M Y') }}
                        </td>
                        <td style="padding: 16px 12px;">
                            @if($borrow->returned_at)
                                <span style="background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    ✓ Dikembalikan
                                </span>
                                <div class="muted" style="font-size: 12px; margin-top: 4px;">
                                    {{ \Carbon\Carbon::parse($borrow->returned_at)->format('d M Y') }}
                                </div>
                            @else
                                @if(\Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($borrow->due_at)))
                                    <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        ⚠ Terlambat
                                    </span>
                                @else
                                    <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Dipinjam
                                    </span>
                                @endif
                            @endif
                        </td>
                        <td style="padding: 16px 12px; text-align: right;">
                            @if(!$borrow->returned_at)
                                <form method="POST" action="{{ route('borrows.return', $borrow) }}" style="display: inline;">
                                    @csrf
                                    <button class="btn btn-primary btn-sm" type="submit">Kembalikan</button>
                                </form>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

