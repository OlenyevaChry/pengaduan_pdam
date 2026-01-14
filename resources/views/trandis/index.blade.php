{{-- resources/views/trandis/index.blade.php --}}
@extends('layouts.adminlte')
@section('title','Daftar Trandis')
@section('page','Daftar Trandis')

@section('content')
<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <h3 class="card-title mb-0">
      <i class="fas fa-user-cog mr-2"></i> Daftar Trandis/Petugas
    </h3>

    <div class="card-tools d-flex align-items-center">
      <form method="GET" action="{{ route('trandis.index') }}" class="d-inline-block mr-3">
        <div class="input-group input-group-sm" style="width: 250px;">
          <input type="text" name="cari" class="form-control"
                 placeholder="Cari nama / email / telepon..."
                 value="{{ request('cari') }}">
          <div class="input-group-append">
            <button class="btn btn-default" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>

      <a href="{{ route('trandis.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-user-plus mr-1"></i> Tambah Trandis
      </a>
    </div>
  </div>

  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th style="width:60px;">No</th>
          <th>Nama</th>
          <th>Email</th>
          <th style="width:140px;">No. Telepon</th>
          <th>Alamat</th>
          <th style="width:130px;">Aksi</th>
        </tr>
      </thead>

      <tbody>
        @forelse($users as $u)
          <tr>
            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->no_telepon ?? '-' }}</td>
            <td>{{ $u->alamat ?? '-' }}</td>

            <td>
              <a href="{{ route('trandis.edit', $u) }}" class="btn btn-xs btn-warning" title="Edit">
                <i class="fas fa-edit"></i>
              </a>

              <form action="{{ route('trandis.destroy', $u) }}" method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Hapus trandis {{ $u->name }}?');">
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
            <td colspan="6" class="text-center text-muted">Belum ada data.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card-footer clearfix">
    {{ $users->withQueryString()->links() }}
  </div>
</div>
@endsection
