{{-- resources/views/pengaduan/index.blade.php --}}
@extends('layouts.adminlte')
@section('title', 'Daftar Pengaduan')
@section('page', 'Daftar Pengaduan')

@push('head')
  <style>
    /* (Dipakai di halaman detail juga—biarkan jika dipakai komponen lain) */
    .badge-status {
      display: inline-block;
      padding: .25rem .5rem;
      font-size: .80rem;
      font-weight: 700;
      border-radius: .5rem;
      color: #fff;
      white-space: nowrap;
    }

    .badge-baru {
      background: #007bff;
    }

    /* Biru */
    .badge-diproses {
      background: #FFC107;
      color: #111;
    }

    /* Kuning (teks gelap biar kontras) */
    .badge-ditolak {
      background: #DC3545;
    }

    .badge-dikerjakan {
      background: #FD7E14;
    }

    .badge-ditunda {
      background: #6C757D;
    }

    .badge-selesai {
      background: #28A745;
    }
  </style>
@endpush

@push('styles')
  <style>
    /* Badge untuk tabel index */
    .status-badge {
      display: inline-block;
      padding: .25rem .55rem;
      /* sedikit lebih lebar biar lega */
      font-size: .90rem;
      /* cukup besar tapi tetap muat */
      line-height: 1.1;
      border-radius: .5rem;
      color: #fff;
      white-space: nowrap;
      /* cegah teks turun baris */
      text-transform: capitalize;
      font-weight: 700;
    }

    .table td,
    .table th {
      vertical-align: middle;
    }

    .search-row .form-control {
      height: 36px;
    }
  </style>
@endpush

@section('content')
  @php
    use Illuminate\Support\Str;

    // Warna badge status (lengkap, fallback ke abu-abu jika tak terdaftar)
    $STATUS_COLORS = [
      'baru' => '#18d4f5ff',
      'diterima' => '#ffae00ff',
      'diproses' => '#e100ffff',
      'dikerjakan' => '#0059ffff',
      'ditunda' => '#6b7280',
      'selesai' => '#32CD32',
      'ditolak' => '#ef4444',
    ];

    // Nomor urut DESC (terbaru = nomor terbesar)
    $total = $items->total();
    $start = $total - ($items->currentPage() - 1) * $items->perPage();

    // Flag untuk menyembunyikan tombol Edit bagi Admin/Trandis
    $hideEditForThisUser = auth()->check() && auth()->user()->hasAnyRole(['Admin', 'Trandis']);
  @endphp

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Daftar Pengaduan</h3>

      {{-- Filter / Search --}}
      <form method="GET" class="form-inline search-row">
        <input type="text" name="s" class="form-control mr-2" value="{{ request('s') }}"
          placeholder="Cari (alamat / deskripsi / pelanggan / tiket)">
        <select name="status" class="form-control mr-2">
          <option value="">-- Semua Status --</option>
          @foreach(['baru', 'diajukan', 'ditugaskan', 'diverifikasi', 'diproses', 'dikerjakan', 'ditunda', 'selesai', 'ditolak'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
          @endforeach
        </select>
        <input type="text" name="kategori" class="form-control mr-2" value="{{ request('kategori') }}"
          placeholder="Kategori (mis: pipa_bocor)">
        <button class="btn btn-primary">Terapkan</button>
      </form>
    </div>

    <div class="card-body table-responsive p-0">
      <table class="table table-bordered table-hover mb-0">
        <thead>
          <tr>
            <th style="width:60px">No</th>
            <th style="width:155px">Tanggal</th>
            <th style="width:150px">Nomor Tiket</th>
            <th>Pelanggan</th>
            <th>Alamat</th>
            <th style="width:140px">Kategori</th>
            <th style="width:130px">Status</th>
            <th style="width:160px">Petugas</th>
            <th style="width:140px" class="text-center">Foto Masalah</th>
            <th style="width:210px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $i => $p)
            @php
              $clr = $STATUS_COLORS[$p->status] ?? '#6b7280';

              // Teks kategori: dukung kolom 'kategori' atau 'kategori_kode'
              $kategoriTeks = $p->kategori ?? $p->kategori_kode ?? '-';
              $kategoriTeks = $kategoriTeks !== '-' ? str_replace('_', ' ', ucfirst($kategoriTeks)) : '-';

              // Hitung & ambil preview foto pelanggan (maks 3)
              $cntBukti = (int) ($p->foto_pelanggan_count ?? $p->photos?->where('tipe', 'pelanggan')->count() ?? 0);
              $fotoPreview = $cntBukti > 0 ? $p->photos->where('tipe', 'pelanggan')->take(3)->values() : collect();
            @endphp

            <tr>
              <td>{{ max($start - $i, 1) }}</td>
              <td>{{ optional($p->waktu_pengaduan ?? $p->created_at)->format('d/m/Y H:i') }}</td>
              <td><code>{{ $p->nomor_tiket ?? '—' }}</code></td>
              <td>{{ $p->nama_pelanggan ?? '-' }}</td>
              <td title="{{ $p->alamat }}">{{ Str::limit($p->alamat, 60) }}</td>
              <td>{{ $kategoriTeks }}</td>
              <td><span class="status-badge" style="background:{{ $clr }}">{{ $p->status }}</span></td>
              <td>{{ $p->petugas->name ?? '-' }}</td>

              {{-- Kolom foto masalah --}}
              <td class="text-center">
                @if($cntBukti > 0)
                  <div class="d-flex align-items-center justify-content-center" style="gap:.5rem">
                    <span class="badge bg-primary">{{ $cntBukti }}</span>
                    <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal"
                      data-target="#bukti-{{ $p->id }}">
                      Lihat
                    </button>
                  </div>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>

              {{-- Kolom Aksi --}}
              <td>
                <div class="btn-group" role="group">
                  <a href="{{ route('pengaduan.show', $p) }}" class="btn btn-info btn-sm">Detail</a>

                  {{-- 🔒 Sembunyikan Edit untuk Admin & Trandis --}}
                  @unless($hideEditForThisUser)
                    @can('update', $p)
                      <a href="{{ route('pengaduan.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>
                    @endcan
                  @endunless

                  @can('delete', $p)
                    <form action="{{ route('pengaduan.destroy', $p) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus?')">
                      @csrf @method('DELETE')
                      <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                  @endcan
                </div>
              </td>
            </tr>

            {{-- Modal galeri bukti (maks 3 foto) --}}
            @if($cntBukti > 0 && $fotoPreview->isNotEmpty())
              <div class="modal fade" id="bukti-{{ $p->id }}" tabindex="-1" role="dialog"
                aria-labelledby="buktiLabel-{{ $p->id }}" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                  <div class="modal-content">
                    <div class="modal-header py-2">
                      <h6 class="modal-title" id="buktiLabel-{{ $p->id }}">Bukti Pengaduan #{{ $p->id }}</h6>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="d-flex flex-wrap">
                        @foreach($fotoPreview as $ph)
                          <a href="{{ asset('storage/' . $ph->path) }}" target="_blank" class="mr-1 mb-1">
                            <img src="{{ asset('storage/' . $ph->path) }}" alt="bukti" width="120" height="120"
                              class="img-thumbnail" style="object-fit:cover;">
                          </a>
                        @endforeach
                      </div>
                    </div>
                    <div class="modal-footer py-2">
                      <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                  </div>
                </div>
              </div>
            @endif
          @empty
            <tr>
              <td colspan="10" class="text-center text-muted">Belum ada data.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="card-footer d-flex justify-content-center">
      {{ $items->withQueryString()->links('pagination::bootstrap-4') }}
    </div>

  </div>
@endsection