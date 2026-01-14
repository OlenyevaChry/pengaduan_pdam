{{-- resources/views/layouts/portal.blade.php --}}
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Portal Pengaduan SIPPDAM - PERUMDAM Tirta Pawan">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Portal Pelanggan')</title>

  {{-- CSS wajib --}}
  <link href="{{ asset('portal/assets/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/font-awesome.min.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/flaticon-set.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/magnific-popup.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/owl.carousel.min.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/owl.theme.default.min.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/animate.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/bootsnav.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('portal/assets/css/responsive.css') }}" rel="stylesheet">

  {{-- Font Google Montserrat --}}
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


  {{-- OVERRIDE: warna PDAM + hero + navbar + footer --}}
  <style>
    :root {
      --pdam-blue: #007bff;
      --pdam-dark: #0056b3;
    }

    /* ===== FULL PAGE FIXED BACKGROUND UNTUK SEMUA HALAMAN PORTAL ===== */
    html,
    body {
      height: 100%;
    }

    body {
      padding-top: 90px;
      /* kompensasi navbar fixed */
      background: url('{{ asset('portal/assets/img/portalfixpgbg.png') }}') center top no-repeat fixed;
      background-size: cover;
      background-attachment: fixed;
    }

    /* HERO HEIGHT tetap */
    .banner-area .slider-thumb {
      height: 680px;
      background-position: center center;
      background-size: cover;
      background-repeat: no-repeat;
    }

    @media (min-width:1200px) {
      .banner-area .slider-thumb {
        height: 760px;
      }
    }

    @media (max-width:991px) {
      .banner-area .slider-thumb {
        height: 520px;
      }
    }

    /* NAVBAR BACKGROUND ala Uma Musume */
    nav.navbar.bootsnav {
      position: fixed;
      height: 90px;
      min-height: 90px;
      overflow: visible;
      top: 0;
      left: 0;
      right: 0;
      z-index: 9999;
      width: 100%;
      background: #0056b3 url('{{ asset('portal/assets/img/portalnavbarbg.png') }}') center center no-repeat;
      background-size: cover;
      border: none !important;
      box-shadow: none !important;
    }

    nav.navbar.bootsnav .navbar-header {
      height: 90px;
      display: flex;
      align-items: center;
    }

    nav.navbar.bootsnav .navbar-brand {
      height: 90px;
      display: flex;
      align-items: center;
      padding: 0 20px 0 0;
      margin: 0;
    }

    nav.navbar.bootsnav .navbar-brand .logo {
      height: 65px;
      width: auto;
      display: block;
    }

    /* NAVBAR FONT (semua menu) */
    nav.navbar.bootsnav .navbar-nav>li>a {
      position: relative;
      font-family: 'Montserrat', sans-serif !important;
      font-weight: 999 !important;
      font-size: 24px;
      text-transform: uppercase;
      letter-spacing: .3px;
      color: #ffffff !important;
      padding-right: 40px;
      transition: color .25s ease;
    }

    /* ===== EFFECT ">>" HANYA UNTUK MENU BUKAN DROPDOWN ===== */
    nav.navbar.bootsnav .navbar-nav>li:not(.dropdown)>a::after {
      content: ">";
      opacity: 0;
      margin-left: 12px;
      pointer-events: none;
      transition: opacity 0.18s ease;
      font-size: 18px;
      font-weight: 900;
      transform: translateY(12%) scaleY(1.7) scaleX(0.8);
      line-height: 1;
      display: inline-block;
      color: #ffffff;
      text-shadow: -12px 0 rgba(255, 255, 255, 0.4);
    }

    nav.navbar.bootsnav .navbar-nav>li:not(.dropdown):not(.active)>a:hover::after {
      opacity: 1;
    }

    nav.navbar.bootsnav .navbar-nav>li:not(.dropdown).active>a::after {
      opacity: 0 !important;
    }

    nav.navbar.bootsnav .navbar-nav>li.nav-notif>a::after,
    nav.navbar.bootsnav .navbar-nav>li.nav-notif>a::before {
      display: none !important;
      content: none !important;
    }

    nav.navbar.bootsnav .navbar-nav>li>a:hover,
    nav.navbar.bootsnav .navbar-nav>li.active>a {
      color: #ffffff !important;
    }

    @keyframes fadeDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    nav.navbar.bootsnav ul.nav>li.dropdown {
      position: relative;
    }

    nav.navbar.bootsnav ul.nav>li.dropdown>ul.dropdown-menu {
      background: rgba(255, 255, 255, .95);
      border-radius: 4px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
      border: none;
      padding: 8px 0;
      position: absolute;
      right: 0;
      left: auto;
      top: calc(80%);
      margin-top: 0;
      opacity: 0;
      transform: translateY(-10px);
      visibility: hidden;
      pointer-events: none;
    }

    nav.navbar.bootsnav ul.nav>li.dropdown:hover>ul.dropdown-menu {
      visibility: visible;
      pointer-events: auto;
      animation: fadeDown 0.18s ease-out forwards;
    }

    nav.navbar.bootsnav ul.nav>li.dropdown>ul.dropdown-menu>li>a {
      font-family: 'Montserrat', sans-serif;
      color: #222;
      font-size: 13px;
      padding: 8px 20px;
      transition: all .25s ease;
    }

    nav.navbar.bootsnav ul.nav>li.dropdown>ul.dropdown-menu>li>a:hover {
      background: var(--pdam-blue);
      color: #fff;
      padding-left: 25px;
    }

    .btn-theme,
    .btn.btn-theme {
      background: var(--pdam-blue) !important;
      color: #fff !important;
      border: none !important;
      border-radius: 4px;
      padding: 10px 25px;
      font-weight: 600;
      text-transform: uppercase;
      transition: background .25s ease, box-shadow .25s ease;
    }

    .btn-theme:hover,
    .btn.btn-theme:hover {
      background: var(--pdam-dark) !important;
      box-shadow: 0 6px 16px rgba(0, 123, 255, .25);
    }

    .btn-theme.effect:after {
      display: none !important;
    }

    /* ===== AREA KANAN NAVBAR (attr-nav) ===== */

    .attr-nav>ul {
      padding-top: 5px;
      display: flex;
      align-items: center;
      margin: 0;
    }

    .attr-nav .nav-divider {
      position: relative;
      display: flex;
      width: 1px;
      margin: 0 22px;
      align-items: center;
    }

    .attr-nav .nav-divider::before {
      content: "";
      display: block;
      width: 1px;
      height: 30px;
      background: #dcdcdc;
      border-radius: 1px;
    }

    .btn-login-solid {
      background: #ff69b4 !important;
      color: #fff !important;
      border-top: 4px solid #ff69b4 !important;
      border-bottom: 4px solid #ff69b4 !important;
      border-left: 1px solid #ff69b4 !important;
      border-right: 1px solid #ff69b4 !important;
      border-radius: 6px !important;
      padding: 6px 14px !important;
      font-family: 'Montserrat', sans-serif !important;
      font-weight: 600 !important;
      font-size: 14px !important;
      text-transform: uppercase !important;
      letter-spacing: .3px !important;
      line-height: 1.2 !important;
      transition: background .2s ease, border-color .2s ease, box-shadow .2s ease;
    }

    .btn-login-solid:hover {
      background: #ff3c9b !important;
      border-color: #ff3c9b !important;
      color: #fff !important;
      box-shadow: 0 4px 12px rgba(255, 105, 180, .35) !important;
    }

    .navbar-avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      overflow: hidden;
      border: 2px solid #e5e7eb;
      display: block;
      background: #f5f5f5;
    }

    .attr-nav .navbar-avatar {
      padding: 0 !important;
      line-height: 0 !important;
    }

    .navbar-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .navbar-username {
      position: absolute;
      left: 50px;
      top: 50%;
      transform: translateY(-50%);
      font-family: 'Montserrat', sans-serif;
      font-weight: 600;
      font-size: 14px;
      color: #ffffff;
      white-space: nowrap;
      pointer-events: none;
      text-shadow: 0 1px 2px rgba(0, 0, 0, .35);
    }

    .profile-menu-wrapper {
      position: relative;
      min-width: 80px;
      display: flex;
      justify-content: flex-start;
      align-items: center;
    }

    .profile-dropdown {
      position: absolute;
      top: calc(80%);
      right: -70px;
      width: 260px;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.18);
      padding: 12px 14px 10px;
      z-index: 999;
      opacity: 0;
      transform: translateY(-10px);
      visibility: hidden;
      pointer-events: none;
    }

    .profile-menu-wrapper:hover .profile-dropdown {
      visibility: visible;
      pointer-events: auto;
      animation: fadeDown 0.18s ease-out forwards;
    }

    .profile-dropdown-header {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }

    .profile-dropdown-avatar {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      overflow: hidden;
      border: 2px solid #e5e7eb;
      margin-right: 10px;
      flex-shrink: 0;
    }

    .profile-dropdown-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .profile-dropdown-info-name {
      font-family: 'Montserrat', sans-serif;
      font-size: 14px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 2px;
    }

    .profile-dropdown-info-sub {
      font-size: 12px;
      color: #6b7280;
    }

    .profile-dropdown-body {
      margin-top: 4px;
    }

    .profile-divider {
      height: 1px;
      background: #e5e7eb;
      margin: 6px 0 4px;
    }

    .profile-item,
    .profile-item-btn {
      display: block;
      width: 100%;
      padding: 7px 6px;
      border-radius: 6px;
      font-family: 'Montserrat', sans-serif;
      font-size: 13px;
      color: #374151;
      text-decoration: none;
      border: none;
      background: transparent;
      text-align: left;
      cursor: pointer;
    }

    .profile-item-main {
      font-weight: 700;
      color: #111827;
    }

    .profile-item:hover,
    .profile-item-btn:hover {
      background: #f3f4f6;
      color: #111827;
    }

    .profile-item-logout {
      color: #b91c1c;
      font-weight: 600;
    }

    .profile-item-logout:hover {
      background: #fee2e2;
      color: #991b1b;
    }

    .navbar-nav.navbar-right>li.nav-notif {
      padding-left: 6px;
      padding-right: 0;
    }

    nav.navbar.bootsnav .navbar-nav>li.nav-notif>a {
      padding-top: 30px;
      padding-bottom: 30px;
      padding-left: 4px;
      padding-right: 4px;
    }

    .nav-notif-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .notif-icon-wrapper {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 35px;
      height: 35px;
    }

    .notif-icon-wrapper i {
      font-size: 20px;
      color: #ffffff;
    }

    .notif-badge {
      position: absolute;
      top: -2px;
      right: -2px;
      min-width: 18px;
      height: 18px;
      padding: 0 4px;
      border-radius: 999px;
      background: #e11d48;
      color: #fff;
      font-size: 11px;
      line-height: 18px;
      text-align: center;
      font-weight: 700;
      box-shadow: 0 0 0 2px #ffffff;
    }

    /* ===== NOTIFICATION DROPDOWN ===== */
    nav.navbar.bootsnav ul.nav>li.nav-notif.dropdown>ul.dropdown-menu.notif-dropdown {
      width: 380px;
      max-width: 92vw;
      padding: 0;
      overflow: hidden;
      border-radius: 8px;
      right: 0;
      left: auto;
    }

    .notif-dropdown .notif-head{
  background: #0b63ce; /* ✅ biru PDAM */
  color: #fff;
  font-weight: 800;
  padding: 12px 14px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

    .notif-dropdown .notif-head .title {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
    }

    .notif-dropdown .notif-head .title i {
      font-size: 16px;
    }

    .notif-dropdown .notif-body {
      background: #fff;
      max-height: 420px;
      overflow: auto;
    }

    .notif-dropdown .notif-item {
      display: flex;
      gap: 12px;
      padding: 12px 14px;
      border-bottom: 1px solid rgba(15, 23, 42, 0.08);
      text-decoration: none;
      color: #111827;
    }

    .notif-dropdown .notif-item:hover {
      background: #f9fafb;
    }

    .notif-dropdown .notif-dot{
  width: 10px;
  height: 10px;
  border-radius: 999px;
  background: #0b63ce; /* ✅ biru PDAM */
  margin-top: 6px;
  flex: 0 0 10px;
}

    .notif-dropdown .notif-content {
      flex: 1;
      min-width: 0;
    }

    .notif-dropdown .notif-title {
      font-weight: 800;
      font-size: 13px;
      margin: 0 0 2px;
    }

    .notif-dropdown .notif-desc {
      font-size: 12px;
      color: rgba(17, 24, 39, 0.70);
      margin: 0;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .notif-dropdown .notif-time {
      font-size: 11px;
      color: rgba(17, 24, 39, 0.45);
      margin-top: 6px;
    }

    .notif-dropdown .notif-foot {
      padding: 10px 14px;
      background: #fff;
      text-align: center;
    }

    .notif-dropdown .notif-foot a {
      font-weight: 800;
      font-size: 12px;
      color: #111827;
      text-decoration: none;
    }

    .notif-dropdown .notif-empty {
      padding: 16px 14px;
      font-size: 12px;
      color: rgba(17, 24, 39, 0.55);
    }
    
    .notif-dropdown .notif-foot button{
  border: none;
  background: transparent;
  font-weight: 800;
  font-size: 12px;
  color: #0b63ce; /* ✅ biru PDAM */
  cursor: pointer;
  padding: 0;
}
.notif-dropdown .notif-foot button:hover{
  text-decoration: underline;
}



    nav.navbar.bootsnav .navbar-nav>li.nav-notif>a:hover .notif-icon-wrapper i {
      color: #ffebff;
    }

    @media (min-width: 992px) {
      nav.navbar.bootsnav .attr-nav {
        position: relative;
        width: 220px;
        margin-right: -230px;
      }

      nav.navbar.bootsnav .attr-nav>ul {
        padding-top: 0;
        height: 90px;
        justify-content: flex-end;
        align-items: center;
      }

      nav.navbar.bootsnav .attr-nav .nav-divider {
        position: absolute;
        left: 100px;
        top: 50%;
        transform: translateY(-50%);
        margin: 0;
      }

      nav.navbar.bootsnav .navbar-nav.navbar-right {
        margin-right: -90px;
      }
    }

    .attr-nav>ul>li.search,
    .attr-nav>ul>li.side-menu,
    .top-search {
      display: none !important;
    }

    nav.navbar.bootsnav.active-border-top,
    nav.navbar.bootsnav.attr-border {
      border: none !important;
      box-shadow: none !important;
    }

    @media(max-width:991px) {
      .attr-nav>ul {
        justify-content: flex-start !important;
      }

      .attr-nav .nav-divider {
        display: none;
      }
    }

    /* ==========================
       FOOTER PORTAL SIPPDAM
       ========================== */
    .portal-footer {
      background: #f4f0ff;
      padding: 26px 0 20px;
      border-top: 1px solid rgba(0, 0, 0, 0.04);
      font-size: 13px;
      color: #222;
    }

    .portal-footer-social {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 32px;
      margin-bottom: 12px;
    }

    .portal-footer-social .social-title {
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      font-size: 12px;
      color: #555;
      margin-bottom: -8px;
    }

    .portal-footer .social-icons {
      display: inline-flex;
      gap: 32px;
    }

    .portal-footer .social-icon {
      width: auto;
      height: auto;
      border: none;
      border-radius: 0;
      background: transparent;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      padding: 0;
      transition: transform 0.18s ease;
    }

    .portal-footer .social-icon i {
      font-size: 42px;
      transition: opacity 0.18s ease;
    }

    .portal-footer .social-icon-facebook i {
      color: #1877F2;
    }

    .portal-footer .social-icon-instagram i {
      color: #E4405F;
    }

    .portal-footer .social-icon:hover {
      transform: scale(0.9);
    }

    .portal-footer .social-icon:hover i {
      opacity: 0.8;
    }

    .footer-main-row {
      margin-top: 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      row-gap: 10px;
    }

    .footer-left {
      flex: 1;
      text-align: left;
      margin-left: -28%;
    }

    .footer-center {
      flex: 2;
      text-align: center;
    }

    .footer-right {
      flex: 1;
      text-align: right;
      margin-right: -28%;
      font-size: 14px;
      color: #666;
    }

    .footer-logo-img {
      max-height: 58px;
      width: auto;
    }

    .portal-footer-links {
      display: inline-flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 4px;
      font-size: 14px;
      color: #555;
    }

    .portal-footer-links a {
      text-decoration: none;
      color: #555;
      white-space: nowrap;
    }

    .portal-footer-links a:hover {
      color: var(--pdam-blue);
    }

    .portal-footer-links .sep {
      color: #ccc;
      font-size: 11px;
    }

    @media (max-width: 767px) {
      .footer-main-row {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .footer-left,
      .footer-center,
      .footer-right {
        text-align: center;
        margin-left: 0;
        margin-right: 0;
      }

      .portal-footer-social {
        flex-direction: column;
        gap: 8px;
      }
    }

    /* ====== LOGO DILEPAS DARI FLOW ====== */
    header#home {
      position: relative;
      z-index: 10000;
    }

    .portal-floating-logo {
      position: fixed;
      left: 120px;
      /* geser horizontal logo */
      z-index: 10001;
      pointer-events: auto;
      transform-origin: left top;
      transition: top 0.25s ease, transform 0.25s ease;
    }

    .portal-floating-logo img {
      height: 70px;
      width: auto;
      display: block;
      transition: opacity 0.25s ease;
    }

    body.logo-large .portal-floating-logo {
      top: 10px;
      transform: scale(1);
    }

    body.logo-small .portal-floating-logo {
      top: 10px;
      transform: scale(1);
    }
  </style>

  @stack('head')
</head>

<body class="logo-large">
  {{-- PRELOADER --}}
  <div class="se-pre-con"></div>

  {{-- NAVBAR --}}
  <header id="home">

    {{-- LOGO MENGAMBANG, DI LUAR FLOW NAVBAR --}}
    <div class="portal-floating-logo">
      <a href="{{ route('portal.home') }}">
        <img id="portal-logo-img" src="{{ asset('portal/assets/img/logo.png') }}" alt="Logo">
      </a>
    </div>

    <nav class="navbar navbar-default bootsnav">
      <div class="container">

        {{-- AREA KANAN --}}
        <div class="attr-nav">
          <ul>
            <li class="nav-divider" aria-hidden="true"></li>

            @guest
              <li>
                <a href="{{ route('login') }}" class="btn-login-solid">Masuk</a>
              </li>
            @else
              @php
                $fullName = auth()->user()->name;
                $shortName = mb_strlen($fullName) > 8 ? mb_substr($fullName, 0, 8) . '...' : $fullName;
              @endphp

              <li class="profile-menu-wrapper">
                <a href="javascript:void(0)" class="navbar-avatar">
                  @php
                    $u = auth()->user();
                    $avatarSrc = !empty($u->photo_path)
                      ? asset('storage/' . $u->photo_path) . '?v=' . optional($u->updated_at)->timestamp
                      : ($u->profile_photo_url ?? asset('portal/assets/img/avatar-default.png'));
                  @endphp

                  <img src="{{ $avatarSrc }}" alt="Avatar">

                  alt="Profil">
                </a>
                <span class="navbar-username">{{ $shortName }}</span>

                <div class="profile-dropdown">
                  <div class="profile-dropdown-header">
                    <div class="profile-dropdown-avatar">
                      @php
                        $u = auth()->user();
                        $avatarSrc = !empty($u->photo_path)
                          ? asset('storage/' . $u->photo_path) . '?v=' . optional($u->updated_at)->timestamp
                          : ($u->profile_photo_url ?? asset('portal/assets/img/avatar-default.png'));
                      @endphp

                      <img src="{{ $avatarSrc }}" alt="Avatar">

                      alt="Profil">
                    </div>
                    <div>
                      <div class="profile-dropdown-info-name">
                        {{ auth()->user()->name }}
                      </div>
                      <div class="profile-dropdown-info-sub">
                        ID Pelanggan: {{ auth()->user()->id }}
                      </div>
                    </div>
                  </div>

                  <div class="profile-divider"></div>

                  <div class="profile-dropdown-body">
                    {{-- ✅ Dashboard hanya untuk non-Pelanggan --}}
                    @unlessrole('Pelanggan')
                    <a href="{{ route('dashboard') }}" class="profile-item profile-item-main">
                      Dashboard
                    </a>

                    <div class="profile-divider"></div>
                    @endunlessrole

                    <a href="{{ route('portal.account') }}" class="profile-item">Akun Saya</a>


                    <a href="{{ route('portal.pengaduan.mine') }}" class="profile-item">
                      Pengaduan Saya
                    </a>

                    <div class="profile-divider"></div>

                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="profile-item-btn profile-item-logout">
                        Logout
                      </button>
                    </form>
                  </div>

                </div>
              </li>
            @endguest
          </ul>
        </div>

        {{-- LOGO DI NAVBAR HEADER: SEKARANG HANYA TOMBOL TOGGLE --}}
        <div class="navbar-header">
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
            <i class="fa fa-bars"></i>
          </button>
        </div>

        {{-- MENU --}}
        <div class="collapse navbar-collapse" id="navbar-menu">
          <ul class="nav navbar-nav navbar-right" data-in="#" data-out="#">
            <li class="{{ request()->routeIs('portal.home') ? 'active' : '' }}">
              <a href="{{ route('portal.home') }}">BERANDA</a>
            </li>

            <li class="{{ request()->routeIs('portal.about') ? 'active' : '' }}">
              <a href="{{ route('portal.about') }}">TENTANG</a>
            </li>

            <li class="{{ request()->routeIs('portal.news*') ? 'active' : '' }}">
              <a href="{{ route('portal.news') }}">BERITA</a>
            </li>

            <li class="dropdown {{ request()->routeIs('portal.pengaduan.*') ? 'active' : '' }}">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">PENGADUAN</a>
              <ul class="dropdown-menu">
                <li class="{{ request()->routeIs('portal.pengaduan.create') ? 'active' : '' }}">
                  <a href="{{ route('portal.pengaduan.create') }}">Buat Pengaduan</a>
                </li>
                <li class="{{ request()->routeIs('portal.pengaduan.mine') ? 'active' : '' }}">
                  <a href="{{ route('portal.pengaduan.mine') }}">Pengaduan Saya</a>
                </li>
                <li class="{{ request()->routeIs('portal.pengaduan.tracking') ? 'active' : '' }}">
                  <a href="{{ route('portal.pengaduan.tracking') }}">Tracking Pengaduan</a>
                </li>
              </ul>
            </li>

            @auth
  @php
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $dropdownNotifs = auth()->user()->unreadNotifications()->latest()->take(5)->get();
  @endphp

  <li class="dropdown nav-notif">
  {{-- ✅ hover only: tidak bisa diklik / tidak pindah halaman --}}
  <a href="javascript:void(0)"
     class="nav-notif-link"
     title="Notifikasi"
     onclick="return false;"
     style="cursor: default;">

      <span class="notif-icon-wrapper">
        <i class="fas fa-bell"></i>

        {{-- ✅ badge sesuai unread --}}
        @if($unreadCount > 0)
          <span class="notif-badge">{{ $unreadCount }}</span>
        @endif
      </span>
    </a>

    {{-- ✅ hover buka dropdown (sudah ditangani CSS bootsnav kamu untuk li.dropdown) --}}
    <ul class="dropdown-menu notif-dropdown">
      <li>
        <div class="notif-head">
          <div class="title">
            <i class="fas fa-bell"></i>
            <span>Notifikasi Baru Diterima</span>
          </div>
        </div>

        <div class="notif-body">
          @if($dropdownNotifs->count() === 0)
            <div class="notif-empty">Belum ada notifikasi baru.</div>
          @else
            @foreach($dropdownNotifs as $n)
              @php
                $d = $n->data ?? [];
                $title = $d['title'] ?? 'Notifikasi';
                $msg = $d['message'] ?? ($d['body'] ?? 'Ada pembaruan pada pengaduan kamu.');
                $time = optional($n->created_at)->diffForHumans();
              @endphp

              {{-- klik notifikasi -> route logs.open (punyamu sudah ada di web.php) --}}
              <a class="notif-item" href="{{ route('portal.notif.open', $n->id) }}">
                <span class="notif-dot"></span>
                <div class="notif-content">
                  <p class="notif-title">{{ $title }}</p>
                  <p class="notif-desc">{{ $msg }}</p>
                  <div class="notif-time">{{ $time }}</div>
                </div>
              </a>
            @endforeach
          @endif
        </div>

        <div class="notif-foot">
  <button
    type="button"
    id="btnReadAllNotif"
    data-url="{{ route('logs.readAll') }}"
  >
    Tandai sudah dibaca
  </button>
</div>

      </li>
    </ul>
  </li>
@endauth

          </ul>
        </div>

      </div>
    </nav>
  </header>

  @yield('content')

  {{-- FOOTER PORTAL SIPPDAM --}}
  <footer class="portal-footer">
    <div class="container">
      <div class="row">
        <div class="col-xs-12 portal-footer-social">
          <div class="social-title">Sosial Media Resmi</div>
          <div class="social-icons">
            <a href="#" class="social-icon social-icon-facebook" aria-label="Facebook SIPPDAM" title="Facebook">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-icon social-icon-instagram" aria-label="Instagram SIPPDAM" title="Instagram">
              <i class="fab fa-instagram"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="footer-main-row">
        <div class="footer-left">
          <img src="{{ asset('portal/assets/img/logohitam.png') }}" alt="SIPPDAM" class="footer-logo-img">
        </div>

        <div class="footer-center">
          <div class="portal-footer-links">
            <a href="{{ route('portal.about') }}">Profil Perusahaan</a>
            <span class="sep">|</span>
            <a href="#">Kontak</a>
            <span class="sep">|</span>
            <a href="{{ route('portal.pengaduan.create') }}">Pengaduan</a>
            <span class="sep">|</span>
            <a href="#">FAQ</a>
            <span class="sep">|</span>
            <a href="#">Kebijakan Privasi</a>
            <span class="sep">|</span>
            <a href="#">Syarat &amp; Ketentuan</a>
          </div>
        </div>

        <div class="footer-right">
          &copy; {{ date('Y') }} PERUMDAM Tirta Pawan Ketapang
        </div>
      </div>
    </div>
  </footer>

  {{-- JS --}}
  <script src="{{ asset('portal/assets/js/jquery-1.12.4.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/bootsnav.js') }}"></script>
  <script src="{{ asset('portal/assets/js/wow.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/count-to.js') }}"></script>
  <script src="{{ asset('portal/assets/js/Chart.min.js') }}"></script>
  <script src="{{ asset('portal/assets/js/main.js') }}"></script>

  {{-- fallback preloader --}}
  <script>
    (function () {
      function hidePreloader() {
        var pre = document.querySelector('.se-pre-con');
        if (pre) pre.style.display = 'none';
      }
      window.addEventListener('load', hidePreloader);
      document.addEventListener('DOMContentLoaded', hidePreloader);
      window.addEventListener('error', hidePreloader, true);
    })();
  </script>

  @stack('scripts')

  <script>
document.addEventListener('DOMContentLoaded', function () {
  const btn = document.getElementById('btnReadAllNotif');
  if (!btn) return;

  btn.addEventListener('click', async function () {
    const url = btn.getAttribute('data-url');
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    btn.disabled = true;

    try {
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': token,
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
      });

      if (!res.ok) throw new Error('Request failed');

      // ✅ 1) hapus badge
      const badge = document.querySelector('.nav-notif .notif-badge');
      if (badge) badge.remove();

      // ✅ 2) kosongkan list notifikasi
      const body = document.querySelector('.notif-dropdown .notif-body');
      if (body) {
        body.innerHTML = '<div class="notif-empty">Belum ada notifikasi baru.</div>';
      }

    } catch (e) {
      console.error(e);
      alert('Gagal menandai notifikasi. Coba lagi ya.');
    } finally {
      btn.disabled = false;
    }
  });
});
</script>

</body>

</html>