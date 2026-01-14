@php
  // arahkan ke folder tempat aset Deluck kamu
  $base = asset('portal/assets');
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaduan PDAM — Portal</title>

  {{-- CSS Deluck --}}
  <link rel="stylesheet" href="{{ $base }}/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ $base }}/css/animate.css">
  <link rel="stylesheet" href="{{ $base }}/css/font-awesome.min.css">
  <link rel="stylesheet" href="{{ $base }}/css/style.css">
</head>
<body>

  {{-- HEADER & NAVBAR --}}
  <nav class="navbar navbar-default">
    <div class="container">
      <div class="navbar-header">
        <a class="navbar-brand" href="{{ route('portal.home') }}">
          <img src="{{ $base }}/img/logo.png" alt="Pengaduan PDAM" height="32">
        </a>
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#nav">
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
      </div>
      <div id="nav" class="collapse navbar-collapse">
        <ul class="nav navbar-nav navbar-right">
          <li><a href="{{ route('portal.home') }}">HOME</a></li>
          <li><a href="{{ route('portal.about') }}">ABOUT</a></li>
          <li><a href="{{ route('portal.news') }}">BLOG</a></li>
          <li><a href="{{ route('portal.pengaduan.create') }}">BUAT PENGADUAN</a></li>
          <li><a href="{{ route('portal.pengaduan.mine') }}">PENGADUAN SAYA</a></li>
          <li><a href="{{ route('portal.pengaduan.tracking') }}">TRACKING</a></li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- HERO SECTION contoh --}}
  <header class="jumbotron text-center" style="margin-bottom:0;background:#3b82f6;color:white">
    <div class="container">
      <h1>Portal Pelanggan PDAM</h1>
      <p>Tempat pelanggan membuat dan memantau pengaduan.</p>
      <p>
        <a href="{{ route('portal.pengaduan.create') }}" class="btn btn-light btn-lg">Buat Pengaduan</a>
        <a href="{{ route('portal.pengaduan.mine') }}" class="btn btn-outline-light btn-lg">Pengaduan Saya</a>
      </p>
    </div>
  </header>

  {{-- FOOTER --}}
  <footer class="text-center" style="padding:30px;background:#f7f7f7;margin-top:40px">
    <small>&copy; {{ date('Y') }} Pengaduan PDAM</small>
  </footer>

  {{-- JS --}}
  <script src="{{ $base }}/js/jquery.min.js"></script>
  <script src="{{ $base }}/js/bootstrap.min.js"></script>
  <script src="{{ $base }}/js/wow.min.js"></script>
  <script src="{{ $base }}/js/main.js"></script>
</body>
</html>
