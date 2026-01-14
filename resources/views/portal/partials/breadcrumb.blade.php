{{-- resources/views/portal/partials/breadcrumb.blade.php --}}
@push('head')
<style>
  /* ===== GLOBAL BREADCRUMB STYLE (sesuai navbar Montserrat) ===== */
  .page-breadcrumbs {
    background: #f8f9fa;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
    padding: 16px 0;
  }
  .page-breadcrumbs .crumbs {
    margin: 0;
    text-align: center;
    font-family: 'Montserrat', sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    letter-spacing: .3px !important;
  }
  .page-breadcrumbs .crumbs i {
    margin-right: 5px;
  }
  .page-breadcrumbs .crumbs a {
    color: #111827;
    text-decoration: none;
    transition: color .2s ease;
  }
  .page-breadcrumbs .crumbs a:hover {
    color: #0d6efd;
  }
  .page-breadcrumbs .sep {
    padding: 0 8px;
    color: #0d6efd;
    font-weight: 900;
    font-size: 17px;
    position: relative;
    top: 1px;
  }
  .page-breadcrumbs .current {
    color: #0d6efd !important;
    font-weight: 700;
    text-decoration: underline;
    text-underline-offset: 3px;
  }
</style>
@endpush

<div class="page-breadcrumbs">
  <div class="container">
    <p class="crumbs">
      <i class="fa fa-home"></i>
      <a href="{{ route('portal.home') }}">Beranda</a>
      <span class="sep">›</span>
      <span class="current">{{ $current ?? 'Halaman' }}</span>
    </p>
  </div>
</div>
