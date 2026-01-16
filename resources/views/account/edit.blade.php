@extends('layout')

@section('content')
<div style="max-width: 500px; margin: 0 auto;">
    <div class="card">
        <h1>Edit Profil</h1>
        <p>Perbarui informasi akun Anda</p>
        
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        
        <form method="POST" action="{{ route('account.update') }}">
            @csrf
            <div class="form-row">
                <label>Nama</label>
                <input class="form-input" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>
            </div>
            <div class="form-row">
                <label>Email</label>
                <input class="form-input" type="email" value="{{ auth()->user()->email }}" disabled style="background: #f1f5f9;">
                <small class="muted">Email tidak dapat diubah</small>
            </div>
            <div class="form-row">
                <label>Role</label>
                <input class="form-input" type="text" value="{{ auth()->user()->role }}" disabled style="background: #f1f5f9;">
            </div>
            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 12px;">
                <a class="btn btn-ghost" href="{{ route('account.profile') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

