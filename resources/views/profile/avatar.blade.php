@extends('layouts.adminlte')
@section('page','Ganti Foto Profil')

@push('styles')
<link href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet">
<style>
  .crop-area{max-width:520px; width:100%; aspect-ratio:1/1; background:#f8fbff; border:1px dashed #bcd7ef; border-radius:12px}
</style>
@endpush

@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card"><div class="card-body">
      <h5 class="mb-3">Pilih Gambar</h5>
      <input type="file" id="pick" accept="image/*" class="form-control-file mb-3">
      <div class="crop-area d-flex align-items-center justify-content-center">
        <img id="img" alt="" style="max-width:100%; display:none">
      </div>
      <div class="mt-3 d-flex">
        <button class="btn btn-outline-secondary mr-2" id="btnReset" disabled>Reset</button>
        <button class="btn btn-primary" id="btnSave" disabled><i class="fas fa-save"></i> Simpan</button>
      </div>
    </div></div>
  </div>
  <div class="col-md-6">
    <div class="card"><div class="card-body text-center">
      <h6>Pratinjau</h6>
      <img id="preview" class="rounded-circle" style="width:160px;height:160px;object-fit:cover;border:3px solid #e5f2ff"
           src="{{ $u->photo_path ? asset('storage/'.$u->photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($u->name).'&size=160' }}">
    </div></div>
  </div>
</div>
<form id="frm" method="POST" action="{{ route('profile.avatar.update') }}" class="d-none">
  @csrf
  <input type="hidden" name="avatar" id="avatar">
</form>
@endsection

@push('scripts')
<script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
let cropper, img = document.getElementById('img');
const pick = document.getElementById('pick');
const prev = document.getElementById('preview');
const btnSave = document.getElementById('btnSave');
const btnReset = document.getElementById('btnReset');
pick.addEventListener('change', e=>{
  const file = e.target.files[0];
  if(!file) return;
  const url = URL.createObjectURL(file);
  img.src = url; img.style.display='block';
  if (cropper) cropper.destroy();
  cropper = new Cropper(img, { aspectRatio:1, viewMode:1, dragMode:'move', background:false });
  btnSave.disabled = false; btnReset.disabled = false;
});
btnReset.addEventListener('click', ()=>{
  if (cropper) cropper.reset();
});
btnSave.addEventListener('click', ()=>{
  if (!cropper) return;
  const canvas = cropper.getCroppedCanvas({ width: 512, height: 512 });
  prev.src = canvas.toDataURL('image/png');
  document.getElementById('avatar').value = prev.src;
  document.getElementById('frm').submit();
});
</script>
@endpush
