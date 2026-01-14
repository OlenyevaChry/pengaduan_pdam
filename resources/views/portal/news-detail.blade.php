{{-- resources/views/portal/news-detail.blade.php --}}
@extends('layouts.portal')

@section('title', 'Berita')

@push('head')
  <style>
    /* ===============================================
        BACKGROUND HALAMAN (sama dengan halaman news)
       =============================================== */
    .news-background {
      background-image: url('{{ asset('portal/assets/img/bg/about-page-bg.png') }}');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      background-attachment: fixed;
      padding-bottom: 80px;
      min-height: 100vh;
    }

    /* ====== RIBBON PINK "BERITA" – sama dengan halaman berita ====== */
    .about-header {
      margin-top: 45px;
      margin-bottom: 40px;
    }

    .about-header .container {
      padding-left: 0 !important;
    }

    .about-ribbon {
      display: flex;
      justify-content: flex-start;
      margin-left: -200px;
    }

    .about-ribbon-inner {
      padding: 26px 80px;
      background-image: url('{{ asset('portal/assets/img/bg/news-ribbon-bg.png') }}');
      background-size: 140%;
      background-position: center -40px;
      background-repeat: no-repeat;
      box-shadow: 0 16px 28px rgba(15, 23, 42, 0.35);
      transform: skewX(-14deg);
      border-radius: 4px;
    }

    .about-ribbon-inner span {
      transform: skewX(14deg);
      font-size: 50px;
      font-weight: 700;
      color: #fff;
      white-space: nowrap;
    }

    /* ======================================================
       KERTAS DETAIL BERITA
       ====================================================== */

    .news-detail-container {
      padding: 0 40px 120px;
    }

    @media (max-width: 768px) {
      .news-detail-container {
        padding: 0 16px 80px;
      }
    }

    .news-card {
      width: 100%;
      max-width: 1470px;
      margin: 0 auto 28px;
      background: #ffffff;
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 12px 28px rgba(148, 163, 184, 0.45);
    }

    .news-card-inner {
      background: transparent;
      border-radius: 0;
      overflow: visible;
    }

    /* ===== PITA "Diperbarui" ===== */
    .news-updated-text {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;

      width: 400px;
      font-weight: 800;
      font-size: 1.75rem;
      padding: 4px 24px;

      background: #3b3b40;
      color: #ffffff;
      white-space: nowrap;
    }

    .news-updated-text::before,
    .news-updated-text::after {
      content: "";
      position: absolute;
      top: 0;
      width: 0;
      height: 0;
      border-top: 18px solid transparent;
      border-bottom: 18px solid transparent;
    }

    .news-updated-text::before {
      left: 0;
      border-left: 14px solid #ffffff;
    }

    .news-updated-text::after {
      right: 0;
      border-right: 14px solid #ffffff;
    }

    /* ===== META ===== */
    .news-meta-row {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }

    .news-badge-category {
      background: #9bdb24ff;
      color: #ffffffff;
      padding: 6px 22px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 2.5rem;
    }

    .news-meta-date {
      font-weight: 800;
      font-size: 2rem;
      color: #9bdb24ff;
    }

    /* ===== JUDUL ===== */
    .news-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #111827;
      margin: 0;
    }

    /* Divider */
    .news-detail-divider {
      border: 0;
      border-top: 1px solid #e5e7eb;
      margin: 12px 0 20px;
    }

    /* Gambar berita */
    .news-card-thumb {
      width: 100%;
      aspect-ratio: 1400 / 430;
      /* ✅ sama dengan crop detail */
      border-radius: 16px;
      overflow: hidden;
      margin-bottom: 40px;
    }

    .news-card-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* Isi berita */
    .news-detail-body {
      font-size: 2rem;
      color: #374151;
      line-height: 1.7;
    }

    /* Judul besar di dalam isi berita */
    .news-detail-body h2 {
      font-size: 1px;
      /* ubah sesuai selera */
      font-weight: 800;
      color: #000000ff;
      margin-top: 1.8em;
      /* jarak dari paragraf sebelumnya */
      margin-bottom: 0.6em;
      /* jarak ke paragraf berikutnya */
    }

    /* Judul section (Periode Pelaksanaan, Kriteria, dll) */
    .news-detail-body h3 {
      font-size: 20px;
      /* sedikit lebih kecil dari h2 */
      font-weight: 800;
      color: #444444;
      margin-top: 1.6em;
      margin-bottom: 0.5em;
    }


    /* ===============================================
        GAP KUSTOM (kamu atur sesuka hati)
       =============================================== */
    .gap-update {
      margin-bottom: 14px;
    }

    /* jarak bawah pita update */
    .gap-meta {
      margin-bottom: 12px;
    }

    /* jarak bawah meta */
    .gap-title {
      margin-bottom: 20px;
    }

    /* jarak bawah judul */

    /* Tombol back */
    .news-back-wrapper {
      text-align: center;
      margin-top: 26px;
    }

    .news-back-button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 260px;
      padding: 12px 40px;
      border-radius: 999px;
      border: none;
      background: linear-gradient(135deg, #ff6bbf, #ff4fae);
      color: #fff;
      font-weight: 800;
      font-size: 1.05rem;
      letter-spacing: .03em;
      text-decoration: none;
      box-shadow: 0 12px 24px rgba(255, 105, 180, 0.38);
      transition: .12s;
    }

    .news-back-button:hover {
      transform: translateY(-1px);
      box-shadow: 0 16px 32px rgba(255, 105, 180, 0.5);
      filter: brightness(1.03);
    }
  </style>
@endpush

@section('content')

  <div class="news-background">

    {{-- RIBBON --}}
    <div class="about-header">
      <div class="container">
        <div class="about-ribbon">
          <div class="about-ribbon-inner">
            <span>Berita</span>
          </div>
        </div>
      </div>
    </div>

    {{-- KERTAS DETAIL --}}
    <div class="news-detail-container container-fluid">

      <div class="news-card">
        <div class="news-card-inner">

          {{-- PITA UPDATE --}}
          <div class="news-updated-text gap-update">
            Diperbarui: {{ $newsUpdatedAt ?? $newsDate ?? 'Tidak ada data' }}
          </div>

          {{-- META --}}
          <div class="news-meta-row gap-meta">
            <span class="news-badge-category">
              {{ $newsCategory ?? 'Pengumuman' }}
            </span>
            <span class="news-meta-date">
              {{ $newsDate ?? '2025/12/01 22:00 (WIB)' }}
            </span>
          </div>

          {{-- JUDUL --}}
          <p class="news-title gap-title">
            {{ $newsTitle ?? 'Judul Berita' }}
          </p>

          <hr class="news-detail-divider">

          {{-- GAMBAR --}}
          @if (!empty($newsCover))
            <div class="news-card-thumb">
              <img src="{{ $newsCover }}" alt="{{ $newsTitle ?? 'Cover Berita' }}">
            </div>
          @endif

          {{-- ISI --}}
          <div class="news-detail-body">
            {!! $newsBody ?? '<p>Tidak ada isi berita.</p>' !!}
          </div>

        </div>
      </div>

      {{-- BUTTON KEMBALI --}}
      <div class="news-back-wrapper">
        <a href="{{ route('portal.news') }}" class="news-back-button">
          Back to News
        </a>
      </div>

    </div>

  </div>

@endsection