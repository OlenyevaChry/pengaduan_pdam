@extends('layouts.adminlte')
@section('page', 'Tambah Direktur')

@section('content')
<div class="card">
  <div class="card-header"><strong>Tambah Akun Direktur</strong></div>
  <div class="card-body">
    <form action="{{ route('direktur.store') }}" method="POST">
      @csrf

      <div class="form-group">
        <label>Nama</label>
        <input name="name" class="form-control" value="{{ old('name') }}" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input name="email" type="email" class="form-control" value="{{ old('email') }}" required>
      </div>

      <div class="form-group">
        <label>No. Telepon</label>
        <input name="phone" class="form-control" value="{{ old('phone') }}">
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
      </div>

      <div class="form-group">
        <label>Password (kosongkan untuk random)</label>
        <input name="password" type="password" class="form-control">
      </div>

      <div class="d-flex" style="gap:.5rem;">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('direktur.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
