@extends('layouts.adminlte')
@section('title','Edit Trandis')
@section('page','Edit Trandis')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-edit mr-2"></i> Edit Trandis/Petugas</h3>
  </div>

  <form method="POST" action="{{ route('trandis.update', $user) }}">
    @csrf
    @method('PUT')

    <div class="card-body">
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
        @error('email')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>No. Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $user->no_telepon) }}" class="form-control">
        @error('phone')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}" class="form-control">
        @error('alamat')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Password baru (opsional)</label>
        <input type="text" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
        @error('password')<small class="text-danger">{{ $message }}</small>@enderror
      </div>
    </div>

    <div class="card-footer">
      <a href="{{ route('trandis.index') }}" class="btn btn-default">Batal</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection
