<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- ✅ Token CSRF penting untuk keamanan --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'SIPPDAM')</title>

  {{-- ==================== CORE STYLES ==================== --}}
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

  {{-- ==================== PAGE-SPECIFIC STYLES ==================== --}}
  @stack('styles')

  {{-- ==================== THEME PDAM ==================== --}}
  <style>
    /* ===================== THEME BIRU PDAM ===================== */
    :root {
      --pdam-1:#009FE3; --pdam-2:#007BB8; --pdam-3:#e6f6ff;
      --pdam-ink:#102a43; --pdam-ink-2:#334e68;
    }

    .main-header.navbar { background: linear-gradient(90deg,#0b74c5,#00a3ff); }
    .main-header .navbar-nav .nav-link { color:#fff !important; }
    .brand-link { background:#0b5fa9; border-bottom:0; }
    .brand-link .brand-text { color:#fff; font-weight:700; letter-spacing:.5px; }
    .main-sidebar { background:#082d63; }
    .nav-sidebar>.nav-item>.nav-link { color:#cfe8ff; }
    .nav-sidebar>.nav-item>.nav-link.active { background:#0b5fa9; color:#fff; }
    .nav-section { color:#9fbdde; font-size:.75rem; letter-spacing:.08em; text-transform:uppercase; padding:10px 14px 6px; }
    .nav-divider { height:1px; background:#2a4b83; margin:6px 10px; opacity:.8; }
    .nav-icon { width:22px; text-align:center; }

    /* Saat sidebar mini (collapse), tetap tampilkan pembatas tipis */
    .sidebar-mini.sidebar-collapse .nav-section { padding:6px 8px; }
    .sidebar-mini.sidebar-collapse .nav-section span { display:none; }
    .sidebar-mini.sidebar-collapse .nav-divider { margin:6px auto; width:60%; }

    /* --- Layout sidebar jadi kolom penuh & footer nempel bawah --- */
    .main-sidebar .sidebar{display:flex; flex-direction:column; height:100%}

    /* --- Footer Logout tampil identik seperti nav-link --- */
    .sidebar-footer{
      margin-top:auto;                 /* dorong ke paling bawah */
      background:#072a5a;              /* selaras sidebar */
      border-top:1px solid rgba(255,255,255,.12); /* garis pemisah */
      padding:10px 12px;
    }
    .sidebar-footer .btn-logout{
      display:flex; align-items:center; width:100%;
      background:transparent; border:0; color:#cfe8ff;
      padding:8px 10px; border-radius:.25rem;
      font-weight:500; text-align:left; cursor:pointer;
      transition:background .15s ease, color .15s ease;
    }
    .sidebar-footer .btn-logout:hover{ background:#0b5fa9; color:#fff }
    .sidebar-footer .btn-logout i{ color:#ff6b6b; margin-right:.6rem } /* ikon merah */

    /* (tetap) avatar konsisten */
    .user-panel .image{width:44px; min-width:44px; height:44px; display:flex; align-items:center; justify-content:center;}
    .sidebar-avatar{width:40px;height:40px;border-radius:999px;object-fit:cover;border:2px solid #fff}
    .user-panel .info { color:#e5f2ff; }

    /* ===== Konten & teks panjang ===== */
    .content-wrapper { background:#f7fbff; }
    .card, .modal, .dropdown-menu { word-break:break-word; overflow-wrap:anywhere; }

    /* ===== Dropdown bell ===== */
    .navbar .dropdown-menu { max-width:360px; width:360px; }
    .navbar .dropdown-item { white-space:normal; word-break:break-word; line-height:1.25; }
  </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    {{-- ==================== NAVBAR & SIDEBAR ==================== --}}
    @include('partials.navbar')
    @include('partials.sidebar')

    {{-- ==================== CONTENT ==================== --}}
    <div class="content-wrapper">
      {{-- Header Judul Halaman --}}
      <section class="content-header">
        <div class="container-fluid">
          <h1>@yield('page')</h1>
        </div>
      </section>

      {{-- Isi Halaman --}}
      <section class="content">
        <div class="container-fluid">
          {{-- Alert sukses / error --}}
          @includeWhen(session('ok') || $errors->any(), 'partials.alert')

          {{-- Konten utama tiap halaman --}}
          @yield('content')
        </div>
      </section>
    </div>

    {{-- ==================== FOOTER ==================== --}}
    @include('partials.footer')

  </div>

  {{-- ==================== CORE SCRIPTS ==================== --}}
  <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

  {{-- ==================== Sidebar toggle (opsional) ==================== --}}
  <script>
    $(document).on('collapsed.lte.pushmenu expanded.lte.pushmenu', function(){
      const $i = $('#btn-pushmenu i');
      $i.removeClass('fa-bars fa-bars').addClass('fa-bars'); // tetap bars
    });
  </script>

  {{-- ==================== PAGE-SPECIFIC SCRIPTS ==================== --}}
  @stack('scripts')
</body>
</html>
