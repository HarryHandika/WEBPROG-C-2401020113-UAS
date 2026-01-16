@extends('layout')

@section('content')
<div style="max-width: 420px; margin: 40px auto;">
    <div class="card" style="text-align: center;">
        <h2 style="margin-bottom: 8px;">Daftar Akun</h2>
        <p style="margin-bottom: 24px;">Buat akun perpustakaan baru</p>
        
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-row">
                <label>Nama</label>
                <input class="form-input" type="text" name="name" placeholder="Nama lengkap Anda" required>
            </div>
            <div class="form-row">
                <label>Email</label>
                <input class="form-input" type="email" name="email" placeholder="email@anda.com" required>
            </div>
            <div class="form-row">
                <label>Password</label>
                <input class="form-input" type="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="form-row">
                <label>Konfirmasi Password</label>
                <input class="form-input" type="password" name="password_confirmation" placeholder="Ulangi password" required>
            </div>
            <div class="form-row">
                <label>Role</label>
                <select class="form-input" name="role">
                    <option value="member">Member</option>
                    <option value="manager">Manager</option>
                </select>
            </div>
            <div><button class="btn btn-primary" style="width: 100%;" type="submit">Daftar</button></div>
        </form>
        
        <p class="muted" style="margin-top: 20px;">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </p>
    </div>
</div>
@endsection

