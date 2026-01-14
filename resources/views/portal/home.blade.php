{{-- resources/views/portal/home.blade.php --}}
@extends('layouts.portal')
@section('title', 'Portal Pelanggan')

@push('head')
  <style>
    :root {
      --soft-bg: #ffffff;

      /* ================================
             ATUR LEBAR SECTION ABOUT DI SINI
             ================================ */
      --about-max-width: 1920px;
      /* UBAH SESUAI SELERA: 980px, 1100px, 1280px, dll */
    }

    /* ==== UTILITIES ==== */
    .bg-white {
      background: #fff;
    }

    /* ==== HERO / SLIDER ==== */
    .banner-area,
    #bootcarousel,
    #bootcarousel .carousel-inner,
    #bootcarousel .item,
    #bootcarousel .box-table {
      height: 91vh;
      min-height: 480px;
    }

    .banner-area {
      position: relative;
      overflow: hidden;
    }

    #bootcarousel .item .slider-thumb {
      position: absolute;
      inset: 0;
      background-position: top center !important;
      background-size: cover !important;
      background-repeat: no-repeat !important;
      background-color: #3e4b60;
      animation: none !important;
      transform: none !important;
    }

    .banner-area .box-table {
      display: table;
      width: 100%;
      height: 100%;
    }

    .banner-area .box-cell {
      display: table-cell;
      vertical-align: middle;
    }

    @media (max-width: 991px) {

      #bootcarousel,
      #bootcarousel .carousel-inner,
      #bootcarousel .item,
      #bootcarousel .box-table {
        height: 60vh;
      }
    }

    /* ==== HERO SOCIAL BOX ==== */
    .hero-social-box {
      position: absolute;
      left: 24px;
      bottom: 24px;
      z-index: 3;
      background: #ffffff;
      border-radius: 12px;
      padding: 10px 26px;
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.20);
      display: inline-flex;
      align-items: center;
      gap: 18px;
      font-size: 14px;
    }

    .hero-social-label {
      font-style: italic;
      font-weight: 600;
      color: #111827;
    }

    .hero-social-icons {
      display: inline-flex;
      gap: 16px;
    }

    .hero-social-icons a {
      font-size: 28px;
      transition: .15s ease;
    }

    .hero-social-icons a:hover {
      transform: scale(.9);
    }

    .icon-fb {
      color: #1877f2;
    }

    .icon-ig {
      color: #e1306c;
    }

    /* ================================
             ABOUT SECTION (FULL BACKGROUND)
           ================================ */
    .about-area {
      position: relative;
      padding: 100px 0;
      min-height: 92vh;
      background-image: url('{{ asset('portal/assets/img/portalhomeabout.png') }}');
      background-repeat: no-repeat;

      /* ATURAN BARU */
      background-size: 100%;
      /* Zoom-out sedikit */
      background-position: center 80%;
      /* geser ke atas */
    }

    .about-area::before {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(255, 255, 255, 0.3);
      backdrop-filter: blur(1px);
    }

    /* BATASI LEBAR KONTEN ABOUT */
    .about-area .container-fluid {
      max-width: var(--about-max-width);
      margin-left: auto;
      margin-right: auto;
      position: relative;
      z-index: 2;
    }

    .about-area .thumb img {
      width: 100%;
      border-radius: 6px;
    }

    .about-area .info {
      max-width: 100%;
    }

    .about-area .info.title h4 {
      text-transform: uppercase;
      font-size: 14px;
      letter-spacing: .05em;
      color: #666;
      margin-bottom: 8px;
    }

    .about-area .info.title h2 {
      font-weight: 700;
      margin-bottom: 15px;
      line-height: 1.3;
      color: #111;
    }

    .about-area .info.title p {
      margin-bottom: 12px;
      color: #444;
      line-height: 1.7;
    }

    @media(min-width:992px) {
      .about-area .info.title {
        padding-left: 40px;
      }
    }


    /* ================================
              NEWS SECTION (HALAMAN)
           ================================ */
    .news-area {
      padding: 100px 0;
      min-height: 92vh;
      /* background ambil dari layout portal */
    }

    /* wrapper kartu besar news (mirip about-card) */
    .news-wrapper {
      max-width: 1100px;
      margin: 0 auto;
      background: #f5fbff;
      border-radius: 22px;
      border: 2px solid var(--pdam-blue);
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.18);
      padding: 32px 30px 26px;
      position: relative;
    }

    .news-wrapper-title {
      text-align: center;
      margin-bottom: 28px;
    }

    .news-wrapper-title h2 {
      font-weight: 800;
      text-transform: uppercase;
      margin-bottom: 6px;
    }

    .news-wrapper-title p {
      margin: 0;
      color: #6b7280;
      font-size: 14px;
    }

    .news-wrapper-title .sep {
      height: 2px;
      width: 70px;
      background: var(--pdam-blue);
      margin: 10px auto 0;
      position: relative;
    }

    .news-wrapper-title .sep:before,
    .news-wrapper-title .sep:after {
      content: "";
      position: absolute;
      top: -6px;
      width: 14px;
      height: 14px;
      border: 2px solid var(--pdam-blue);
      border-radius: 50%;
      background: #fff;
    }

    .news-wrapper-title .sep:before {
      left: -18px;
    }

    .news-wrapper-title .sep:after {
      right: -18px;
    }

    /* PAGE NEWS */
    .news-pages {
      margin-top: 10px;
    }

    .news-page {
      display: none;
      transition: none !important;
      animation: none !important;
    }

    .news-page.is-active {
      display: block;
    }

    .news-page .row>[class^="col-"] {
      margin-bottom: 24px;
    }

    /* ========== CARD NEWS ala Uma Musume ========== */
    .news-card {
      background: #ffffff;
      border-radius: 22px;
      box-shadow: 0 16px 28px rgba(15, 23, 42, 0.16);
      border: 1px solid #e5ecff;
      overflow: hidden;
      padding: 18px 18px 22px;
      display: flex;
      flex-direction: column;
      height: 100%;
      transition: transform .15s ease, box-shadow .15s ease;
    }

    .news-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 22px 36px rgba(15, 23, 42, 0.22);
    }

    /* gambar di atas, fixed ratio */
    .news-card .thumb {
      display: block;
      width: 100%;
      padding-top: 58.333%;
      /* rasio gambar */
      background: #e5e7eb;
      border-radius: 18px;
      overflow: hidden;
      position: relative;
      margin-bottom: 18px;
    }

    .news-card .thumb img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* body card */
    .news-card .pt-3 {
      padding-top: 0 !important;
      /* override pt-3 bootstrap */
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* Sembunyikan tanggal & excerpt (judul saja) */
    .news-card .date,
    .news-card .excerpt {
      display: none !important;
    }

    /* judul di tengah */
    .news-card h4 {
      margin: 0 0 18px 0 !important;
      /* buang mt-2 bawaan */
      font-weight: 700;
      font-size: 16px;
      line-height: 1.4;
      text-align: center;
    }

    .news-card h4 a {
      color: #111827;
      text-decoration: none;
    }

    .news-card h4 a:hover {
      text-decoration: underline;
    }

    /* tombol pill gradient biru */
    .news-card .btn-outline-red {
      margin-top: auto;
      border-radius: 999px;
      padding: 10px 40px;
      background: linear-gradient(135deg, #1d4ed8, #2563eb);
      color: #ffffff;
      border: none;
      font-weight: 600;
      letter-spacing: .04em;
      text-transform: none;
      font-size: 13px;
      box-shadow: 0 12px 22px rgba(37, 99, 235, 0.4);
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .news-card .btn-outline-red:hover {
      background: linear-gradient(135deg, #1e40af, #1d4ed8);
      color: #ffffff;
      box-shadow: 0 10px 18px rgba(37, 99, 235, 0.35);
    }

    /* PAGINATION DOT & ARROW */
    .news-pagination {
      margin-top: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
    }

    .news-arrow {
      width: 34px;
      height: 34px;
      border-radius: 999px;
      border: none;
      background: #ffffff;
      box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 18px;
      color: #2563eb;
      padding: 0;
    }

    .news-arrow:disabled {
      opacity: .4;
      cursor: default;
      box-shadow: none;
    }

    .news-dot {
      width: 10px;
      height: 10px;
      border-radius: 999px;
      border: 2px solid #93c5fd;
      background: transparent;
      padding: 0;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: none !important;
      animation: none !important;
    }

    .news-dot i {
      display: none;
      font-size: 24px;
      color: #6797ffff;
    }

    .news-dot.is-active {
      border-color: transparent;
      background: transparent;
    }

    .news-dot.is-active i {
      display: inline-block;
    }

    /* =====================================================
             BOX ABOUT FLOATING (KARTU DI ATAS BG BIRU, LEBIH MEПET)
             ===================================================== */

    .about-card-wrapper {
      display: flex;
      justify-content: center;
      margin-top: 10px;
    }

    .about-card {
      position: relative;
      background: #f5fbff;
      border-radius: 18px;
      border: 2px solid var(--pdam-blue);
      padding: 34px 30px 26px;
      box-shadow: 0 16px 32px rgba(15, 23, 42, 0.18);
      max-width: 1000px;
      /* sedikit lebih mepet, tidak selebar container */
      width: 100%;
    }

    .about-card-label {
      position: absolute;
      top: -32px;
      left: 60px;
    }

    .about-card-label span {
      display: inline-block;
      background: var(--pdam-blue);
      color: #fff;
      padding: 10px 42px;
      border-radius: 8px 8px 0 0;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      font-size: 14px;
      box-shadow: 0 6px 14px rgba(37, 99, 235, 0.45);
    }

    .about-card-inner {
      display: flex;
      flex-wrap: wrap;
      gap: 28px;
      align-items: flex-start;
    }

    /* kiri: foto + tombol */
    .about-card-left {
      flex: 0 0 36%;
      max-width: 360px;
      display: flex;
      flex-direction: column;
      gap: 30px;
    }

    .about-card-photo {
      flex: 1;
      background: #e9f7ff;
      border-radius: 14px;
      border: 2px solid rgba(59, 130, 246, 0.4);
      padding: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 230px;
      margin-top: 38px;
    }

    .about-card-photo img {
      width: 100%;
      height: auto;
      border-radius: 12px;
      object-fit: cover;
    }

    .about-card-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 10px 26px;
      margin-left: 85px;
      border-radius: 999px;
      background: linear-gradient(135deg, #1d4ed8, #2563eb);
      color: #fff;
      font-weight: 600;
      font-size: 13px;
      letter-spacing: .04em;
      text-decoration: none;
      box-shadow: 0 9px 16px rgba(37, 99, 235, 0.45);
      transition: transform .15s ease, box-shadow .15s ease;
      align-self: flex-start;
    }

    .about-card-btn span {
      margin-left: 6px;
      font-size: 14px;
    }

    .about-card-btn:hover {
      transform: translateY(1px);
      box-shadow: 0 6px 10px rgba(37, 99, 235, 0.35);
      color: #fff;
    }

    /* kanan: teks + sejarah scroll */
    .about-card-right {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .about-card-right .info.title {
      padding-left: 0;
      /* override padding-left di desktop */
    }

    .about-card-history-title {
      font-size: 24px;
      font-weight: 800;
      color: var(--pdam-blue);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .about-card-history {
      flex: 1;
      background: #ffffff;
      border-radius: 14px;
      border: 2px solid rgba(148, 189, 255, 0.9);
      padding: 14px 16px;
      max-height: 500px;
      overflow-y: auto;
      font-size: 14px;
      line-height: 1.7;
      color: #222;
    }

    .about-card-history::-webkit-scrollbar {
      width: 8px;
    }

    .about-card-history::-webkit-scrollbar-track {
      background: #dbeafe;
      border-radius: 999px;
    }

    .about-card-history::-webkit-scrollbar-thumb {
      background: var(--pdam-blue);
      border-radius: 999px;
    }

    .about-card-history {
      scrollbar-width: thin;
      scrollbar-color: var(--pdam-blue) #dbeafe;
    }

    @media (max-width: 991px) {
      .about-card {
        padding: 30px 20px 22px;
      }

      .about-card-label {
        left: 24px;
      }

      .about-card-inner {
        flex-direction: column;
      }

      .about-card-left {
        max-width: 100%;
      }
    }
  </style>
@endpush



@section('content')

  {{-- ==================== HERO ==================== --}}
  <div class="banner-area auto-height title-uppercase small-first text-light text-center">
    <div id="bootcarousel" class="carousel">
      <div class="carousel-inner">

        <div class="item active">
          <div class="slider-thumb bg-cover"
            style="background-image: url('{{ asset('portal/assets/img/slide1.jpg') }}');"></div>
          <div class="box-table">
            <div class="box-cell">
              <div class="container">
                <div class="col-md-10 col-md-offset-1">
                  <div class="content">
                    <h3>Perundam Tirta Pawan Ketapang</h3>
                    <h1>Air Bersih Aman,<br>Pelayanan Semakin Dekat</h1>
                    <p>Bersama pelanggan menjaga keberlanjutan layanan air minum yang sehat dan terpercaya.</p>

                    <a href="#about-section" class="btn btn-theme btn-md">
                      Pelajari tentang PDAM
                    </a>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    {{-- Social Box --}}
    <div class="hero-social-box">
      <span class="hero-social-label">Sosial Media Resmi</span>
      <div class="hero-social-icons">
        <a href="https://www.facebook.com/PerumdamTirtaPawan/"><i class="fab fa-facebook-f icon-fb"></i></a>
        <a href="https://www.instagram.com/perumdam_tirta_pawan/?hl=en"><i class="fab fa-instagram icon-ig"></i></a>
      </div>
    </div>

  </div>



  {{-- ==================== ABOUT (FULL BG + CARD FLOATING) ==================== --}}
  <div id="about-section" class="about-area bg-white">
    <div class="container-fluid px-4 px-lg-5">
      <div class="about-card-wrapper">
        <div class="about-card">
          <div class="about-card-label">
            <span>TENTANG</span>
          </div>

          <div class="about-card-inner">
            {{-- Kiri: foto + tombol --}}
            <div class="about-card-left">
              <div class="about-card-photo">
                <img src="{{ asset('portal/assets/img/800x800.png') }}" alt="PDAM Office">
              </div>

              <a class="about-card-btn" href="{{ route('portal.about') }}">
                Selengkapnya <span>&raquo;</span>
              </a>
            </div>

            {{-- Kanan: teks + sejarah scroll --}}
            <div class="about-card-right">


              <div class="about-card-history-title">Sejarah</div>
              <div class="about-card-history">
                {{-- TEMPLATE SEJARAH – nanti kamu ganti dengan teks asli --}}
                <p>
                  PDAM Kabupaten Ketapang merupakan Badan Usaha Milik Daerah (BUMD) yang bergerak di bidang pelayanan air
                  minum bagi masyarakat Kabupaten Ketapang. Perusahaan ini didirikan berdasarkan Peraturan Daerah Nomor 3
                  Tahun 1985 dan berkedudukan di Kota Ketapang sebagai pusat kegiatan operasional serta administrasi.
                  Sejak awal pendiriannya, PDAM Kabupaten Ketapang memikul tanggung jawab utama untuk menyelenggarakan
                  layanan penyediaan air bersih yang layak, aman, dan terjangkau bagi masyarakat.
                </p>
                <p>
                  Dalam menjalankan fungsi tersebut, PDAM melakukan rangkaian aktivitas yang mencakup pengumpulan sumber
                  air baku, pengolahan dan penjernihan air sesuai standar, hingga pendistribusiannya kepada pelanggan
                  melalui jaringan perpipaan. Aktivitas ini dilakukan untuk memastikan air yang diterima masyarakat
                  memenuhi ketentuan kesehatan dan dapat dimanfaatkan secara optimal dalam kehidupan sehari-hari.
                </p>
                <p>
                  Seiring perkembangan wilayah dan kebutuhan masyarakat yang terus meningkat, PDAM Kabupaten Ketapang
                  memperluas jangkauan pelayanannya. Hingga tahun 2018, PDAM memiliki satu Kantor Unit yang berlokasi di
                  Kota Ketapang serta tiga Kantor Cabang yang tersebar di Kecamatan Kendawangan, Kecamatan Tumbang Titi,
                  dan Kecamatan Marau. Keberadaan unit dan cabang ini bertujuan mendekatkan pelayanan, mempercepat
                  penanganan operasional, serta meningkatkan respons terhadap kebutuhan pelanggan di wilayah yang lebih
                  luas.
                </p>
                <p>
                  Dalam operasionalnya, PDAM Kabupaten Ketapang selalu menekankan pentingnya kualitas, kuantitas, dan
                  kontinuitas layanan air bersih. Dengan demikian, masyarakat memperoleh pasokan air yang memenuhi standar
                  mutu, mencukupi kebutuhan, dan tersedia secara berkelanjutan. Melalui peran tersebut, PDAM tidak hanya
                  menjadi penyedia layanan publik di sektor air minum, tetapi juga menjadi mitra strategis Pemerintah
                  Daerah Kabupaten Ketapang dalam mendukung pembangunan dan peningkatan kesejahteraan masyarakat lewat
                  penyediaan air bersih yang andal.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  {{-- ==================== NEWS (CARD BESAR + 3 CARD / PAGE) ==================== --}}
<section class="news-area">
  <div class="container">

    @php
  // siapkan maksimal 9 item (3 page x 3 item)
  if (isset($news) && count($news)) {
    $newsCollection = \Illuminate\Support\Collection::make($news)->take(9);
  } else {
    // placeholder kalau belum ada berita dari DB
    $placeholderImage = asset('portal/assets/img/1500x700.png');
    $placeholderItems = [];
    for ($i = 1; $i <= 9; $i++) {
      $placeholderItems[] = (object) [
        'id' => 0,
        'title' => 'Contoh Berita PDAM #' . $i,
        // ✅ beranda gunakan cover_home_url
        'cover_home_url' => $placeholderImage,
        'excerpt' => 'Deskripsi singkat berita PDAM sebagai placeholder.',
        'published_at' => now(),
      ];
    }
    $newsCollection = collect($placeholderItems);
  }

  $newsChunks = $newsCollection->chunk(3); // 3 item per halaman
@endphp


    <div class="news-wrapper">
      <div class="news-wrapper-title">
        <h2>LATEST NEWS</h2>
        <p>Kabar & informasi terbaru seputar layanan PDAM.</p>
        <div class="sep"></div>
      </div>

      <div class="news-pages">
        @foreach($newsChunks as $pageIndex => $chunk)
          <div class="news-page {{ $pageIndex === 0 ? 'is-active' : '' }}" data-page="{{ $pageIndex }}">
            <div class="row">
              @foreach($chunk as $item)
                @php
  // ✅ link harus ke detail berita sesuai yang diklik
  $detailUrl = !empty($item->id) ? route('portal.news.show', $item->id) : route('portal.news');

  // ✅ HOME harus pakai crop beranda (cover_home_url)
  // ✅ kalau berita tidak upload gambar => null (biar <img> tidak tampil)
  $cover = $item->cover_home_url ?? null;
@endphp


                <div class="col-md-4">
                  <article class="news-card">
                    <a href="{{ $detailUrl }}" class="thumb">
  @if(!empty($cover))
    <img src="{{ $cover }}" alt="cover">
  @endif
</a>

                    <div class="pt-3">
                      {{-- date & excerpt tetap ada tapi disembunyiin lewat CSS --}}
                      <div class="date">
                        {{ \Carbon\Carbon::parse($item->published_at)->format('d M, Y') }}
                      </div>

                      <h4 class="mt-2">
                        <a href="{{ $detailUrl }}" class="text-dark">
                          {{ $item->title }}
                        </a>
                      </h4>

                      <p class="excerpt">
                        {{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt ?? ''), 140) }}
                      </p>

                      <a href="{{ $detailUrl }}" class="btn btn-outline-red mt-2">
                        Selengkapnya
                      </a>
                    </div>
                  </article>
                </div>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>

      @if($newsChunks->count() > 1)
        <div class="news-pagination">
          <button type="button" class="news-arrow news-prev">&lsaquo;</button>

          @foreach($newsChunks as $pageIndex => $chunk)
            <button type="button" class="news-dot {{ $pageIndex === 0 ? 'is-active' : '' }}" data-page="{{ $pageIndex }}">
              <i class="fas fa-tint"></i>
            </button>
          @endforeach

          <button type="button" class="news-arrow news-next">&rsaquo;</button>
        </div>
      @endif
    </div>

  </div>
</section>


@endsection



@push('scripts')
  <script>
    (function ($) {
      // Smooth scroll ke section
      $('a[href^="#"]').on('click', function (e) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
          e.preventDefault();
          $('html, body').animate({
            scrollTop: target.offset().top - 80
          }, 700, 'swing');
        }
      });

      // ====== NEWS SLIDER (3 card / page) ======
      var $pages = $('.news-page');
      var $dots = $('.news-dot');
      var $prev = $('.news-prev');
      var $next = $('.news-next');

      if ($pages.length) {
        var current = 0;
        var total = $pages.length;

        function updateUI() {
          // show / hide page
          $pages.removeClass('is-active')
            .eq(current).addClass('is-active');

          // update dot
          $dots.removeClass('is-active')
            .filter('[data-page="' + current + '"]').addClass('is-active');

          // disable / enable arrow
          $prev.prop('disabled', current === 0);
          $next.prop('disabled', current === total - 1);
        }

        function showPage(idx) {
          if (idx < 0) idx = 0;
          if (idx > total - 1) idx = total - 1;
          current = idx;
          updateUI();
        }

        // initial
        updateUI();

        $prev.on('click', function () {
          if (current > 0) showPage(current - 1);
        });

        $next.on('click', function () {
          if (current < total - 1) showPage(current + 1);
        });

        $dots.on('click', function () {
          var page = parseInt($(this).data('page'), 10) || 0;
          showPage(page);
        });
      }

    })(jQuery);
  </script>
@endpush