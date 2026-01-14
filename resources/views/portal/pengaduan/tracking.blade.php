{{-- resources/views/portal/pengaduan/tracking.blade.php --}}
@extends('layouts.portal')

@section('title','Tracking Pengaduan')

@push('head')
<style>
  /* ===============================
     BACKGROUND FULL 1 LAYAR (samain create & mine)
     =============================== */
  .track-hero{
    min-height: 100vh;
    width: 100%;
    background-image: url('{{ asset('portal/assets/img/bg/tracking-page-bg.png') }}');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center 70%;
    background-attachment: fixed;
    padding-top: 90px;
    padding-bottom: 90px;
    overflow: hidden;
  }

  /* Judul tengah */
  .page-title-center{ text-align:center; margin: 0 0 30px; }
  .page-title-center h2{
    margin:0; font-weight:800; letter-spacing:.02em;
    color:#1e3a8a; font-size:34px;
  }

  /* Card input */
  .track-card{
    max-width: 720px;
    margin: 0 auto;
    background: rgba(255,255,255,.92);
    border-radius: 18px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, .10);
    padding: 26px;
    border: 1px solid rgba(2,132,199,.10);
  }

  /* ===== Search bar model (seperti gambar kamu) ===== */
  .ticket-search{
    max-width: 800px;
    margin: 14px auto 0;
    display: flex;
    align-items: stretch;
    border-radius: 8px;
    overflow: hidden; /* biar radius nempel */
    border: 1px solid #cbd5e1;
    background: #fff;
  }

  .ticket-search .ticket-input{
    flex: 1 1 auto;
    height: 50px;
    border: 0 !important;
    outline: none !important;
    box-shadow: none !important;
    padding: 0 14px;
    font-size: 13px;
    color: #0f172a;
  }

  .ticket-search .ticket-input::placeholder{ color:#94a3b8; }

  .ticket-search .ticket-btn{
    flex: 0 0 auto;
    height: 50px;
    border: 0;
    padding: 0 16px;
    font-weight: 700;
    font-size: 13px;
    background: #2563eb;
    color: #fff;
  }

  .ticket-search:focus-within{
    border-color: rgba(37,99,235,.75);
    box-shadow: 0 0 0 3px rgba(37,99,235,.18);
  }
  .ticket-search .ticket-btn:hover{ filter: brightness(.95); }

  /* ====== HASIL TRACKING DITARUH DI BAWAH SEARCHBAR ====== */
  .tracking-result{
    margin-top: 30px; /* jarak dari card search */
  }

  /* Card panel versi modern */
  .track-panel{
    background: rgba(255,255,255,.92);
    border-radius: 18px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
    border: 1px solid rgba(2,132,199,.10);
    overflow: hidden;
  }
  .track-panel .track-panel-head{
    padding: 14px 18px;
    font-weight: 800;
    color:#fff;
    background: #2563eb;
    border-bottom: 1px solid rgba(2,132,199,.10);
  }
  .track-panel .track-panel-body{ padding: 18px; }

  /* ===== BADGE STATUS (PAKAI WARNA DARI MAP $C) ===== */
  .status-badge{
    display: inline-block;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 800;
    font-size: 12px;
    letter-spacing: .06em;
    color: #fff;
    line-height: 1;
    box-shadow: 0 8px 18px rgba(15, 23, 42, .10);
    border: 1px solid rgba(255,255,255,.35);
  }

  /* =========================================================
     TIMELINE COLORS - DISAMAKAN DENGAN TEMA BIRU SIPPDAM
     ========================================================= */
  :root{
    --tl-primary: #2563eb;   /* biru tombol */
    --tl-primary-2:#60a5fa;  /* biru muda */
    --tl-navy:    #1e3a8a;   /* biru gelap judul */
    --tl-muted:   #cbd5e1;   /* abu garis */
    --tl-muted-2: #e5e7eb;   /* abu muda */
  }

  /* ===== ASCENDING TIMELINE (bawah → atas) ===== */
  .tl{
    position: relative;
    list-style: none;
    padding: 0;
    margin: 0 0 0 24px;
    display: flex;
    flex-direction: column-reverse;
  }
  .tl li{ position: relative; padding: 0 0 22px 46px; }

  /* default dot/line */
  .tl li::before{
    content: "";
    position: absolute;
    left: 13px;
    top: 7px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid var(--tl-primary-2);
    box-shadow: 0 0 0 2px #fff;
    z-index: 2;
  }
  .tl li::after{
    content: "";
    position: absolute;
    left: 20px;
    top: 18px;
    width: 2px;
    height: 100%;
    background: var(--tl-primary-2);
    z-index: 1;
  }
  .tl li:first-child::after{ display:none !important; }

  /* DONE: biru muda */
  .tl li.done::before { border-color: var(--tl-primary-2); background: #fff; }
  .tl li.done::after  { background: var(--tl-primary-2); }

  /* CURRENT: biru utama */
  .tl li.current::before { border-color: var(--tl-primary); background: var(--tl-primary); }
  .tl li.current::after {
    background: repeating-linear-gradient(to bottom, rgba(37,99,235,.65) 0 6px, transparent 6px 12px);
  }

  /* FUTURE: abu */
  .tl li.future::before { border-color: var(--tl-muted); background: var(--tl-muted-2); }
  .tl li.future::after {
    background: repeating-linear-gradient(to bottom, var(--tl-muted-2) 0 6px, transparent 6px 12px);
  }

  .tl-title { font-weight: 800; color: #0f172a; }
  .tl-sub { color: #6b7280; font-style: italic; }

  /* ✅ note tambahan untuk alasan/catatan */
  .tl-note{
    margin-top: 6px;
    color: #475569;
    font-size: 13px;
    line-height: 1.35;
  }
</style>
@endpush

@section('content')
@php
  use Illuminate\Support\Str;

  $hasQuery = request()->filled('q');

  // MAP WARNA STATUS (samain dengan halaman lain)
  $C = [
    'baru'         => '#18d4f5ff',
    'diterima'     => '#ffae00ff',
    'diproses'     => '#e100ffff',
    'dikerjakan'   => '#0059ffff',
    'ditunda'      => '#6b7280',
    'selesai'      => '#32CD32',
    'ditolak'      => '#ef4444',
  ];
@endphp

<div class="track-hero">
  <div class="container">

    <div class="page-title-center">
      <h2>Tracking Pengaduan</h2>
    </div>

    <div class="track-card text-center">
      <form action="{{ route('portal.pengaduan.tracking') }}" method="get">
        <div class="ticket-search">
          <input type="text"
                 name="q"
                 class="ticket-input"
                 placeholder="Nomor Tiket Pengaduan"
                 value="{{ request('q') }}"
                 required>
          <button type="submit" class="ticket-btn">Cari Tiket</button>
        </div>
      </form>
    </div>

    {{-- HASIL TRACKING SEKARANG MUNCUL DI BAWAH SEARCHBAR --}}
    <div class="tracking-result">
      @if(!$hasQuery)
      @else
        @if(!isset($ticket) || !$ticket)
          <div class="alert alert-danger text-center mb-0">
            Nomor tiket <strong>{{ request('q') }}</strong> tidak ditemukan. Pastikan nomor tiket benar.
          </div>
        @else
          @php
            $statusKey   = Str::of($ticket->status ?? '')->lower()->trim()->toString();
            $statusColor = $C[$statusKey] ?? '#2563eb';
          @endphp

          <div class="row">
            {{-- Info tiket --}}
            <div class="col-md-4 mb-3">
              <div class="track-panel">
                <div class="track-panel-head">Informasi Tiket</div>
                <div class="track-panel-body">
                  <p class="mb-2"><strong>Nomor</strong><br>{{ $ticket->nomor_tiket }}</p>
                  <p class="mb-2"><strong>Nama Pengadu</strong><br>{{ $ticket->nama_pengadu ?? $ticket->nama_pelanggan }}</p>
                  <p class="mb-2"><strong>Kategori</strong><br>
                    {{ str_replace('_',' ', ucfirst($ticket->kategori ?? $ticket->kategori_kode ?? '-')) }}
                  </p>

                  <p class="mb-0"><strong>Status</strong><br>
                    <span class="status-badge" style="background: {{ $statusColor }};">
                      {{ $ticket->status }}
                    </span>
                  </p>
                </div>
              </div>
            </div>

            {{-- Timeline --}}
            <div class="col-md-8">
              <div class="track-panel">
                <div class="track-panel-head">Timeline</div>
                <div class="track-panel-body">
                  @php
                    // ambil log terbaru (paling atas), tapi UI tetap ascending karena .tl pakai column-reverse
                    $logs = $ticket->logs()->oldest()->get();

                    // helper label status biar rapi (opsional)
                    $labelStatus = function ($s) {
                      if (!$s) return null;
                      return ucfirst(str_replace('_',' ', $s));
                    };
                  @endphp

                  <ul class="tl">
                    @forelse($logs as $log)
                      @php
                        $state = $loop->first ? 'current' : 'done';
                        $waktu = $log->created_at->format('g:i A, F j, Y');

                        $from = $labelStatus($log->dari_status ?? null);
                        $to   = $labelStatus($log->ke_status ?? null);

                        // ✅ judul timeline sinkron: dari_status -> ke_status
                        if ($to) {
                          $title = $from && strtolower($from) !== strtolower($to)
                              ? "Status: {$from} → {$to}"
                              : "Status menjadi {$to}";
                        } elseif (!empty($log->aksi)) {
                          $title = ucfirst(str_replace('_',' ', $log->aksi));
                        } else {
                          $title = 'Perubahan status';
                        }

                        // ✅ catatan/alasan
                        $note = $log->message ?? $log->catatan ?? null;
                      @endphp

                      <li class="{{ $state }}">
                        <div class="tl-title">{{ $title }}</div>
                        <div class="tl-sub">{{ $waktu }}</div>

                        @if($note)
                          <div class="tl-note">{{ $note }}</div>
                        @endif
                      </li>
                    @empty
                      <li class="current">
                        <div class="tl-title">Pengaduan dibuat</div>
                        <div class="tl-sub">{{ optional($ticket->created_at)->format('g:i A, F j, Y') }}</div>
                      </li>
                    @endforelse

                    <li class="future">
                      <div class="tl-title">Tahap berikutnya</div>
                      <div class="tl-sub">Menunggu proses selanjutnya…</div>
                    </li>
                  </ul>

                </div>
              </div>
            </div>
          </div>
        @endif
      @endif
    </div>

  </div>
</div>
@endsection
