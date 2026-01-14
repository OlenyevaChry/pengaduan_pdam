{{-- resources/views/portal/news.blade.php --}}
@extends('layouts.portal')

@section('title', 'Berita')

@push('head')
<style>
  /* (CSS kamu BIARKAN seperti punya kamu — aku tidak ubah styling) */
  .news-background {
    background-image: url('{{ asset('portal/assets/img/bg/about-page-bg.png') }}');
    background-size:cover; background-position:center; background-repeat:no-repeat;
    background-attachment: fixed;
    padding-bottom: 80px;
    min-height: 100vh;
  }

  .about-header { margin-top:45px; margin-bottom:40px; }
  .about-header .container { padding-left: 0 !important; }
  .about-ribbon { display:flex; justify-content:flex-start; margin-left:-200px; }
  .about-ribbon-inner {
    padding: 26px 80px;
    background-image: url('{{ asset('portal/assets/img/bg/news-ribbon-bg.png') }}');
    background-size: 140%; background-position: center -40px;
    background-repeat:no-repeat;
    box-shadow:0 16px 28px rgba(15,23,42,0.35);
    transform: skewX(-14deg); border-radius:4px;
  }
  .about-ribbon-inner span {
    transform: skewX(14deg);
    font-size:50px; font-weight:700; color:#fff; white-space:nowrap;
  }

  .news-filter-bar { padding: 0 0 18px; }
  .news-filter-tabs {
    margin:0; padding:0;
    display:flex; gap:16px; justify-content:center; flex-wrap:wrap;
    list-style:none;
  }
  .news-filter-tabs button{
    border:none;
    padding:16px 38px;
    border-radius:999px;
    background:#ffffff;
    border:2px solid rgba(15, 15, 15, 0.12);
    font-weight:700;
    font-size:18px;
    font-style:italic;
    letter-spacing:.03em;
    color:#8a8a96;
    cursor:pointer;
    outline:none;
    transition: background .18s ease, color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .1s ease;
    position:relative;
  }
  .news-filter-tabs button:hover { box-shadow:0 6px 14px rgba(15,23,42,0.18); transform:translateY(-1px); }
  .news-filter-tabs li.active button{
    background: linear-gradient(135deg, #ff69b4, #ff4fae);
    border-color:#ff4fae;
    color:#ffffff;
    box-shadow:0 4px 10px rgba(255,105,180,0.35);
  }

  .news-tab-pane { display:none; }
  .news-tab-pane.is-active { display:block; }

  .news-card {
    max-width: 1050px;
    margin: 0 auto 28px;
    background: #ffffff;
    border-radius: 20px;
    padding: 32px 32px 14px;
    box-shadow: 0 12px 28px rgba(148,163,184,0.45);
  }
  .news-card-inner > a { display:block; text-decoration:none; color:inherit; }

  .news-card-thumb{
  width: 100%;
  aspect-ratio: 1200 / 450; /* ✅ sama dengan crop list */
  border-radius: 16px;
  overflow: hidden;
}
  .news-card-thumb img { width:100%; height:100%; object-fit:cover; display:block; }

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
    margin-top: 16px;
  }
  .news-updated-text::before {
    content:"";
    position:absolute; left:0; top:0;
    width:0; height:0;
    border-top:18px solid transparent;
    border-bottom:18px solid transparent;
    border-left:14px solid #ffffff;
  }
  .news-updated-text::after{
    content:"";
    position:absolute; right:0; top:0;
    width:0; height:0;
    border-top:18px solid transparent;
    border-bottom:18px solid transparent;
    border-right:14px solid #ffffff;
  }

  .news-meta-row { display:flex; align-items:center; flex-wrap:wrap; gap:10px; margin-top: 10px; }
  .news-badge-category {
    background:#9bdb24ff;
    color:#ffffffff;
    padding:6px 22px;
    border-radius:999px;
    font-weight:700;
    font-size:2.0rem;
  }
  .news-meta-date { font-weight:800; font-size:2.0rem; color:#9bdb24ff; }
  .news-title { margin: 8px 0 6px; font-size:2rem; font-weight:700; color:#111827; }
  .news-card-footer { margin-top: auto; display:flex; justify-content:flex-end; }
  .news-detail-link { font-weight:700; font-size:2.0rem; color:#84cc16; }
</style>
@endpush

@section('content')

@php
  $all = collect($news ?? []);

  // Pastikan kategori sesuai data yang kamu simpan di admin
  $pengumuman  = $all->filter(fn($n) => strtolower($n->category ?? '') === 'pengumuman');
  $pemeliharaan = $all->filter(fn($n) => strtolower($n->category ?? '') === 'pemeliharaan' || strtolower($n->category ?? '') === 'pemeliharan');
  $kegiatan    = $all->filter(fn($n) => strtolower($n->category ?? '') === 'kegiatan');
  $panduan     = $all->filter(fn($n) => strtolower($n->category ?? '') === 'panduan');

    $formatDate = function($dt){
    return optional($dt)->format('Y/m/d H:i') . ' (WIB)';
  };

  // ✅ "Diperbarui" hanya muncul kalau berita benar-benar pernah diedit
  $isEdited = function($n){
    if (empty($n->created_at) || empty($n->updated_at)) return false;

    // created_at & updated_at biasanya Carbon, tapi kita amankan dengan parse
    $c = \Illuminate\Support\Carbon::parse($n->created_at);
    $u = \Illuminate\Support\Carbon::parse($n->updated_at);

    // toleransi 5 detik (biar insert awal tidak dianggap edit)
    return $u->gt($c->copy()->addSeconds(5));
  };
@endphp


<div class="news-background">

  {{-- RIBBON TITLE --}}
  <div class="about-header">
    <div class="container">
      <div class="about-ribbon">
        <div class="about-ribbon-inner">
          <span>Berita</span>
        </div>
      </div>
    </div>
  </div>

  {{-- NAVBAR TAB --}}
  <div class="news-filter-bar">
    <div class="container">
      <ul class="news-filter-tabs">
        <li class="active"><button type="button" data-tab-target="all">Semua</button></li>
        <li><button type="button" data-tab-target="announcements">Pengumuman</button></li>
        <li><button type="button" data-tab-target="updates">Pemeliharan</button></li>
        <li><button type="button" data-tab-target="issues">Kegiatan</button></li>
        <li><button type="button" data-tab-target="events">Panduan</button></li>
      </ul>
    </div>
  </div>

  {{-- CONTENT --}}
  <div class="news-page-wrapper">
    <div class="container" style="padding: 40px 0 80px;">

      {{-- TAB: ALL --}}
      <div class="news-tab-pane is-active" data-tab="all">
        @forelse($all as $n)
          <div class="news-card">
            <div class="news-card-inner">
              <a href="{{ route('portal.news.show', $n->id) }}">

                {{-- ✅ LIST harus pakai crop list (1200x450) --}}
                @if(!empty($n->cover_list_path))
                  <div class="news-card-thumb">
                    <img src="{{ $n->cover_list_url }}" alt="{{ $n->title }}">
                  </div>
                @endif

                @if($isEdited($n))
  <div class="news-updated-text">
    Diperbarui: {{ $formatDate($n->updated_at) }}
  </div>
@endif


                <div class="news-meta-row">
                  <span class="news-badge-category">{{ $n->category }}</span>
                  <span class="news-meta-date">{{ $formatDate($n->published_at ?? $n->created_at) }}</span>
                </div>

                <p class="news-title">{{ $n->title }}</p>

                <div class="news-card-footer">
                  <span class="news-detail-link">
                    Details <span>&raquo;&raquo;</span>
                  </span>
                </div>
              </a>
            </div>
          </div>
        @empty
          <h2 style="text-align:center; opacity:0.4; font-weight:600; margin-bottom:30px;">
            (Belum ada berita)
          </h2>
        @endforelse
      </div>

      {{-- TAB: Pengumuman --}}
      <div class="news-tab-pane" data-tab="announcements">
        @forelse($pengumuman as $n)
          <div class="news-card">
            <div class="news-card-inner">
              <a href="{{ route('portal.news.show', $n->id) }}">
                @if(!empty($n->cover_list_path))
                  <div class="news-card-thumb">
                    <img src="{{ $n->cover_list_url }}" alt="{{ $n->title }}">
                  </div>
                @endif
                @if($isEdited($n))
  <div class="news-updated-text">Diperbarui: {{ $formatDate($n->updated_at) }}</div>
@endif

                <div class="news-meta-row">
                  <span class="news-badge-category">{{ $n->category }}</span>
                  <span class="news-meta-date">{{ $formatDate($n->published_at ?? $n->created_at) }}</span>
                </div>
                <p class="news-title">{{ $n->title }}</p>
                <div class="news-card-footer">
                  <span class="news-detail-link">Details <span>&raquo;&raquo;</span></span>
                </div>
              </a>
            </div>
          </div>
        @empty
          <h2 style="text-align:center; opacity:0.4; font-weight:600; margin-bottom:30px;">
            (Pengumuman — belum ada)
          </h2>
        @endforelse
      </div>

      {{-- TAB: Pemeliharaan --}}
      <div class="news-tab-pane" data-tab="updates">
        @forelse($pemeliharaan as $n)
          <div class="news-card">
            <div class="news-card-inner">
              <a href="{{ route('portal.news.show', $n->id) }}">
                @if(!empty($n->cover_list_path))
                  <div class="news-card-thumb">
                    <img src="{{ $n->cover_list_url }}" alt="{{ $n->title }}">
                  </div>
                @endif
                @if($isEdited($n))
  <div class="news-updated-text">Diperbarui: {{ $formatDate($n->updated_at) }}</div>
@endif

                <div class="news-meta-row">
                  <span class="news-badge-category">{{ $n->category }}</span>
                  <span class="news-meta-date">{{ $formatDate($n->published_at ?? $n->created_at) }}</span>
                </div>
                <p class="news-title">{{ $n->title }}</p>
                <div class="news-card-footer">
                  <span class="news-detail-link">Details <span>&raquo;&raquo;</span></span>
                </div>
              </a>
            </div>
          </div>
        @empty
          <h2 style="text-align:center; opacity:0.4; font-weight:600; margin-bottom:30px;">
            (Pemeliharan — belum ada)
          </h2>
        @endforelse
      </div>

      {{-- TAB: Kegiatan --}}
      <div class="news-tab-pane" data-tab="issues">
        @forelse($kegiatan as $n)
          <div class="news-card">
            <div class="news-card-inner">
              <a href="{{ route('portal.news.show', $n->id) }}">
                @if(!empty($n->cover_list_path))
                  <div class="news-card-thumb">
                    <img src="{{ $n->cover_list_url }}" alt="{{ $n->title }}">
                  </div>
                @endif
                @if($isEdited($n))
  <div class="news-updated-text">Diperbarui: {{ $formatDate($n->updated_at) }}</div>
@endif

                <div class="news-meta-row">
                  <span class="news-badge-category">{{ $n->category }}</span>
                  <span class="news-meta-date">{{ $formatDate($n->published_at ?? $n->created_at) }}</span>
                </div>
                <p class="news-title">{{ $n->title }}</p>
                <div class="news-card-footer">
                  <span class="news-detail-link">Details <span>&raquo;&raquo;</span></span>
                </div>
              </a>
            </div>
          </div>
        @empty
          <h2 style="text-align:center; opacity:0.4; font-weight:600; margin-bottom:30px;">
            (Kegiatan — belum ada)
          </h2>
        @endforelse
      </div>

      {{-- TAB: Panduan --}}
      <div class="news-tab-pane" data-tab="events">
        @forelse($panduan as $n)
          <div class="news-card">
            <div class="news-card-inner">
              <a href="{{ route('portal.news.show', $n->id) }}">
                @if(!empty($n->cover_list_path))
                  <div class="news-card-thumb">
                    <img src="{{ $n->cover_list_url }}" alt="{{ $n->title }}">
                  </div>
                @endif
                @if($isEdited($n))
  <div class="news-updated-text">Diperbarui: {{ $formatDate($n->updated_at) }}</div>
@endif

                <div class="news-meta-row">
                  <span class="news-badge-category">{{ $n->category }}</span>
                  <span class="news-meta-date">{{ $formatDate($n->published_at ?? $n->created_at) }}</span>
                </div>
                <p class="news-title">{{ $n->title }}</p>
                <div class="news-card-footer">
                  <span class="news-detail-link">Details <span>&raquo;&raquo;</span></span>
                </div>
              </a>
            </div>
          </div>
        @empty
          <h2 style="text-align:center; opacity:0.4; font-weight:600; margin-bottom:30px;">
            (Panduan — belum ada)
          </h2>
        @endforelse
      </div>

    </div>
  </div>

</div>

{{-- JS tab switching --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
  const tabLis   = document.querySelectorAll('.news-filter-tabs li');
  const buttons  = document.querySelectorAll('.news-filter-tabs button');
  const panes    = document.querySelectorAll('.news-tab-pane');

  buttons.forEach(button => {
    button.addEventListener('click', function () {
      const target = this.getAttribute('data-tab-target');

      tabLis.forEach(li => li.classList.remove('active'));
      this.parentElement.classList.add('active');

      panes.forEach(pane => {
        pane.classList.toggle('is-active', pane.dataset.tab === target);
      });

      // khusus 'all'
      if(target === 'all'){
        panes.forEach(pane => pane.classList.toggle('is-active', pane.dataset.tab === 'all'));
      }
    });
  });
});
</script>

@endsection
