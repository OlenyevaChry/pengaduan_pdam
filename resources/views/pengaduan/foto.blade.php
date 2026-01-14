{{-- resources/views/pengaduan/foto.blade.php --}}
@extends('layouts.adminlte')
@section('page', "Foto Pekerjaan — #{$pengaduan->id}")

@push('styles')
<style>
  .dropzone-like{border:1px dashed #cbd5e1;border-radius:.6rem;padding:1rem;background:#f8fafc}
  .thumb{width:130px;height:130px;object-fit:cover;border-radius:.5rem;border:1px solid #e5e7eb}
  .thumb-wrap{position:relative;display:inline-block;margin:.25rem}
  .btn-del{position:absolute;top:4px;right:4px}
  .help{font-size:.85rem;color:#6b7280}
</style>
@endpush

@section('content')
<div class="card">
  <div class="card-body">
    <div class="mb-3">
      <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-secondary btn-sm">
        &larr; Kembali ke Detail
      </a>
    </div>

    <form method="POST" action="{{ route('pengaduan.foto.update', $pengaduan) }}" enctype="multipart/form-data">
      @csrf

      <div class="form-group">
        <label class="mr-3">Mode penyimpanan</label>
        <div class="custom-control custom-radio custom-control-inline">
          <input type="radio" id="modeReplace" name="mode" value="replace" class="custom-control-input" checked>
          <label class="custom-control-label" for="modeReplace">Ganti set lama</label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
          <input type="radio" id="modeAppend" name="mode" value="append" class="custom-control-input">
          <label class="custom-control-label" for="modeAppend">Tambahkan ke set lama</label>
        </div>
      </div>

      <div class="row">
        {{-- === Kolom SEBELUM === --}}
        <div class="col-md-6">
          <h5 class="mb-2">Foto <strong>Sebelum</strong> dikerjakan</h5>

          <div class="dropzone-like mb-2">
            <input type="file" name="foto_sebelum[]" class="form-control-file" multiple accept="image/*">
            <div class="help mt-2">Pilih sampai 3 foto (JPG/PNG, maks 2 MB per foto).</div>
            @error('foto_sebelum.*') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>

          @if($sebelum->count())
            <div class="mb-2">
              @foreach($sebelum as $ph)
                <div class="thumb-wrap">
                  <img src="{{ asset('storage/'.$ph->path) }}" class="thumb" alt="sebelum">
                  <form method="POST" action="{{ route('pengaduan.foto.delete', [$pengaduan, $ph]) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger btn-del" title="Hapus foto" onclick="return confirm('Hapus foto ini?')">
                      <i class="fas fa-times"></i>
                    </button>
                  </form>
                </div>
              @endforeach
            </div>
          @else
            <div class="text-muted">Belum ada foto SEBELUM.</div>
          @endif
        </div>

        {{-- === Kolom SESUDAH === --}}
        <div class="col-md-6">
          <h5 class="mb-2">Foto <strong>Sesudah</strong> dikerjakan</h5>

          <div class="dropzone-like mb-2">
            <input type="file" name="foto_sesudah[]" class="form-control-file" multiple accept="image/*">
            <div class="help mt-2">Pilih sampai 3 foto (JPG/PNG, maks 2 MB per foto).</div>
            @error('foto_sesudah.*') <div class="text-danger small">{{ $message }}</div> @enderror
          </div>

          @if($sesudah->count())
            <div class="mb-2">
              @foreach($sesudah as $ph)
                <div class="thumb-wrap">
                  <img src="{{ asset('storage/'.$ph->path) }}" class="thumb" alt="sesudah">
                  <form method="POST" action="{{ route('pengaduan.foto.delete', [$pengaduan, $ph]) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger btn-del" title="Hapus foto" onclick="return confirm('Hapus foto ini?')">
                      <i class="fas fa-times"></i>
                    </button>
                  </form>
                </div>
              @endforeach
            </div>
          @else
            <div class="text-muted">Belum ada foto SESUDAH.</div>
          @endif
        </div>
      </div>

      <div class="mt-3">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> Simpan
        </button>
        <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
