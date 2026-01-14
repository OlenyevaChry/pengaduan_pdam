@extends('layouts.adminlte')
@section('page', 'Log Aktivitas')

@push('styles')
  <style>
    .notif-card { border: 1px solid #E5F0F8; border-radius: .75rem }
    .notif-item {
      border: 1px solid #eef3f8;
      border-radius: .6rem;
      padding: .75rem;
      margin-bottom: .5rem;
      background: #fff;
      position: relative;
      cursor: pointer;
      transition: .12s ease;
    }
    .notif-item.unread { background: #E6F7FF; border-color: #BEEBFF }
    .notif-item:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0,0,0,.06); }
    .notif-msg { word-break: break-word; overflow-wrap: anywhere }
    .notif-meta { color: #6b7280; font-size: .85rem }
    .pagination { margin: 0; }
    .page-link { min-width: 42px; text-align: center; }
  </style>
@endpush

@php
  /**
   * Manual pagination renderer:
   * tampilkan < prev, 3 angka (prev, current, next), > next
   */
  function simplePagination($paginator) {
      if (!$paginator || $paginator->lastPage() <= 1) return '';

      $current = $paginator->currentPage();
      $last = $paginator->lastPage();

      // tentukan 3 angka: prev, current, next (hanya yang valid)
      $pages = [];
      if ($current - 1 >= 1) $pages[] = $current - 1;
      $pages[] = $current;
      if ($current + 1 <= $last) $pages[] = $current + 1;

      // render html
      $html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center">';

      // prev
      if ($paginator->onFirstPage()) {
          $html .= '<li class="page-item disabled"><span class="page-link">&lt;</span></li>';
      } else {
          $html .= '<li class="page-item"><a class="page-link" href="'.$paginator->previousPageUrl().'">&lt;</a></li>';
      }

      // angka
      foreach ($pages as $p) {
          $url = $paginator->url($p);
          if ($p == $current) {
              $html .= '<li class="page-item active"><span class="page-link">'.$p.'</span></li>';
          } else {
              $html .= '<li class="page-item"><a class="page-link" href="'.$url.'">'.$p.'</a></li>';
          }
      }

      // next
      if ($paginator->hasMorePages()) {
          $html .= '<li class="page-item"><a class="page-link" href="'.$paginator->nextPageUrl().'">&gt;</a></li>';
      } else {
          $html .= '<li class="page-item disabled"><span class="page-link">&gt;</span></li>';
      }

      $html .= '</ul></nav>';

      return $html;
  }
@endphp

@section('content')
  <div class="row">
    {{-- UNREAD --}}
    <div class="col-md-6">
      <div class="card notif-card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong id="unreadTitle">Belum Dibaca ({{ method_exists($unread,'total') ? $unread->total() : $unread->count() }})</strong>

          <button type="button" id="btnReadAll" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-check-double"></i> Tandai semua dibaca
          </button>
        </div>

        <div class="card-body" id="unreadContainer">
          @forelse($unread as $n)
            <div class="notif-item unread js-unread"
                 data-id="{{ $n->id }}"
                 data-read-url="{{ route('logs.read', $n->id) }}"
                 data-fallback-open="{{ route('logs.open', $n->id) }}">
              <div class="notif-msg mb-1">
                {{ $n->data['message'] ?? 'Perubahan pengaduan' }}
              </div>
              <div class="notif-meta">
                <i class="far fa-clock"></i> {{ optional($n->created_at)->diffForHumans() }}
              </div>
            </div>
          @empty
            <div class="text-muted" id="emptyUnread">Tidak ada notifikasi belum dibaca.</div>
          @endforelse
        </div>

        @if(method_exists($unread,'lastPage') && $unread->lastPage() > 1)
          <div class="card-footer bg-white">
            {!! simplePagination($unread) !!}
          </div>
        @endif
      </div>
    </div>

    {{-- READ --}}
    <div class="col-md-6">
      <div class="card notif-card">
        <div class="card-header"><strong>Riwayat</strong></div>

        <div class="card-body" id="historyContainer">
          @forelse($read as $n)
            <div class="notif-item" onclick="window.location.href='{{ route('logs.open', $n->id) }}'">
              <div class="notif-msg mb-1">
                {{ $n->data['message'] ?? 'Perubahan pengaduan' }}
              </div>
              <div class="notif-meta d-flex justify-content-between">
                <span><i class="far fa-clock"></i> {{ optional($n->created_at)->diffForHumans() }}</span>
                <span><i class="far fa-check-circle"></i> dibaca</span>
              </div>
            </div>
          @empty
            <div class="text-muted">Belum ada riwayat notifikasi.</div>
          @endforelse
        </div>

        @if(method_exists($read,'lastPage') && $read->lastPage() > 1)
          <div class="card-footer bg-white">
            {!! simplePagination($read) !!}
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const csrf =
    (document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'))
    || '{{ csrf_token() }}';

  function rememberRead(id) {
    const key = 'logs_read_ids';
    const arr = JSON.parse(sessionStorage.getItem(key) || '[]');
    if (!arr.includes(id)) arr.push(id);
    sessionStorage.setItem(key, JSON.stringify(arr));
  }

  function applyRememberedReads() {
    const key = 'logs_read_ids';
    const arr = JSON.parse(sessionStorage.getItem(key) || '[]');
    if (!arr.length) return;

    arr.forEach((id) => {
      const el = document.querySelector(`.js-unread[data-id="${id}"]`);
      if (el && el.classList.contains('unread')) moveToHistory(el);
    });
  }

  function updateUnreadCount() {
    const unreadCount = document.querySelectorAll('.js-unread.unread').length;
    const title = document.getElementById('unreadTitle');
    if (title) title.textContent = `Belum Dibaca (${unreadCount})`;

    const empty = document.getElementById('emptyUnread');
    if (empty) empty.style.display = unreadCount === 0 ? 'block' : 'none';
  }

  function moveToHistory(el) {
    el.classList.remove('unread');

    const meta = el.querySelector('.notif-meta');
    if (meta) {
      meta.classList.add('d-flex', 'justify-content-between');

      if (!meta.querySelector('.js-read-badge')) {
        const badge = document.createElement('span');
        badge.className = 'js-read-badge';
        badge.innerHTML = '<i class="far fa-check-circle"></i> dibaca';
        meta.appendChild(badge);
      }
    }

    document.getElementById('historyContainer')?.prepend(el);
    updateUnreadCount();
  }

  document.addEventListener('click', async (e) => {
    const item = e.target.closest('.js-unread.unread');
    if (!item) return;

    e.preventDefault();

    moveToHistory(item);
    rememberRead(item.dataset.id);

    try {
      const res = await fetch(item.dataset.readUrl, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
      });

      const data = await res.json();
      window.location.href = data.redirect || item.dataset.fallbackOpen;
    } catch (err) {
      window.location.href = item.dataset.fallbackOpen;
    }
  });

  document.getElementById('btnReadAll')?.addEventListener('click', async () => {
    const unreadItems = Array.from(document.querySelectorAll('.js-unread.unread'));
    unreadItems.forEach(moveToHistory);
    unreadItems.forEach(el => rememberRead(el.dataset.id));

    try {
      await fetch("{{ route('logs.readAll') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
      });
    } catch (err) {
      console.warn(err);
    }
  });

  window.addEventListener('pageshow', () => applyRememberedReads());

  applyRememberedReads();
  updateUnreadCount();
</script>
@endpush
