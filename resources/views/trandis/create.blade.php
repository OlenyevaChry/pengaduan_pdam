@extends('layouts.adminlte')
@section('title','Tambah Trandis')
@section('page','Tambah Trandis')

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-user-plus mr-2"></i> Tambah Trandis/Petugas</h3>
  </div>

  <form method="POST" action="{{ route('trandis.store') }}">
    @csrf
    <div class="card-body">
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
        @error('email')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>No. Telepon</label>
        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
        @error('phone')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ old('alamat') }}" class="form-control">
        @error('alamat')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Password (opsional)</label>
        <input type="text" name="password" value="{{ old('password') }}" class="form-control"
               placeholder="Kosongkan untuk random otomatis">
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
