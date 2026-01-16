@extends('layout')

@section('content')
<div style="max-width: 420px; margin: 40px auto;">
    <div class="card" style="text-align: center;">
        <h2 style="margin-bottom: 8px;">Login</h2>
        <p style="margin-bottom: 24px;">Masuk ke akun perpustakaan Anda</p>
        
        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-row">
                <label>Email</label>
                <input class="form-input" type="email" name="email" placeholder="email@anda.com" required>
            </div>
            <div class="form-row">
                <label>Password</label>
                <input class="form-input" type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <div><button class="btn btn-primary" style="width: 100%;" type="submit">Masuk</button></div>
        </form>
        
        <p class="muted" style="margin-top: 20px;">
            Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection

