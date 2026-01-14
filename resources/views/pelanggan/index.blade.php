{{-- resources/views/pelanggan/index.blade.php --}}
@extends('layouts.adminlte')
@section('title','Daftar Pelanggan')
@section('page','Daftar Pelanggan')

@section('content')
<div class="card">

  {{-- ===================== --}}
  {{-- 🔹 HEADER CARD --}}
  {{-- ===================== --}}
  <div class="card-header d-flex align-items-center justify-content-between">

    <h3 class="card-title mb-0">
      <i class="fas fa-users mr-2"></i> Daftar Pelanggan
    </h3>

    <div class="card-tools d-flex align-items-center">

      {{-- 🔍 Form Pencarian --}}
      <form method="GET" action="{{ route('pelanggan.index') }}" class="d-inline-block mr-3">
        <div class="input-group input-group-sm" style="width: 250px;">
          <input type="text" name="cari" class="form-control"
                 placeholder="Cari nama / email / no pelanggan..."
                 value="{{ request('cari') }}">
          <div class="input-group-append">
            <button class="btn btn-default" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>

      {{-- 🖨 Cetak --}}
      <a href="{{ route('pelanggan.print') }}"
         target="_blank"
         class="btn btn-default btn-sm mr-2">
        <i class="fa fa-print mr-1"></i> Cetak
      </a>

      {{-- 📗 Export Excel --}}
      <a href="{{ route('pelanggan.export') }}"
         class="btn btn-success btn-sm mr-2">
        <i class="fas fa-file-excel mr-1"></i> Export Excel
      </a>

      {{-- ➕ Tambah Pelanggan --}}
      <a href="{{ route('pelanggan.create') }}"
         class="btn btn-primary btn-sm">
        <i class="fas fa-user-plus mr-1"></i> Tambah Pelanggan
      </a>

    </div>
  </div>

  {{-- ===================== --}}
  {{-- 🔹 TABEL --}}
  {{-- ===================== --}}
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th style="width:60px;">No</th>
          <th>Nama</th>
          <th>Email</th>
          <th style="width:160px;">No. Pelanggan</th>
          <th style="width:140px;">No. Telepon</th>
          <th>Alamat</th>
          <th style="width:130px;">Aksi</th>
        </tr>
      </thead>

      <tbody>
        @forelse($users as $u)
          <tr>
            {{-- Nomor berurutan --}}
            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>

            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->no_pelanggan ?? '-' }}</td>
            <td>{{ $u->no_telepon ?? '-' }}</td>
            <td>{{ $u->alamat ?? '-' }}</td>

            <td>
              {{-- Edit --}}
              <a href="{{ route('pelanggan.edit', $u) }}"
                 class="btn btn-xs btn-warning" title="Edit">
                <i class="fas fa-edit"></i>
              </a>

              {{-- Hapus --}}
              <form action="{{ route('pelanggan.destroy', $u) }}" method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Hapus pelanggan {{ $u->name }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-xs btn-danger" title="Hapus">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>

        @empty
          <tr>
            <td colspan="7" class="text-center text-muted">Belum ada data.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- PAGINATION --}}
  <div class="card-footer clearfix">
    {{ $users->withQueryString()->links() }}
  </div>

</div>
@endsection
