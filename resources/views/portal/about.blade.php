{{-- resources/views/portal/about.blade.php --}}
@extends('layouts.portal')

@section('title', 'Tentang Portal PDAM')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
  body {
    font-family: 'Montserrat', sans-serif;
  }

  /* ===== RIBBON ===== */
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
    background-image: url('{{ asset('portal/assets/img/bg/about-ribbon-bg.png') }}');
    background-size: 140%;
    background-position: center -40px;
    background-repeat: no-repeat;
    box-shadow: 0 16px 28px rgba(15,23,42,0.35);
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

  /* ===== WRAPPER SUPER LEBAR ===== */
  .about-wrapper {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 0 20px;
  }

  /* ===== CARD PUTIH ===== */
  .about-main {
    padding: 40px 0 80px;
  }

  .about-card {
    width: 100%;
    background: #ffffff;

    /* ✅ TAMBAHAN BACKGROUND (INI SAJA YG DITAMBAH) */
    background-image: url('{{ asset('portal/assets/img/bg/about-card-bg.png') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    border-radius: 26px;
    box-shadow: 0 22px 50px rgba(15,23,42,0.18);
    padding: 40px 80px;
  }

  .about-card-top {
    text-align: center;
    margin-bottom: 40px;
    height: 330px;
  }

  .about-card-top img {
    max-width: 500px;
    border-radius: 16px;
    box-shadow: 0 14px 30px rgba(15,23,42,0.25);
  }

  /* ===== TITLE (CENTER + UNDERLINE) ===== */
  .about-section-title {
    font-size: 26px;
    font-weight: 700;
    text-align: center;
    margin-bottom: 24px;
    position: relative;
  }

  .about-section-title::after {
    content: "";
    width: 80px;
    height: 4px;
    border-radius: 4px;
    background: linear-gradient(90deg, #d6d6d6ff);
    position: absolute;
    left: 50%;
    bottom: -6px;
    transform: translateX(-50%);
  }

  .about-section {
    margin-bottom: 32px;
  }

  /* ========== TEKS ISI RATA KIRI ========== */
  .about-section p {
    text-align: left !important;
    color: #4b5563;
    line-height: 1.9;
    font-size: 18px;
    font-weight: 525;
    margin-bottom: 14px;
  }

  .about-section ol {
    padding-left: 1.4rem;
    margin: 0;
  }

  .about-section li {
    color: #4b5563;
    line-height: 1.9;
    font-size: 18px;
    font-weight: 525;
    margin-bottom: 10px;
  }

  .about-card hr {
    border: 0;
    border-top: 1px solid #e5e7eb;
    margin: 26px 0;
  }
</style>
@endpush


@section('content')

{{-- ===== RIBBON ===== --}}
<div class="about-header">
  <div class="container">
    <div class="about-ribbon">
      <div class="about-ribbon-inner">
        <span>Tentang</span>
      </div>
    </div>
  </div>
</div>

{{-- ===== KARTU PUTIH LEBAR ===== --}}
<section class="about-main">
  <div class="about-wrapper">
    <div class="about-card">

      <div class="about-card-top">
        <img src="{{ asset('portal/assets/img/about/pdam-office-tentang.jpg') }}" alt="Kantor PDAM">
      </div>

      {{-- SEJARAH --}}
      <div class="about-section">
        <h3 class="about-section-title">Sejarah</h3>
        <p>
          PERUMDAM Tirta Pawan Ketapang merupakan perusahaan daerah yang bergerak dalam penyediaan layanan air bersih
          bagi masyarakat Kabupaten Ketapang. Perusahaan ini berdiri berdasarkan Peraturan Daerah Nomor 3 Tahun 1985,
          yang menjadi dasar hukum pembentukan dan penyelenggaraan kegiatan operasional PDAM. Sejak awal berdirinya,
          PDAM Kabupaten Ketapang diberikan mandat untuk menyediakan air bersih yang layak, terjangkau, serta memenuhi
          standar kesehatan guna menunjang kehidupan masyarakat.
        </p>
        <p>
          Dalam perjalanan dari tahun ke tahun, PDAM terus mengalami perkembangan baik dari sisi organisasi, layanan
          teknis, maupun cakupan pelayanan. Hingga tahun 2018, perusahaan telah memiliki 1 Kantor Unit yang berlokasi
          di Kota Ketapang sebagai pusat administrasi, serta 3 Kantor Cabang yang terletak di Kecamatan Kendawangan,
          Kecamatan Tumbang Titi, dan Kecamatan Marau. Keberadaan kantor-kantor cabang ini dibuat untuk memperluas
          jangkauan pelayanan, mempercepat proses penanganan teknis, dan mempermudah masyarakat dalam mengakses layanan
          air bersih.
        </p>
        <p>
          Aktivitas PDAM meliputi pengumpulan air baku dari berbagai sumber, proses pengolahan dengan teknologi
          penjernihan, pengujian kualitas air, hingga pendistribusian melalui jaringan perpipaan ke pelanggan. Seluruh
          proses tersebut dilakukan untuk memastikan bahwa air yang diterima pelanggan memenuhi unsur kualitas,
          kuantitas, dan kontinuitas sesuai standar pelayanan minimal.
        </p>
        <p>
          Sebagai BUMD yang memiliki peran strategis, PDAM Kabupaten Ketapang juga menjadi bagian penting dalam mendukung
          pembangunan daerah. Melalui penyediaan air bersih yang andal, PDAM berkontribusi dalam peningkatan kualitas
          hidup masyarakat, mendorong aktivitas ekonomi, serta menciptakan lingkungan yang lebih sehat dan
          berkelanjutan. Hingga saat ini, PDAM terus melakukan berbagai pembenahan, peningkatan kapasitas, dan
          modernisasi layanan demi memberikan pelayanan terbaik kepada seluruh pelanggan di Kabupaten Ketapang.
        </p>
      </div>

      <hr>

      {{-- VISI --}}
      <div class="about-section">
        <h3 class="about-section-title">Visi</h3>
        <p>
          “Mewujudkan PDAM Ketapang menjadi perusahaan yang baik, sehat, dan berorientasi pada kepuasan pelanggan
          untuk menuju masyarakat yang sehat dan sejahtera.”
        </p>
        <p>
          Visi ini menggambarkan komitmen perusahaan untuk tidak hanya menjadi penyedia air minum, tetapi juga menjadi
          organisasi modern yang mampu memberikan dampak positif bagi masyarakat secara luas. PDAM menetapkan standar
          tinggi dalam tata kelola perusahaan, peningkatan kualitas layanan, serta penguatan sistem operasional demi
          tercapainya pelayanan prima.
        </p>
      </div>

      <hr>

      {{-- MISI --}}
      <div class="about-section">
        <h3 class="about-section-title">Misi</h3>
        <p>
          Untuk mewujudkan visi tersebut, PDAM Kabupaten Ketapang menjalankan sejumlah misi strategis yang berfokus
          pada pengembangan pelayanan, efisiensi operasional, dan peningkatan kemampuan perusahaan:
        </p>
        <ol>
          <li>
            <strong>Meningkatkan kualitas pelayanan kepada pelanggan (3K).</strong>
            Menjamin air bersih yang disalurkan memiliki kualitas sesuai standar kesehatan, kuantitas yang mencukupi,
            serta kontinuitas aliran yang stabil dan dapat diandalkan.
          </li>
          <li>
            <strong>Meningkatkan cakupan pelayanan.</strong>
            Memperluas akses layanan air bersih kepada masyarakat dengan target cakupan 80% untuk wilayah Kota Ketapang
            dan 60% untuk wilayah IKK.
          </li>
          <li>
            <strong>Menurunkan tingkat kebocoran air (NRW) hingga 25%.</strong>
            Melakukan perbaikan jaringan, deteksi dini kebocoran, serta penggantian pipa dan komponen yang rusak agar
            distribusi air lebih efisien dan berkelanjutan.
          </li>
          <li>
            <strong>Menjamin perusahaan berada dalam kondisi Full Cost Recovery (FCR).</strong>
            Mencapai kondisi keuangan yang sehat sehingga PDAM dapat membiayai operasional, pemeliharaan, serta
            pengembangan tanpa ketergantungan penuh pada subsidi.
          </li>
          <li>
            <strong>Meningkatkan profesionalisme dan kesejahteraan karyawan.</strong>
            Membangun SDM yang kompeten, profesional, serta memberikan pelatihan berkala agar mutu pelayanan terus
            meningkat.
          </li>
          <li>
            <strong>Mewujudkan PDAM yang sehat dan baik.</strong>
            Melaksanakan tata kelola perusahaan yang transparan, akuntabel, dan berorientasi pada pelayanan publik,
            sehingga kepercayaan masyarakat terhadap PDAM semakin meningkat.
          </li>
        </ol>
      </div>

    </div>
  </div>
</section>

@endsection
