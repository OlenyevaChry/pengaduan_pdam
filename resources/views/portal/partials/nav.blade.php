@php $asset = fn($path) => asset("portal/assets/{$path}"); @endphp
<nav class="navbar navbar-default navbar-sticky bootsnav on no-full navbar-transparent">
  <div class="container">
    <div class="attr-nav">
      {{-- bisa taruh ikon notifikasi/user di sini --}}
    </div>

    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
        <i class="fa fa-bars"></i>
      </button>
      <a class="navbar-brand" href="{{ route('portal.home') }}">
        <img src="{{ $asset('img/logo.png') }}" class="logo" alt="Pengaduan PDAM">
      </a>
    </div>

    <div class="collapse navbar-collapse" id="navbar-menu">
      <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOutUp">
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
