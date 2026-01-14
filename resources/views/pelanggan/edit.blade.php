@extends('layouts.adminlte')
@section('title','Edit Pelanggan')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-user-edit mr-1"></i> Edit Pelanggan</h3>
  </div>

  <form method="POST" action="{{ route('pelanggan.update', $user) }}">
    @csrf
    @method('PUT')

    {{-- ❌ Tidak perlu blok error lokal, biar layout global yang menampilkan --}}
    <div class="card-body">
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" 
                 value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="form-group col-md-6">
          <label>Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control" 
                 value="{{ old('email', $user->email) }}" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4">
          <label>No Pelanggan</label>
          <input type="text" name="no_pelanggan" class="form-control" 
                 value="{{ old('no_pelanggan', $user->no_pelanggan) }}">
        </div>
        <div class="form-group col-md-4">
          <label>No Telepon</label>
          {{-- name tetap "phone", tapi ambil nilai dari kolom DB "no_telepon" --}}
          <input type="text" name="phone" class="form-control" 
                 value="{{ old('phone', $user->no_telepon) }}">
        </div>
        <div class="form-group col-md-4">
          <label>Password (kosongkan jika tidak diubah)</label>
          <input type="password" name="password" class="form-control" 
                 placeholder="Biarkan kosong jika tidak diubah">
        </div>
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $user->alamat) }}</textarea>
      </div>
    </div>

    <div class="card-footer text-right">
      <a href="{{ route('pelanggan.index') }}" class="btn btn-default">Batal</a>
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save mr-1"></i> Update
      </button>
    </div>
  </form>
</div>
@endsection
