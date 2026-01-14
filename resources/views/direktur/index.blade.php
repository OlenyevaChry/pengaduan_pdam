@extends('layouts.adminlte')
@section('page', 'Daftar Direktur')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <i class="fas fa-user-tie mr-1"></i>
      <strong>Kelola Direktur</strong>
    </div>

    <div class="d-flex align-items-center" style="gap:.5rem;">
      <form method="GET" action="{{ route('direktur.index') }}" class="d-flex" style="gap:.35rem;">
        <input type="text" name="cari" value="{{ request('cari') }}"
               class="form-control form-control-sm"
               placeholder="Cari nama / email / telepon...">
        <button class="btn btn-sm btn-outline-secondary" type="submit" title="Cari">
          <i class="fas fa-search"></i>
        </button>
      </form>

      <a href="{{ route('direktur.create') }}" class="btn btn-sm btn-primary">
        <i class="fas fa-user-plus mr-1"></i> Tambah Direktur
      </a>
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped mb-0">
        <thead>
          <tr>
            <th style="width:70px;">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th style="width:170px;">No. Telepon</th>
            <th>Alamat</th>
            <th style="width:120px;" class="text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $i => $u)
            <tr>
              <td>{{ $users->firstItem() + $i }}</td>
              <td>{{ $u->name }}</td>
              <td>{{ $u->email }}</td>
              <td>{{ $u->no_telepon ?? '-' }}</td>
              <td>{{ $u->alamat ?? '-' }}</td>
              <td class="text-right">
                <a href="{{ route('direktur.edit', $u->id) }}"
                   class="btn btn-warning btn-sm" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>

                <form action="{{ route('direktur.destroy', $u->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus akun direktur ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger btn-sm" title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">
                Belum ada akun direktur.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($users->hasPages())
    <div class="card-footer">
      {{ $users->links() }}
    </div>
  @endif
</div>
@endsection
