@php
  $u = auth()->user();
  $avatar = $u?->photo_path
    ? asset('storage/' . $u->photo_path)
    : 'https://ui-avatars.com/api/?name=' . urlencode($u?->name ?? 'U') . '&background=0b5fa9&color=fff&size=128';
  $role = $u?->getRoleNames()->first();
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-2">
  {{-- Brand --}}
  <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center">
    <span class="brand-image" style="opacity:1;">
      <i class="fas fa-tint text-white" style="font-size:20px;margin-left:6px;"></i>
    </span>
    <span class="brand-text ml-2">SIPPDAM</span>
  </a>

  <div class="sidebar">
    {{-- User panel --}}
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image">
        <a href="{{ route('dashboard') }}" class="d-block" title="Kembali ke Dashboard">
          <img src="{{ $avatar }}" class="sidebar-avatar img-circle elevation-2" alt="User Image">
        </a>
      </div>
      <div class="info">
        <div class="d-block font-weight-bold">{{ $u?->name }}</div>
        <small class="d-block text-muted" style="margin-top:-2px">{{ $role }}</small>
      </div>
    </div>

    {{-- NAV --}}
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" data-accordion="false" role="menu">

        {{-- ========= Main ========= --}}
        <li class="nav-section"><span>Main</span></li>

        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        {{-- ✅ Pengaduan jadi menu tunggal (tanpa dropdown) --}}
        <li class="nav-item">
          <a href="{{ route('daftar.pengaduan') }}"
            class="nav-link {{ request()->routeIs('daftar.pengaduan') || request()->is('pengaduan*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-clipboard-list"></i>
            <p>Pengaduan</p>
          </a>
        </li>

        <div class="nav-divider"></div>

        {{-- ========= General ========= --}}
        <li class="nav-section"><span>General</span></li>

        {{-- ⭐ Feedback Pengguna --}}
        <li class="nav-item">
          <a href="{{ route('feedback.index') }}"
            class="nav-link {{ request()->routeIs('feedback.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-star"></i>
            <p>Feedback Pengguna</p>
          </a>
        </li>

        {{-- 📜 Log Aktivitas (hanya Admin/Super Admin) --}}
@role('Admin|Super Admin')
<li class="nav-item">
  <a href="{{ route('logs.index') }}" class="nav-link {{ request()->routeIs('logs.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-stream"></i><p>Log Aktivitas</p>
  </a>
</li>
@endrole

        {{-- 👤 Tambah Pelanggan --}}
        @role('Admin|Super Admin')
        <li class="nav-item">
          <a href="{{ route('pelanggan.index') }}"
            class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-plus"></i>
            <p>Kelola Pelanggan</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('trandis.index') }}" class="nav-link {{ request()->routeIs('trandis.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-cog"></i>
            <p>Kelola Petugas</p>
          </a>
        </li>

        <li class="nav-item">
  <a href="{{ route('direktur.index') }}" class="nav-link {{ request()->routeIs('direktur.*') ? 'active' : '' }}">
    <i class="nav-icon fas fa-user-tie"></i>
    <p>Kelola Direktur</p>
  </a>
</li>


        <li class="nav-item">
          <a href="{{ route('admin.news.index') }}"
            class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-newspaper"></i>
            <p>Kelola Berita</p>
          </a>
        </li>
        @endrole

        {{-- ✅ Akun Saya / Profil / Alamat / Ubah Password sudah dihapus sebelumnya --}}
        {{-- ✅ Dropdown Pengaduan / Tambah Pengaduan / Tracking Pengaduan sudah dihapus sesuai permintaan --}}

      </ul>
    </nav>

    {{-- ================= FOOTER / LOGOUT ================= --}}
    <div class="sidebar-footer">
      <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="m-0">@csrf</form>
      <button type="button" class="btn-logout" onclick="document.getElementById('logoutForm').submit();">
        <i class="nav-icon fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </button>
    </div>

  </div>
</aside>

<style>
  .sidebar-footer {
    margin-top: auto;
    background: transparent;
    border-top: 1px solid #0f3a7d;
    padding: 0;
  }

  .sidebar-footer .btn-logout {
    display: flex;
    align-items: center;
    gap: .6rem;
    width: 100%;
    padding: 10px 16px;
    background: transparent;
    border: none;
    color: #cfe8ff;
    font-weight: 500;
    text-align: left;
    border-radius: 0;
    cursor: pointer;
    transition: background .15s ease, color .15s ease;
  }

  .sidebar-footer .btn-logout:hover,
  .sidebar-footer .btn-logout:focus {
    background: #0b5fa9;
    color: #fff;
    outline: none;
  }

  .sidebar-footer .btn-logout .nav-icon,
  .sidebar-footer .btn-logout i {
    width: 22px;
    text-align: center;
    color: #ff6b6b;
    transition: color .15s ease;
  }

  .sidebar-footer .btn-logout:hover i {
    color: #ff6b6b;
  }

  .nav-divider {
    height: 1px;
    background: #2a4b83;
    margin: 6px 10px;
    opacity: .8;
  }

  .sidebar-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
  }

  .user-panel .image {
    width: 44px;
    min-width: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .user-panel .info {
    color: #e5f2ff;
  }
</style>