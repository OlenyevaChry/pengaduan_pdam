@extends('layouts.adminlte')
@section('title','Berita')
@section('page','Berita')

@section('content')
<div class="card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <h3 class="card-title mb-0">
      <i class="fas fa-newspaper mr-2"></i> Daftar Berita
    </h3>

    <div class="card-tools d-flex align-items-center">

      <form method="GET" action="{{ route('admin.news.index') }}" class="d-inline-block mr-3">
        <div class="input-group input-group-sm" style="width: 280px;">
          <input type="text" name="q" class="form-control" placeholder="Cari judul..." value="{{ request('q') }}">
          <div class="input-group-append">
            <button class="btn btn-default" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </div>
      </form>

      <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm">
        <i class="fa fa-plus mr-1"></i> Tambah Berita
      </a>
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th style="width: 80px;">Cover</th>
            <th>Judul</th>
            <th style="width: 140px;">Kategori</th>
            <th style="width: 140px;">Publish</th>
            <th style="width: 110px;">Status</th>
            <th style="width: 150px;" class="text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($news as $n)
            <tr>
              <td>
                @if($n->cover_home_url)
                  <img src="{{ $n->cover_home_url }}" alt="cover" class="img-thumbnail" style="width:70px;height:45px;object-fit:cover;">
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td>
                <div class="font-weight-bold">{{ $n->title }}</div>
                <small class="text-muted">ID: {{ $n->id }}</small>
              </td>
              <td>{{ $n->category }}</td>
              <td>{{ optional($n->published_at)->format('Y-m-d H:i') }}</td>
              <td>
                @if($n->is_published)
                  <span class="badge badge-success">Published</span>
                @else
                  <span class="badge badge-secondary">Draft</span>
                @endif
              </td>
              <td class="text-right">
                <a href="{{ route('admin.news.edit', $n) }}" class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('admin.news.destroy', $n) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger btn-sm">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted p-4">Belum ada berita.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card-footer">
    {{ $news->links() }}
  </div>
</div>
@endsection
