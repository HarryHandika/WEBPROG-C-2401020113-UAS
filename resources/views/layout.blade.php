<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Perpustakaan</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
      <nav class="site-nav">
        <div class="left">
          <h1 class="header-title">Perpustakaan</h1>
        </div>
        <div class="links">
          <a href="{{ url('/') }}">Home</a>
          <a href="{{ route('books.index') }}">Buku</a>
          @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('account.profile') }}">Akun</a>
            <form class="auth-form" action="{{ route('logout') }}" method="POST" style="display:inline">@csrf <button class="btn btn-ghost">Logout</button></form>
          @else
            <a href="{{ route('login') }}" class="btn btn-ghost">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
          @endauth
        </div>
      </nav>

      <main style="margin-top:18px"> 
        @yield('content')
      </main>
    </div>
</html>
