@extends('layouts.adminlte')
@section('page','Profil')

@section('content')
<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body text-center">
        <img
          src="{{ $user->photo_path ? asset('storage/'.$user->photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&size=128' }}"
          class="img-circle elevation-2 mb-2" alt="Avatar" width="128" height="128">
        <h5 class="mb-0">{{ $user->name }}</h5>
        <div class="small text-muted">{{ $user->email }}</div>

        {{-- ✅ Tombol aksi di bawah avatar --}}
        <div class="mt-3 d-flex flex-column align-items-center gap-2">
          <a href="{{ route('profile.avatar') }}" class="btn btn-sm btn-outline-primary mb-2">
            <i class="fas fa-image mr-1"></i> Ganti Foto Profil
          </a>
          <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><strong>Ubah Profil</strong></div>
      <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name',$user->name) }}" required>
            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email',$user->email) }}" required>
            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>No. Pelanggan</label>
            <input type="text" name="no_pelanggan" class="form-control" value="{{ old('no_pelanggan',$user->no_pelanggan) }}">
            @error('no_pelanggan')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon',$user->no_telepon) }}">
            @error('no_telepon')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat',$user->alamat) }}</textarea>
            @error('alamat')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="form-row">
            <div class="form-group col-sm-6">
              <label>Lat</label>
              <input type="text" name="lat" class="form-control" value="{{ old('lat',$user->lat) }}">
              @error('lat')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="form-group col-sm-6">
              <label>Lng</label>
              <input type="text" name="lng" class="form-control" value="{{ old('lng',$user->lng) }}">
              @error('lng')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
          </div>

          <div class="form-group">
            <label>Foto Profil (JPG/PNG maks 2MB)</label>
            <input type="file" name="photo" class="form-control-file">
            @error('photo')<div class="text-danger small">{{ $message }}</div>@enderror
          </div>

          <div class="text-right">
            <button class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
