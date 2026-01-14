{{-- resources/views/portal/pengaduan/show.blade.php --}}
@extends('layouts.portal')

@section('title', 'Detail Pengaduan')

@php
  /** @var \App\Models\Pengaduan $p */
  use Illuminate\Support\Str;
  $user = auth()->user();
@endphp

@push('head')
<style>
  /* ===============================
     HERO BACKGROUND FULL 1 LAYAR (samain create/mine/tracking)
     =============================== */
  .pengaduan-show-hero{
    min-height: 100vh;
    width: 100%;

    background-image: url('{{ asset('portal/assets/img/bg/show-page-bg.png') }}');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center 70%;
    background-attachment: fixed;

    padding-top: 90px;
    padding-bottom: 90px;
    overflow: hidden;
  }

  /* Judul tengah */
  .page-title-center{
    text-align:center;
    margin: 0 0 18px;
  }
  .page-title-center h2{
    margin:0;
    font-weight:800;
    letter-spacing:.02em;
    color:#1e3a8a;
    font-size:34px;
  }

  /* ===== Nomor Tiket jadi CARD putih ===== */
  .page-title-center .ticket-sub{
    margin-top:30px;
    display:flex;
    justify-content:center;
  }
  .ticket-pill{
    background: rgba(255,255,255,.95);
    border: 1px solid rgba(2,132,199,.12);
    border-radius: 14px;
    padding: 10px 14px;
    box-shadow: 0 10px 25px rgba(15,23,42,.08);
    color:#0f172a;
    font-size:14px;
    font-weight:700;
  }
  .ticket-pill code{
    background: transparent;
    padding: 0;
    margin-left: 6px;
    font-weight:900;
    color:#ef4444;
    font-size:14px;
  }

  /* Card glass (sama tema) */
  .glass-card{
    background: rgba(255,255,255,.92);
    border-radius: 18px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, .10);
    padding: 24px;
    border: 1px solid rgba(2,132,199,.10);
    margin-bottom: 18px;
  }

  /* Table detail */
  .detail-table th{
    width:160px;
    color:#0f172a;
    font-weight:700;
    font-size:14px;
    vertical-align:top;
  }
  .detail-table td{
    font-size:14px;
    color:#111827;
  }

  /* Badge status */
  .status-pill{
    display:inline-block;
    padding:.35rem .75rem;
    border-radius:999px;
    font-size:12px;
    font-weight:800;
    color:#fff;
    text-transform:capitalize;
  }

  /* Foto bukti */
  .bukti-grid img{
    object-fit: cover;
    width: 100%;
    height: 160px;
    border-radius: 12px;
  }

  /* Tombol back */
  .btn-back{
    border-radius: 12px;
    padding: 10px 14px;
    font-weight: 700;
  }

  /* ========== FEEDBACK & LOG: samakan panel bootstrap lama jadi “glass” ========== */
  .glass-card.panel{
    border: 1px solid rgba(2,132,199,.10) !important;
    box-shadow: 0 18px 45px rgba(15, 23, 42, .10) !important;
    border-radius: 18px !important;
    overflow: hidden;
  }
  .glass-card.panel .panel-heading{
    background: rgba(241,245,249,.90) !important;
    border-bottom: 1px solid rgba(2,132,199,.10) !important;
    padding: 14px 18px !important;
    font-weight: 800;
    color:#0f172a;
  }
  .glass-card.panel .panel-body{
    padding: 18px !important;
    background: transparent !important;
  }

  /* ===== Rating Bintang ===== */
  .rating-row {
    direction: rtl;
    display: inline-flex;
    gap: 4px;
  }
  .rating-row input { display: none; }
  .rating-row label {
    font-size: 28px;
    cursor: pointer;
    color: #d1d5db;
    transition: .15s;
    margin: 0;
  }
  .rating-row input:checked ~ label,
  .rating-row label:hover,
  .rating-row label:hover ~ label {
    color: #fbbf24;
  }
  .rating-secondary label { font-size: 24px; }

  .feedback-criteria-label {
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 2px;
    color:#0f172a;
  }
  .feedback-criteria-desc {
    font-size: 12px;
    color: #6b7280;
    margin-top: -2px;
    margin-bottom: 6px;
  }

  /* ===============================
     LOG CARD tema
     =============================== */
  .portal-log-wrapper {
    margin-top: 16px;
    margin-bottom: 30px;
  }

  .portal-log-card {
    background: rgba(255,255,255,.92);
    border: 1px solid rgba(2,132,199,.10);
    border-radius: 16px;
    box-shadow: 0 14px 35px rgba(15,23,42,.08);
    margin-bottom: 14px;
    overflow: hidden;
    font-size: 14px;
  }

  .portal-log-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    background: rgba(241,245,249,.90);
    border-bottom: 1px solid rgba(2,132,199,.10);
  }

  .portal-log-actor { font-size: 14px; color:#0f172a; }
  .portal-log-sep { margin: 0 6px; color:#64748b; }
  .portal-log-time { font-size: 12px; color: #64748b; }
  .portal-log-status { font-size: 12px; color: #334155; font-weight:700; }

  .portal-log-body {
    padding: 14px 16px 16px 16px;
  }

  .portal-log-title {
    font-weight: 800;
    font-size: 15px;
    margin-bottom: 6px;
    color:#0f172a;
  }

  .portal-log-text {
    font-size: 14px;
    line-height: 1.55;
    color: #111827;
  }

  .portal-log-text a {
    color: #2563eb;
    text-decoration: underline;
  }
  .portal-log-text a:hover { text-decoration: none; }

  .portal-log-divider { display:none; }

  .portal-log-footer {
    padding: 10px 16px;
    text-align: right;
    font-size: 12px;
    background: rgba(241,245,249,.65);
    border-top: 1px solid rgba(2,132,199,.10);
  }

  .portal-log-footer a {
    color: #2563eb;
    text-decoration: underline;
    font-weight:700;
  }
  .portal-log-footer a:hover { text-decoration: none; }
</style>
@endpush

@section('content')

  @php
    $C = [
      'baru'      => '#18d4f5ff',
      'diterima'  => '#ffae00ff',
      'diproses'  => '#e100ffff',
      'dikerjakan'=> '#0059ffff',
      'ditunda'   => '#6b7280',
      'selesai'   => '#32CD32',
      'ditolak'   => '#ef4444',
    ];
    $clr = $C[$p->status] ?? '#999';
  @endphp

  {{-- Breadcrumb DIHILANGKAN --}}
  {{-- @include('portal.partials.breadcrumb', ['current' => 'DETAIL PENGADUAN']) --}}

  <div class="pengaduan-show-hero">
    <div class="container">
      <div class="row">
        <div class="col-md-10 col-md-offset-1">

          {{-- Title ditengah (samain halaman lain) --}}
          <div class="page-title-center">
            <h2>Detail Pengaduan</h2>

            {{-- ✅ Nomor tiket pakai card putih --}}
            <div class="ticket-sub">
              <div class="ticket-pill">
                Nomor Tiket:
                <code>{{ $p->nomor_tiket ?? '-' }}</code>
              </div>
            </div>
          </div>

          {{-- ================= DETAIL PENGADUAN ================= --}}
          <div class="glass-card">
            <div class="row">
              <div class="col-sm-6">
                <table class="table table-borderless detail-table">
                  <tr>
                    <th>Nama Pengadu</th>
                    <td>{{ $p->nama_pengadu ?? $p->nama_pelanggan ?? '-' }}</td>
                  </tr>
                  <tr>
                    <th>ID Pelanggan</th>
                    <td>{{ $p->no_pelanggan ?? '-' }}</td>
                  </tr>
                  <tr>
                    <th>Alamat</th>
                    <td>{{ $p->alamat ?? '-' }}</td>
                  </tr>
                  <tr>
                    <th>Status</th>
                    <td>
                      <span class="status-pill" style="background:{{ $clr }};">
                        {{ $p->status }}
                      </span>
                    </td>
                  </tr>
                </table>
              </div>

              <div class="col-sm-6">
                <table class="table table-borderless detail-table">
                  <tr>
                    <th>Tanggal Buat</th>
                    <td>{{ optional($p->created_at)->format('d M Y H:i') }}</td>
                  </tr>
                  <tr>
                    <th>Petugas</th>
                    <td>{{ $p->petugas->name ?? '-' }}</td>
                  </tr>
                  <tr>
                    <th>Kategori</th>
                    <td>{{ str_replace('_', ' ', ucfirst($p->kategori ?? $p->kategori_kode ?? '-')) }}</td>
                  </tr>
                  <tr>
                    <th>Koordinat</th>
                    <td>
                      @if(!empty($p->lat) && !empty($p->lng))
                        {{ number_format($p->lat, 6) }}, {{ number_format($p->lng, 6) }}
                      @else
                        -
                      @endif
                    </td>
                  </tr>
                </table>
              </div>
            </div>

            <hr>

            <h4 style="font-weight:800;color:#0f172a;">Detail Masalah</h4>
            <p class="mb-0" style="color:#111827;">{{ $p->deskripsi ?? '-' }}</p>

            {{-- Foto bukti --}}
            @php $bukti = $p->photos->where('tipe', 'pelanggan'); @endphp
            @if($bukti->isNotEmpty())
              <hr>
              <h4 style="font-weight:800;color:#0f172a;">Foto Bukti</h4>
              <div class="row bukti-grid">
                @foreach($bukti as $ph)
                  <div class="col-xs-6 col-sm-4 col-md-3 mb-10">
                    <a href="{{ asset('storage/' . $ph->path) }}" target="_blank" rel="noopener">
                      <img src="{{ asset('storage/' . $ph->path) }}" class="img-responsive img-thumbnail" alt="bukti">
                    </a>
                  </div>
                @endforeach
              </div>
            @endif
          </div>

          {{-- Tombol kembali --}}
          <div class="text-right" style="margin-bottom: 20px;">
            <a href="{{ route('portal.pengaduan.mine') }}" class="btn btn-default btn-back">
              &laquo; Kembali ke daftar
            </a>
          </div>

          {{-- ================= FEEDBACK SECTION ================= --}}
          @if(auth()->check() && $user->hasAnyRole(['Pelanggan', 'pelanggan']))
            <div id="feedback-section" class="panel panel-default glass-card portal-feedback-card">
              <div class="panel-heading clearfix">
                <div class="pull-left">
                  <strong>Penilaian Layanan</strong>
                </div>
                <div class="pull-right">
                  @if($p->feedback)
                    <span class="label label-success">Sudah dinilai</span>
                  @endif
                </div>
              </div>

              <div class="panel-body">

                @if($p->status !== \App\Models\Pengaduan::ST_SELESAI)
                  <p class="text-muted mb-0">
                    Anda dapat memberikan penilaian setelah pengaduan ini berstatus
                    <strong>Selesai</strong>.
                  </p>

                @elseif($p->feedback)
                  <p><strong>Rating Petugas:</strong>
                    {{ $p->feedback->rating_trandis ?? '-' }}/5
                  </p>

                  @if($p->feedback->komentar_trandis)
                    <p class="mb-1"><strong>Komentar untuk petugas:</strong></p>
                    <p class="mb-0">{{ $p->feedback->komentar_trandis }}</p>
                  @endif

                  @if($p->feedback->rating_website)
                    <hr>
                    <p><strong>Rating Website:</strong>
                      {{ $p->feedback->rating_website }}/5
                    </p>
                    @if($p->feedback->komentar_website)
                      <p class="mb-1"><strong>Saran untuk website:</strong></p>
                      <p class="mb-0">{{ $p->feedback->komentar_website }}</p>
                    @endif
                  @endif

                @else
                  {{-- FORM FEEDBACK --}}
                  <form id="portal-feedback-form" action="{{ route('portal.ticket.feedback.store', $p->nomor_tiket) }}" method="POST">
                    @csrf

                    <input type="hidden" name="rating_trandis" id="rating_trandis_input">
                    <input type="hidden" name="rating_website" id="rating_website_input">

                    <h4 class="mb-10" style="font-weight:800;color:#0f172a;">Penilaian Petugas</h4>
                    <p class="text-muted" style="margin-top:-5px;">
                      1 = sangat buruk, 5 = sangat baik. Nilai keseluruhan petugas akan diambil dari rata-rata aspek di bawah.
                    </p>

                    {{-- Keramahan --}}
                    <div class="mb-2">
                      <div class="feedback-criteria-label">Keramahan</div>
                      <div class="feedback-criteria-desc">Sikap sopan, ramah, dan menyenangkan saat melayani pengguna.</div>
                      <div class="rating-row mb-1">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="petugas_keramahan_{{ $i }}" name="petugas_keramahan" value="{{ $i }}">
                          <label for="petugas_keramahan_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    {{-- Kecepatan --}}
                    <div class="mb-2">
                      <div class="feedback-criteria-label">Kecepatan Pelayanan</div>
                      <div class="feedback-criteria-desc">Seberapa cepat petugas merespons dan menyelesaikan pelayanan.</div>
                      <div class="rating-row mb-1">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="petugas_kecepatan_{{ $i }}" name="petugas_kecepatan" value="{{ $i }}">
                          <label for="petugas_kecepatan_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    {{-- Kecakapan --}}
                    <div class="mb-2">
                      <div class="feedback-criteria-label">Kecakapan Petugas</div>
                      <div class="feedback-criteria-desc">Kemampuan petugas memahami tugas dan menangani pengaduan dengan baik.</div>
                      <div class="rating-row mb-1">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="petugas_kecakapan_{{ $i }}" name="petugas_kecakapan" value="{{ $i }}">
                          <label for="petugas_kecakapan_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    {{-- Profesionalitas --}}
                    <div class="mb-3">
                      <div class="feedback-criteria-label">Profesionalitas</div>
                      <div class="feedback-criteria-desc">Etika kerja petugas, termasuk kerapihan dan ketelitian.</div>
                      <div class="rating-row mb-1">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="petugas_profesionalitas_{{ $i }}" name="petugas_profesionalitas" value="{{ $i }}">
                          <label for="petugas_profesionalitas_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    <div class="mb-3" style="margin-top:10px; margin-bottom:20px;">
                      <label><strong>Komentar untuk petugas</strong> (opsional)</label>
                      <textarea name="komentar_trandis" rows="3" class="form-control">{{ old('komentar_trandis') }}</textarea>
                      @error('komentar_trandis') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <h4 class="mb-10" style="font-weight:800;color:#0f172a;">Penilaian Website / Sistem (opsional)</h4>
                    <p class="text-muted" style="margin-top:-5px;">
                      Jika diisi, nilai keseluruhan website akan diambil dari rata-rata aspek berikut.
                    </p>

                    {{-- Kemudahan --}}
                    <div class="mb-2">
                      <div class="feedback-criteria-label">Kemudahan Penggunaan</div>
                      <div class="feedback-criteria-desc">Website mudah dipahami dan navigasi jelas.</div>
                      <div class="rating-row mb-1 rating-secondary">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="web_kemudahan_{{ $i }}" name="web_kemudahan" value="{{ $i }}">
                          <label for="web_kemudahan_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    {{-- Kecepatan web --}}
                    <div class="mb-2">
                      <div class="feedback-criteria-label">Kecepatan Website</div>
                      <div class="feedback-criteria-desc">Halaman cepat dimuat dan tidak lama menunggu.</div>
                      <div class="rating-row mb-1 rating-secondary">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="web_kecepatan_{{ $i }}" name="web_kecepatan" value="{{ $i }}">
                          <label for="web_kecepatan_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    {{-- Stabilitas --}}
                    <div class="mb-2">
                      <div class="feedback-criteria-label">Stabilitas Sistem</div>
                      <div class="feedback-criteria-desc">Website berfungsi tanpa error atau gangguan.</div>
                      <div class="rating-row mb-1 rating-secondary">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="web_stabilitas_{{ $i }}" name="web_stabilitas" value="{{ $i }}">
                          <label for="web_stabilitas_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    {{-- Kejelasan --}}
                    <div class="mb-3">
                      <div class="feedback-criteria-label">Kejelasan Informasi</div>
                      <div class="feedback-criteria-desc">Informasi mudah dimengerti dan membantu pengguna.</div>
                      <div class="rating-row mb-1 rating-secondary">
                        @for($i = 5; $i >= 1; $i--)
                          <input type="radio" id="web_kejelasan_{{ $i }}" name="web_kejelasan" value="{{ $i }}">
                          <label for="web_kejelasan_{{ $i }}">★</label>
                        @endfor
                      </div>
                    </div>

                    <div class="mb-3" style="margin-top:10px; margin-bottom:20px;">
                      <label><strong>Saran untuk website</strong> (opsional)</label>
                      <textarea name="komentar_website" rows="3" class="form-control">{{ old('komentar_website') }}</textarea>
                      @error('komentar_website') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    @error('rating_trandis') <div class="text-danger small">{{ $message }}</div> @enderror
                    @error('rating_website') <div class="text-danger small">{{ $message }}</div> @enderror

                    <button type="submit" class="btn btn-theme" style="margin-top:8px;border-radius:12px;font-weight:700;">
                      Kirim Feedback
                    </button>
                  </form>
                @endif

              </div>
            </div>
          @endif

          {{-- ================= LOG / RIWAYAT PENGADUAN ================= --}}
          @if(isset($logs) && $logs->count())
            <div class="glass-card">
              <h4 style="margin:0 0 14px;font-weight:800;color:#0f172a;">Riwayat Pengaduan</h4>

              <div class="portal-log-wrapper">
                @php
                  $statusNow = null;
                  $fotoBefore = $p->photos->where('tipe', 'sebelum')->first();
                  $fotoAfter  = $p->photos->where('tipe', 'sesudah')->first();
                @endphp

                @foreach($logs as $log)
                  @php
                    $actor = $log->actor_name ?: optional($log->user)->name ?: 'System';
                    $rawFrom = $log->dari_status;
                    $rawTo   = $log->ke_status;
                    $from = ($rawFrom && $rawFrom !== '-') ? $rawFrom : null;
                    $to   = ($rawTo   && $rawTo   !== '-') ? $rawTo   : null;
                    $aksi = $log->aksi;

                    if (in_array($aksi, ['assign_trandis', 'set_eta', 'upload_foto'], true)) continue;

                    if ($aksi === 'create') $title = 'Pengaduan dikirim';
                    elseif ($aksi === 'update_status' && $to === 'diterima') $title = 'Pengaduan telah diterima';
                    elseif ($aksi === 'update_status' && $to === 'diproses') $title = 'Pengaduan sedang diproses';
                    elseif ($aksi === 'update_status' && $to === 'dikerjakan') $title = 'Petugas sedang bekerja di lokasi';
                    elseif ($aksi === 'update_status' && $to === 'ditunda') $title = 'Pengerjaan ditunda sementara';
                    elseif ($aksi === 'update_status' && $to === 'selesai') $title = 'Pengaduan telah diselesaikan';
                    elseif ($aksi === 'update_status' && $to === 'ditolak') $title = 'Pengaduan ditolak';
                    else $title = $log->message ?: 'Aktivitas pengaduan';

                    if ($log->catatan) $bodyText = $log->catatan;
                    elseif ($aksi === 'create') $bodyText = 'Laporan Anda telah diterima oleh sistem dan menunggu pengecekan petugas.';
                    elseif ($aksi === 'update_status' && $to === 'diterima') $bodyText = 'Pengaduan Anda telah dicek dan diterima oleh Admin. Pengaduan telah diteruskan kepada petugas untuk ditangani.';
                    elseif ($aksi === 'update_status' && $to === 'diproses') $bodyText = 'Pengaduan dalam proses penanganan. Petugas telah menetapkan waktu kedatangan dan akan segera menuju lokasi.';
                    elseif ($aksi === 'update_status' && $to === 'dikerjakan') $bodyText = 'Petugas sedang melakukan pengerjaan di lapangan.';
                    elseif ($aksi === 'update_status' && $to === 'ditunda') $bodyText = 'Pengerjaan ditunda sementara. Kami akan menginformasikan perkembangan berikutnya.';
                    elseif ($aksi === 'update_status' && $to === 'selesai') $bodyText = 'Pengerjaan telah berhasil diselesaikan oleh petugas. Terima kasih atas kesabaran Anda.';
                    elseif ($aksi === 'update_status' && $to === 'ditolak') $bodyText = 'Pengaduan tidak dapat diproses. Silakan cek keterangan pada detail pengaduan.';
                    else $bodyText = 'Status pengaduan Anda diperbarui.';

                    $headerStatusFrom = null;
                    $headerStatusTo   = null;

                    if ($aksi === 'create') {
                      if ($statusNow === null) $statusNow = $to ?: $from ?: 'baru';
                      $headerStatusFrom = $statusNow;
                    } elseif ($aksi === 'update_status') {
                      if ($statusNow === null) $statusNow = $from ?: $p->status;
                      $headerStatusFrom = $from ?: $statusNow;

                      if ($to && $to !== $headerStatusFrom) {
                        $headerStatusTo = $to;
                        $statusNow = $to;
                      } else {
                        $statusNow = $headerStatusFrom;
                      }
                    } else {
                      if ($statusNow === null) $statusNow = $from ?: $to ?: $p->status;
                      $headerStatusFrom = $statusNow;
                    }
                  @endphp

                  <div class="portal-log-card">
                    <div class="portal-log-header">
                      <div class="portal-log-actor">
                        <strong>{{ $actor }}</strong>
                        <span class="portal-log-sep">–</span>
                        <span class="portal-log-time">
                          {{ $log->created_at->format('d M Y') }} &nbsp;&nbsp;{{ $log->created_at->format('H:i') }}
                        </span>
                      </div>
                      <div class="portal-log-status">
                        Status: {{ ucfirst($headerStatusFrom) }}
                        @if($headerStatusTo)
                          &nbsp;&gt;&nbsp;{{ ucfirst($headerStatusTo) }}
                        @endif
                      </div>
                    </div>

                    <div class="portal-log-body">
                      <div class="portal-log-title">{{ $title }}</div>
                      <div class="portal-log-text">
                        {{ $bodyText }}

                        @if($aksi === 'update_status' && $to === 'dikerjakan')
                          <br>Petugas mengunggah foto sebelum dikerjakan
                          @if($fotoBefore)
                            – <a href="{{ asset('storage/' . $fotoBefore->path) }}" target="_blank" rel="noopener">lihat foto</a>
                          @endif
                        @elseif($aksi === 'update_status' && $to === 'selesai')
                          <br>Petugas mengunggah foto sesudah dikerjakan
                          @if($fotoAfter)
                            – <a href="{{ asset('storage/' . $fotoAfter->path) }}" target="_blank" rel="noopener">lihat foto</a>
                          @endif

                          @if(auth()->check() && $user->hasAnyRole(['Pelanggan', 'pelanggan']))
                            <br><br>
                            Berikan feedback pengalaman anda selama pengaduan dikerjakan
                            <a href="#feedback-section">kirim feedback</a>
                          @endif
                        @endif
                      </div>
                    </div>

                    <div class="portal-log-footer">
                      <span>Ada masalah dengan informasi ini?</span>
                      <a href="{{ route('portal.pengaduan.tracking', ['q' => $p->nomor_tiket]) }}">laporkan</a>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

        </div>
      </div>
    </div>
  </div>
@endsection

@push('head')
<script>
  // Hitung rata-rata aspek dan isi hidden input sebelum submit
  document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('portal-feedback-form');
    if (!form) return;

    function getValue(name) {
      var el = form.querySelector('input[name="' + name + '"]:checked');
      return el ? parseInt(el.value, 10) : null;
    }

    function avgOf(names) {
      var sum = 0, count = 0;
      names.forEach(function (n) {
        var v = getValue(n);
        if (v) { sum += v; count++; }
      });
      return count ? Math.round(sum / count) : null;
    }

    form.addEventListener('submit', function (e) {
      var petugasAvg = avgOf([
        'petugas_keramahan',
        'petugas_kecepatan',
        'petugas_kecakapan',
        'petugas_profesionalitas'
      ]);

      if (!petugasAvg) {
        e.preventDefault();
        alert('Silakan isi minimal satu penilaian untuk petugas.');
        return false;
      }

      document.getElementById('rating_trandis_input').value = petugasAvg;

      var webAvg = avgOf([
        'web_kemudahan',
        'web_kecepatan',
        'web_stabilitas',
        'web_kejelasan'
      ]);

      document.getElementById('rating_website_input').value = webAvg ? webAvg : '';
    });
  });
</script>
@endpush
