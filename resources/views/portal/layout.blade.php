<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Portal Pelanggan')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
  <nav class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-4">
      <a href="{{ route('portal.home') }}" class="font-semibold">Portal PDAM</a>
      <a href="{{ route('portal.about') }}">Tentang</a>
      <a href="{{ route('portal.news') }}">Berita</a>
      <a href="{{ route('portal.pengaduan.create') }}">Buat Pengaduan</a>
      <a href="{{ route('portal.pengaduan.mine') }}">Pengaduan Saya</a>
      <a href="{{ route('portal.pengaduan.tracking') }}">Tracking</a>
      <span class="ml-auto">Hi, {{ Auth::user()->name ?? 'User' }}</span>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto px-4 py-8">
    @yield('content')
  </main>
</body>
</html>
