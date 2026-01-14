{{-- resources/views/portal/pengaduan/mine.blade.php --}}
@extends('layouts.portal')

@section('title','Pengaduan Saya')

@php
  use Illuminate\Support\Str;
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

@push('head')
<style>
  /* ===============================
     BACKGROUND FULL 1 LAYAR
     =============================== */
  .pengaduan-mine-bg{
    min-height: 100vh;              /* 🔑 1 layar penuh */
    width: 100%;

    background-image: url('{{ asset('portal/assets/img/bg/mine-page-bg.png') }}');
    background-repeat: no-repeat;

    /* Full nutup vertikal & horizontal */
    background-size: cover;

    /* Posisi gambar (atur kalau perlu) */
    background-position: center 70%;

    /* Background diam saat scroll */
    background-attachment: fixed;

    /* Jarak dari navbar & bawah */
    padding-top: 90px;
    padding-bottom: 90px;

    overflow: hidden;
  }

  /* ===============================
     CARD UTAMA
     =============================== */
  .pengaduan-card{
    background: rgba(255,255,255,.92);
    border-radius: 18px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, .10);
    padding: 24px;
    border: 1px solid rgba(2,132,199,.10);
  }

  /* ===============================
     JUDUL HALAMAN
     =============================== */
  .page-title-center{
    text-align:center;
    margin-bottom:30px;
  }
  .page-title-center h2{
    margin:0;
    font-weight:800;
    letter-spacing:.02em;
    color:#1e3a8a;
    font-size:34px;
  }

  /* ===============================
     TABLE STYLE
     =============================== */
  table thead th{
    background:#f1f5f9;
    color:#0f172a;
    font-weight:700;
    text-align:center;
    vertical-align:middle;
  }
  table tbody td{
    vertical-align:middle;
  }
</style>
@endpush

@section('content')

  {{-- Breadcrumb sengaja DIHILANGKAN --}}

  <div class="pengaduan-mine-bg">
    <div class="container">
      <div class="row">
        <div class="col-md-12">

          {{-- Judul Halaman --}}
          <div class="page-title-center">
            <h2>Pengaduan Saya</h2>
          </div>

          {{-- Alert sukses --}}
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          <div class="pengaduan-card">

            {{-- Tabel pengaduan --}}
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle">
                <thead>
                  <tr>
                    <th>Nomor Tiket</th>
                    <th>Nama Pengadu</th>
                    <th>ID Pelanggan</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($items as $p)
                    @php
                      $alamat = Str::limit($p->alamat ?? '-', 60);
                      $clr = $C[$p->status] ?? '#999';
                    @endphp
                    <tr>
                      <td class="text-center">
                        @if(!empty($p->nomor_tiket))
                          <a href="{{ route('portal.ticket.show', $p->nomor_tiket) }}">
                            {{ $p->nomor_tiket }}
                          </a>
                        @else
                          -
                        @endif
                      </td>
                      <td>{{ $p->nama_pengadu ?? $p->nama_pelanggan ?? '-' }}</td>
                      <td class="text-center">{{ $p->no_pelanggan ?? '-' }}</td>
                      <td title="{{ $p->alamat }}">{{ $alamat }}</td>
                      <td class="text-center">
                        <span class="label"
                              style="background:{{ $clr }};
                                     color:#fff;
                                     padding:.35rem .7rem;
                                     border-radius:999px;
                                     font-size:12px;
                                     text-transform:capitalize;">
                          {{ $p->status ?? '-' }}
                        </span>
                      </td>
                      <td class="text-center">
                        {{ optional($p->created_at)->format('d M Y H:i') }}
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="text-center text-muted">
                        Belum ada pengaduan.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            {{-- Pagination --}}
            <div class="text-center mt-20">
              {{ $items->links() }}
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
