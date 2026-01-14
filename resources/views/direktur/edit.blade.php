@extends('layouts.adminlte')
@section('page', 'Edit Direktur')

@section('content')
<div class="card">
  <div class="card-header"><strong>Edit Akun Direktur</strong></div>
  <div class="card-body">
    <form action="{{ route('direktur.update', $user->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label>Nama</label>
        <input name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
      </div>

      <div class="form-group">
        <label>No. Telepon</label>
        <input name="phone" class="form-control" value="{{ old('phone', $user->no_telepon) }}">
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
      </div>

      <div class="form-group">
        <label>Password (isi kalau mau ganti)</label>
        <input name="password" type="password" class="form-control">
      </div>

      <div class="d-flex" style="gap:.5rem;">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('direktur.index') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </form>
  </div>
</div>
@endsection
