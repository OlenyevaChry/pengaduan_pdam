@extends('layouts.adminlte')
@section('title', 'Tambah Pelanggan')

@section('content')
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">
        <i class="fas fa-user-plus mr-1"></i> Tambah Pelanggan
      </h3>
    </div>

    <form method="POST" action="{{ route('pelanggan.store') }}">
      @csrf

      <div class="card-body">

        {{-- Baris 1: Nama + Email --}}
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
              value="{{ old('name') }}" placeholder="Masukkan nama" required>
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>


        </div>

        {{-- Baris 2: No Telepon --}}
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>No Telepon</label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
              value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
            @error('phone')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group col-md-6">
            <label>Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
              value="{{ old('email') }}" placeholder="nama@example.com" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

        </div>

        {{-- Baris 3: Alamat --}}
        <div class="form-group">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="2"
            placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
          @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="card-footer text-right">
        <a href="{{ route('pelanggan.index') }}" class="btn btn-default">Batal</a>
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save mr-1"></i> Simpan
        </button>
      </div>
    </form>
  </div>
@endsection