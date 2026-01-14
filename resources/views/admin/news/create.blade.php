@extends('layouts.adminlte')
@section('title','Tambah Berita')
@section('page','Tambah Berita')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />
<style>
  .crop-box { border:1px solid #e5e7eb; border-radius:12px; padding:12px; background:#fff; }
  .crop-title { font-weight:700; margin-bottom:8px; }
  .crop-stage { width:100%; background:#f8fafc; border-radius:12px; overflow:hidden; border:1px dashed #cbd5e1; }
  .crop-stage img { display:block; width:100%; max-height:320px; }
  .mini-preview { width:100%; height:140px; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb; background:#f8fafc; }
  .mini-preview img { width:100%; height:100%; object-fit:cover; }
  .toolbar { display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin-top:10px; }
  .toolbar .range { width:220px; }
  .hint { font-size:12px; color:#64748b; margin-top:6px; }
</style>
@endpush

@section('content')
<div class="card">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-plus mr-1"></i> Tambah Berita</h3>
  </div>

  <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" id="newsForm">
    @csrf

    <div class="card-body">

      @if ($errors->any())
        <div class="alert alert-danger">
          <b>Terjadi kesalahan:</b>
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="form-group">
        <label>Judul <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
      </div>

      <div class="form-group">
        <label>Kategori <span class="text-danger">*</span></label>
        <select name="category" class="form-control" required>
          <option value="">-- Pilih --</option>
          @foreach(['Pengumuman','Pemeliharaan','Kegiatan','Panduan'] as $cat)
            <option value="{{ $cat }}" {{ old('category')===$cat?'selected':'' }}>{{ $cat }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Isi Berita <span class="text-danger">*</span></label>
        <textarea name="body" rows="6" class="form-control" required>{{ old('body') }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Tanggal Publish</label>
          <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at') }}">
          <small class="text-muted">Kosongkan -> otomatis sekarang</small>
        </div>
        <div class="form-group col-md-6">
          <label>Status</label>
          <div class="custom-control custom-switch mt-2">
            <input type="checkbox" class="custom-control-input" id="pub" name="is_published" value="1" {{ old('is_published', 1) ? 'checked':'' }}>
            <label class="custom-control-label" for="pub">Published</label>
          </div>
        </div>
      </div>

      <hr>

      <div class="form-group">
        <label>Upload Foto Cover (Opsional)</label>
        <input type="file" name="cover_source" id="coverSource" class="form-control" accept="image/*">
        <div class="hint">Jika upload foto, kamu bisa atur crop untuk 3 lokasi: Beranda, List, Detail.</div>
      </div>

      {{-- hidden hasil crop --}}
      <input type="hidden" name="cropped_home" id="cropped_home">
      <input type="hidden" name="cropped_list" id="cropped_list">
      <input type="hidden" name="cropped_detail" id="cropped_detail">

      <div id="cropArea" style="display:none;">
        <div class="row">
          {{-- HOME --}}
          <div class="col-md-4 mb-3">
            <div class="crop-box">
              <div class="crop-title">Cover Beranda (600×350)</div>
              <div class="crop-stage">
                <img id="imgHome" alt="home">
              </div>
              <div class="toolbar">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-zoom="home" data-step="-0.1">-</button>
                <input type="range" class="range" id="zoomHome" min="0" max="100" value="50">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-zoom="home" data-step="0.1">+</button>
              </div>
              <div class="hint">Geser gambar untuk atur posisi.</div>
            </div>
          </div>

          {{-- LIST --}}
          <div class="col-md-4 mb-3">
            <div class="crop-box">
              <div class="crop-title">Cover List (1200×450)</div>
              <div class="crop-stage">
                <img id="imgList" alt="list">
              </div>
              <div class="toolbar">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-zoom="list" data-step="-0.1">-</button>
                <input type="range" class="range" id="zoomList" min="0" max="100" value="50">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-zoom="list" data-step="0.1">+</button>
              </div>
              <div class="hint">Geser gambar untuk atur posisi.</div>
            </div>
          </div>

          {{-- DETAIL --}}
          <div class="col-md-4 mb-3">
            <div class="crop-box">
              <div class="crop-title">Cover Detail (1500×430)</div>
              <div class="crop-stage">
                <img id="imgDetail" alt="detail">
              </div>
              <div class="toolbar">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-zoom="detail" data-step="-0.1">-</button>
                <input type="range" class="range" id="zoomDetail" min="0" max="100" value="50">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-zoom="detail" data-step="0.1">+</button>
              </div>
              <div class="hint">Geser gambar untuk atur posisi.</div>
            </div>
          </div>
        </div>

        <div class="alert alert-info">
          <b>Catatan:</b> Crop otomatis akan disimpan saat kamu klik <b>Simpan</b>. Pastikan sudah atur posisi & zoom sesuai kebutuhan.
        </div>
      </div>

    </div>

    <div class="card-footer d-flex justify-content-between">
      <a href="{{ route('admin.news.index') }}" class="btn btn-light">Kembali</a>
      <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
(function(){
  const coverInput = document.getElementById('coverSource');
  const cropArea = document.getElementById('cropArea');

  const imgHome = document.getElementById('imgHome');
  const imgList = document.getElementById('imgList');
  const imgDetail = document.getElementById('imgDetail');

  const zoomHome = document.getElementById('zoomHome');
  const zoomList = document.getElementById('zoomList');
  const zoomDetail = document.getElementById('zoomDetail');

  const outHome = document.getElementById('cropped_home');
  const outList = document.getElementById('cropped_list');
  const outDetail = document.getElementById('cropped_detail');

  let cHome=null, cList=null, cDetail=null;

  const ASPECT_HOME = 600/350;
  const ASPECT_LIST = 1200/450;
  const ASPECT_DETAIL = 1500/700;

  function destroyAll(){
    if(cHome){ cHome.destroy(); cHome=null; }
    if(cList){ cList.destroy(); cList=null; }
    if(cDetail){ cDetail.destroy(); cDetail=null; }
  }

  function setZoomFromRange(cropper, rangeEl){
    const v = parseInt(rangeEl.value || '50', 10);
    // map 0..100 -> -0.2..0.8 (supaya nyaman)
    const z = (v - 50) / 100;
    cropper.zoomTo(1 + z);
  }

  coverInput.addEventListener('change', (e)=>{
    const file = e.target.files && e.target.files[0];
    if(!file){
      cropArea.style.display = 'none';
      destroyAll();
      return;
    }

    const url = URL.createObjectURL(file);

    destroyAll();

    imgHome.src = url;
    imgList.src = url;
    imgDetail.src = url;

    cropArea.style.display = 'block';

    cHome = new Cropper(imgHome, {
      viewMode: 1,
      dragMode: 'move',
      aspectRatio: ASPECT_HOME,
      autoCropArea: 1,
      background: false,
      movable: true,
      zoomable: true,
      cropBoxMovable: false,
      cropBoxResizable: false,
      ready() { zoomHome.value = 50; setZoomFromRange(cHome, zoomHome); }
    });

    cList = new Cropper(imgList, {
      viewMode: 1,
      dragMode: 'move',
      aspectRatio: ASPECT_LIST,
      autoCropArea: 1,
      background: false,
      movable: true,
      zoomable: true,
      cropBoxMovable: false,
      cropBoxResizable: false,
      ready() { zoomList.value = 50; setZoomFromRange(cList, zoomList); }
    });

    cDetail = new Cropper(imgDetail, {
      viewMode: 1,
      dragMode: 'move',
      aspectRatio: ASPECT_DETAIL,
      autoCropArea: 1,
      background: false,
      movable: true,
      zoomable: true,
      cropBoxMovable: false,
      cropBoxResizable: false,
      ready() { zoomDetail.value = 50; setZoomFromRange(cDetail, zoomDetail); }
    });
  });

  // zoom slider
  zoomHome.addEventListener('input', ()=> cHome && setZoomFromRange(cHome, zoomHome));
  zoomList.addEventListener('input', ()=> cList && setZoomFromRange(cList, zoomList));
  zoomDetail.addEventListener('input', ()=> cDetail && setZoomFromRange(cDetail, zoomDetail));

  // plus/minus buttons
  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('[data-zoom]');
    if(!btn) return;

    const key = btn.getAttribute('data-zoom');
    const step = parseFloat(btn.getAttribute('data-step') || '0.1');

    const map = { home: cHome, list: cList, detail: cDetail };
    const cr = map[key];
    if(!cr) return;
    cr.zoom(step);
  });

  // Before submit: generate base64
  document.getElementById('newsForm').addEventListener('submit', (e)=>{
    // kalau tidak upload gambar, biarkan kosong
    if(!coverInput.files || !coverInput.files[0]) return;

    if(!cHome || !cList || !cDetail){
      e.preventDefault();
      alert('Cropper belum siap. Coba pilih foto lagi.');
      return;
    }

    outHome.value = cHome.getCroppedCanvas({ width: 600, height: 350 }).toDataURL('image/jpeg', 0.92);
    outList.value = cList.getCroppedCanvas({ width: 1200, height: 450 }).toDataURL('image/jpeg', 0.92);
    outDetail.value = cDetail.getCroppedCanvas({ width: 1500, height: 430 }).toDataURL('image/jpeg', 0.92);
  });
})();
</script>
@endpush
