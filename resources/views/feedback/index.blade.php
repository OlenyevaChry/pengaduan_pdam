{{-- resources/views/feedback/index.blade.php --}}
@extends('layouts.adminlte')

@section('title', 'Feedback Pengguna')
@section('page', 'Feedback Pengguna')

@push('styles')
  <style>
    .star {
      color: #EAB308;
    }
    .star.gray {
      color: #cbd5e1;
    }
    .msg {
      white-space: pre-wrap;
    }

    /* ====== Statistik kanan ====== */
    .progress {
      height: 8px;
    }

    .stats-card {
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      background: #ffffff;
      box-shadow: 0 1px 2px rgba(0, 0, 0, .04);
      margin-bottom: 16px;
      padding: 16px 18px;
    }

    .score-big {
      font-size: 32px;
      font-weight: 800;
      line-height: 1;
      color: #1e293b;
    }

    .stats-title {
      font-size: 18px;
      font-weight: 600;
    }

    /* Bar kuning jangan terlalu panjang & kasih jarak dari teks */
    .aspect-bar-wrap {
      flex: 1 1 auto;
      max-width: 70%;
      margin-left: 25px;
    }

    /* === Kartu daftar feedback (kiri) === */
    .feedback-card {
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      background: #f9fafb;
      margin-bottom: 16px;
    }

    .feedback-header {
      padding: 12px 16px;
      cursor: pointer;
      background: #eef4ff;
    }

    .feedback-header:hover {
      background: #e0ecff;
    }

    .feedback-label {
      font-size: 12px;
      color: #6b7280;
      margin-bottom: 2px;
    }

    .feedback-rating-row i {
      font-size: 14px;
    }

    .feedback-toggle i {
      font-size: 16px;
      transition: transform .2s ease;
      color: #4b5563;
    }

    .feedback-header[aria-expanded="true"] .feedback-toggle i {
      transform: rotate(180deg);
    }

    .feedback-detail {
      padding: 0 16px 14px 16px;
      background: #ffffff;
      border-top: 1px solid #e5e7eb;
    }

    .feedback-detail-title {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 4px;
    }

    .feedback-detail-note {
      font-size: 12px;
      color: #6b7280;
      margin-bottom: 8px;
    }

    .feedback-comment-box {
      border: 1px solid #e5e7eb;
      border-radius: 6px;
      padding: 8px 10px;
      font-size: 13px;
      background: #f9fafb;
      min-height: 48px;
    }

    .aspect-row {
      display: flex;
      align-items: center;
      margin-bottom: 4px;
      font-size: 13px;
    }

    .aspect-row-label {
      min-width: 200px;
    }

    .aspect-row-stars i {
      font-size: 14px;
    }

    .aspect-row-score {
  font-size: 12px;
  color: #6b7280;
  margin-left: 6px;
}

/* PAGINATION DISAMAKAN DENGAN PENGADUAN & LOG */
.pagination { margin: 0; }
.page-link { min-width: 42px; text-align: center; }
</style>

@endpush

@php
  function simplePagination($paginator) {
      if (!$paginator || $paginator->lastPage() <= 1) return '';

      $current = $paginator->currentPage();
      $last = $paginator->lastPage();

      $pages = [];
      if ($current - 1 >= 1) $pages[] = $current - 1;
      $pages[] = $current;
      if ($current + 1 <= $last) $pages[] = $current + 1;

      $html = '<nav><ul class="pagination justify-content-center">';

      if ($paginator->onFirstPage()) {
          $html .= '<li class="page-item disabled"><span class="page-link">&lt;</span></li>';
      } else {
          $html .= '<li class="page-item"><a class="page-link" href="'.$paginator->previousPageUrl().'">&lt;</a></li>';
      }

      foreach ($pages as $p) {
          if ($p == $current) {
              $html .= '<li class="page-item active"><span class="page-link">'.$p.'</span></li>';
          } else {
              $html .= '<li class="page-item"><a class="page-link" href="'.$paginator->url($p).'">'.$p.'</a></li>';
          }
      }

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

    {{-- =====================================================
    KOLOM KIRI – DAFTAR FEEDBACK
    ===================================================== --}}
    <div class="col-lg-7">

      @if($feedback->isEmpty())
        <div class="text-muted border rounded p-4 text-center">
          Belum ada feedback.
        </div>
      @else

        {{-- helper untuk fallback skor aspek ke rating global (data lama) --}}
        @php
          if (!function_exists('aspectScore')) {
            function aspectScore($value, $fallback)
            {
              if (!is_null($value)) {
                return (int) $value;
              }
              return $fallback ? (int) $fallback : 0;
            }
          }
        @endphp

        @foreach($feedback as $f)
          @php
            // rating global (hasil rata-rata dari portal)
            $rtPetugasGlobal = $f->rating_trandis ?? 0;
            $rtWebsiteGlobal = $f->rating_website ?? 0;
            $hasWebsite      = !is_null($f->rating_website);

            // nilai per-aspek (bisa null kalau feedback lama)
            $petugasAspek = [
              'Keramahan'            => $f->petugas_keramahan,
              'Kecepatan Pelayanan'  => $f->petugas_kecepatan,
              'Kecakapan Petugas'    => $f->petugas_kecakapan,
              'Profesionalitas'      => $f->petugas_profesionalitas,
            ];

            $websiteAspek = [
              'Kemudahan Penggunaan' => $f->web_kemudahan,
              'Kecepatan Website'    => $f->web_kecepatan,
              'Stabilitas Sistem'    => $f->web_stabilitas,
              'Kejelasan Informasi'  => $f->web_kejelasan,
            ];
          @endphp

          <div class="feedback-card">
            {{-- HEADER --}}
            <div class="feedback-header d-flex justify-content-between align-items-center"
                 data-toggle="collapse"
                 data-target="#fb-detail-{{ $f->id }}"
                 aria-expanded="false">

              <div>
                <strong>#{{ $f->pengaduan->id ?? '-' }}</strong>
                — {{ $f->pengaduan->nama_pelanggan ?? 'Pelanggan' }}
                <div class="small text-muted">
                  {{ $f->created_at->format('d/m/Y H:i') }}
                </div>
              </div>

              <div class="d-flex align-items-center">
                <div class="text-right mr-3">
                  <div class="feedback-label">Petugas</div>
                  <div class="feedback-rating-row">
                    @for($i = 1; $i <= 5; $i++)
                      <i class="fas fa-star star {{ $i <= $rtPetugasGlobal ? '' : 'gray' }}"></i>
                    @endfor
                  </div>

                  <div class="feedback-label mt-1">Website</div>
                  <div class="feedback-rating-row">
                    @if($hasWebsite)
                      @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star star {{ $i <= $rtWebsiteGlobal ? '' : 'gray' }}"></i>
                      @endfor
                    @else
                      <span class="text-muted" style="font-size:12px;">- belum dinilai -</span>
                    @endif
                  </div>
                </div>

                <div class="feedback-toggle">
                  <i class="fas fa-chevron-down"></i>
                </div>
              </div>

            </div>

            {{-- DETAIL --}}
            <div id="fb-detail-{{ $f->id }}" class="collapse feedback-detail">
              <div class="pt-3">

                {{-- ==================== PETUGAS ==================== --}}
                <div class="mb-3">
                  <div class="feedback-detail-title">Penilaian Petugas (Trandis)</div>
                  <div class="feedback-detail-note">
                    1 = sangat buruk, 5 = sangat baik. Setiap aspek diisi pelanggan saat mengirim feedback.
                  </div>

                  @php
                    $adaAspekPetugas = false;
                  @endphp

                  @foreach($petugasAspek as $label => $val)
                    @php
                      $score = aspectScore($val, $rtPetugasGlobal);
                      if (!is_null($val)) {
                        $adaAspekPetugas = true;
                      }
                    @endphp
                    <div class="aspect-row">
                      <div class="aspect-row-label">{{ $label }}</div>
                      <div class="aspect-row-stars">
                        @for($i = 1; $i <= 5; $i++)
                          <i class="fas fa-star star {{ $i <= $score ? '' : 'gray' }}"></i>
                        @endfor
                      </div>
                      <div class="aspect-row-score">
                        ({{ $score }}/5)
                        @if(is_null($val) && $rtPetugasGlobal)
                          <span class="text-muted"> · dari rating keseluruhan lama</span>
                        @endif
                      </div>
                    </div>
                  @endforeach

                  @if(!$adaAspekPetugas && $rtPetugasGlobal)
                    <div class="feedback-detail-note mt-1">
                      Feedback ini berasal dari periode sebelum aspek per kategori diterapkan.
                      Nilai di atas menggunakan rating keseluruhan petugas.
                    </div>
                  @endif

                  @if($f->komentar_trandis)
                    <div class="feedback-detail-note mt-2 mb-1">Komentar untuk petugas</div>
                    <div class="feedback-comment-box">
                      {{ $f->komentar_trandis }}
                    </div>
                  @endif
                </div>

                <hr class="my-2">

                {{-- ==================== WEBSITE ==================== --}}
                <div class="mb-3">
                  <div class="feedback-detail-title">Penilaian Website / Sistem</div>
                  <div class="feedback-detail-note">
                    Jika diisi, rating ini menggambarkan pengalaman pelanggan menggunakan portal pengaduan.
                  </div>

                  @php
                    $adaAspekWeb = false;
                  @endphp

                  @if($hasWebsite)
                    @foreach($websiteAspek as $label => $val)
                      @php
                        $score = aspectScore($val, $rtWebsiteGlobal);
                        if (!is_null($val)) {
                          $adaAspekWeb = true;
                        }
                      @endphp
                      <div class="aspect-row">
                        <div class="aspect-row-label">{{ $label }}</div>
                        <div class="aspect-row-stars">
                          @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star star {{ $i <= $score ? '' : 'gray' }}"></i>
                          @endfor
                        </div>
                        <div class="aspect-row-score">
                          ({{ $score }}/5)
                          @if(is_null($val) && $rtWebsiteGlobal)
                            <span class="text-muted"> · dari rating keseluruhan lama</span>
                          @endif
                        </div>
                      </div>
                    @endforeach

                    @if(!$adaAspekWeb && $rtWebsiteGlobal)
                      <div class="feedback-detail-note mt-1">
                        Feedback ini berasal dari periode sebelum aspek website per kategori diterapkan.
                        Nilai di atas menggunakan rating keseluruhan website.
                      </div>
                    @endif
                  @else
                    <div class="text-muted small mb-2">
                      Belum ada penilaian website dari pelanggan ini.
                    </div>
                  @endif

                  @if($f->komentar_website)
                    <div class="feedback-detail-note mt-2 mb-1">Saran / komentar untuk website</div>
                    <div class="feedback-comment-box">
                      {{ $f->komentar_website }}
                    </div>
                  @endif
                </div>

                {{-- Tombol ke pengaduan --}}
                <div class="text-right">
                  <a href="{{ route('pengaduan.show', $f->pengaduan) }}" class="btn btn-sm btn-outline-primary">
                    Lihat Pengaduan
                  </a>
                </div>

              </div>
            </div>
          </div>
        @endforeach

        {{-- Pagination --}}
        @if($feedback->lastPage() > 1)
  <div class="mt-3">
    {!! simplePagination($feedback) !!}
  </div>
@endif


      @endif
    </div>


    {{-- =====================================================
    KOLOM KANAN – STATISTIK GLOBAL (DESAIN CORELDRAW)
    ===================================================== --}}
    <div class="col-lg-5">

      {{-- ========== Penilaian Website ========== --}}
      @php
        $avgWeb   = optional($websiteSummary)->avg_rating ?? 0;
        $totalWeb = optional($websiteSummary)->total ?? 0;

        $websiteAspectMap = [
          'Kemudahan Penggunaan' => optional($websiteAspects)->web_kemudahan,
          'Kecepatan Website'    => optional($websiteAspects)->web_kecepatan,
          'Stabilitas Sistem'    => optional($websiteAspects)->web_stabilitas,
          'Kejelasan Informasi'  => optional($websiteAspects)->web_kejelasan,
        ];
      @endphp

      <div class="stats-card mb-3">
        <div class="text-center mb-3">
          <div style="font-size:40px; line-height:1;">
            {{ number_format($avgWeb, 1) }}
            <i class="fas fa-star" style="font-size:40px; color:#fbbf24;"></i>
          </div>
          <div class="stats-title">Penilaian Website</div>
        </div>

        @foreach($websiteAspectMap as $label => $val)
          @php
            $score = $val ? round($val, 1) : 0;
            $pct   = $score ? ($score / 5) * 100 : 0;
          @endphp
          <div class="d-flex align-items-center mb-2">
            <div style="min-width:170px;">{{ $label }}</div>
            <div class="aspect-bar-wrap">
              <div class="progress">
                <div class="progress-bar bg-warning" style="width: {{ $pct }}%;"></div>
              </div>
            </div>
            <div class="text-right ml-2" style="min-width:50px;">
              {{ $score ? $score : '-' }} / 5
            </div>
          </div>
        @endforeach

        <div class="text-muted small mt-2">
          Total pengaduan Website: {{ $totalWeb }}
        </div>
      </div>

      {{-- ========== Feedback per Team Petugas (DINAMIS) ========== --}}
@php
  $teamCards = $teamPetugasCards ?? collect();
@endphp

@if($teamCards->isEmpty())
  <div class="stats-card">
    <div class="stats-title mb-2">Feedback per Petugas</div>
    <div class="text-muted small">Belum ada data feedback petugas.</div>
  </div>
@else
  @foreach($teamCards as $card)
    @php
      $teamName     = $card['team'];
      $avgPetugas   = optional($card['summary'])->avg_rating ?? 0;
      $totalPetugas = optional($card['summary'])->total ?? 0;

      $asp = $card['aspects'];

      $petugasAspectMap = [
        'Keramahan'           => optional($asp)->petugas_keramahan,
        'Kecepatan Pelayanan' => optional($asp)->petugas_kecepatan,
        'Kecakapan Petugas'   => optional($asp)->petugas_kecakapan,
        'Profesionalitas'     => optional($asp)->petugas_profesionalitas,
      ];
    @endphp

    <div class="stats-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="stats-title">Feedback per Petugas ({{ $teamName }})</div>
        <div class="score-big">
          {{ number_format($avgPetugas, 1) }}
          <i class="fas fa-star" style="color:#fbbf24;"></i>
        </div>
      </div>

      @foreach($petugasAspectMap as $label => $val)
        @php
          $score = $val ? round($val, 1) : 0;
          $pct   = $score ? ($score / 5) * 100 : 0;
        @endphp
        <div class="d-flex align-items-center mb-2">
          <div style="min-width:170px;">{{ $label }}</div>
          <div class="aspect-bar-wrap">
            <div class="progress">
              <div class="progress-bar bg-warning" style="width: {{ $pct }}%;"></div>
            </div>
          </div>
          <div class="text-right ml-2" style="min-width:50px;">
            {{ $score ? $score : '-' }} / 5
          </div>
        </div>
      @endforeach

      <div class="text-muted small mt-2">
        Total pengaduan Petugas: {{ $totalPetugas }}
      </div>
    </div>
  @endforeach
@endif

    </div>

  </div>
@endsection
