@php
  use Illuminate\Support\Str;
  $u = auth()->user();
  $avatar = $u?->photo_path
    ? asset('storage/'.$u->photo_path)
    : 'https://ui-avatars.com/api/?name='.urlencode($u?->name ?? 'U').'&background=0b5fa9&color=fff&size=128';
  $unreadCount = $u?->unreadNotifications()->count() ?? 0;
  $recentNotifs = $u?->notifications()->latest()->limit(5)->get() ?? collect();
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  {{-- ================= LEFT ================= --}}
  <ul class="navbar-nav">
    <li class="nav-item">
      <a id="btn-pushmenu" class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>

    {{-- Hapus brand text lama --}}
    {{-- <li class="nav-item d-none d-sm-inline-block">
      <span class="nav-link text-primary font-weight-bold">SIPPDAM</span>
    </li> --}}

    {{-- Link navigasi --}}
    <li class="nav-item">
      <a href="{{ url('/portal-app') }}" class="nav-link">Home</a>
    </li>

    {{-- ✅ Contact dihapus sesuai permintaan --}}
    {{-- <li class="nav-item"><a href="{{ url('/contact') }}" class="nav-link">Contact</a></li> --}}
  </ul>

  {{-- ================= RIGHT ================= --}}
  <ul class="navbar-nav ml-auto">

    {{-- ✅ Tombol Fullscreen dihapus sesuai permintaan --}}
    {{-- <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Layar penuh">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li> --}}

    {{-- 🔔 Notifikasi --}}
    @auth
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#" aria-expanded="false" title="Notifikasi">
          <i class="far fa-bell"></i>
          @if($unreadCount > 0)
            <span class="badge badge-warning navbar-badge">{{ $unreadCount }}</span>
          @endif
        </a>

        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">
            {{ $unreadCount }} Notifikasi Belum Dibaca
          </span>
          <div class="dropdown-divider"></div>

          @forelse($recentNotifs as $n)
            <a href="{{ route('logs.open', $n->id) }}"
               class="dropdown-item {{ $n->read_at ? '' : 'font-weight-bold' }}">
              <i class="fas fa-info-circle mr-2 text-info"></i>
              {{ Str::limit(data_get($n->data,'message','Perubahan pengaduan'), 50) }}
              <span class="float-right text-muted text-sm">
                {{ optional($n->created_at)->diffForHumans() }}
              </span>
            </a>
            <div class="dropdown-divider"></div>
          @empty
            <span class="dropdown-item text-muted">Belum ada notifikasi.</span>
          @endforelse

          <a href="{{ route('logs.index') }}" class="dropdown-item dropdown-footer">
            Lihat Semua Log Aktivitas
          </a>
        </div>
      </li>
    @endauth

  </ul>
</nav>
