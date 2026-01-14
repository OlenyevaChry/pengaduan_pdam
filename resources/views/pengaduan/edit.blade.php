{{-- resources/views/pengaduan/edit.blade.php --}}
@extends('layouts.adminlte')
@section('page', 'Edit Pengaduan')

@section('content')
<div class="card">
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data" action="{{ route('pengaduan.update', $pengaduan) }}">
      @csrf
      @method('PUT')

      {{-- ==================== DATA PELANGGAN ==================== --}}
      <div class="form-group">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" class="form-control"
          value="{{ old('nama_pelanggan', $pengaduan->nama_pelanggan) }}" required>
      </div>

      <div class="form-group">
        <label>No. Pelanggan</label>
        <input type="text" name="no_pelanggan" class="form-control"
          value="{{ old('no_pelanggan', $pengaduan->no_pelanggan) }}">
      </div>

      <div class="form-group">
        <label>No. Telepon</label>
        <input type="text" name="no_telepon" class="form-control"
          value="{{ old('no_telepon', $pengaduan->no_telepon) }}">
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pengaduan->alamat) }}</textarea>
      </div>

      {{-- ==================== LOKASI PENGADUAN (EDIT) ==================== --}}
      <div class="mt-3">
        <h5 class="mb-2">Lokasi Pengaduan</h5>

        @if($pengaduan->status === 'diajukan')
          <div class="row align-items-stretch">
            <div class="col-md-4">
              <div class="form-group">
                <label>Latitude</label>
                <input type="text" id="latEdit" name="lat" class="form-control"
                       value="{{ old('lat', $pengaduan->lat) }}" readonly>
              </div>
              <div class="form-group">
                <label>Longitude</label>
                <input type="text" id="lngEdit" name="lng" class="form-control"
                       value="{{ old('lng', $pengaduan->lng) }}" readonly>
              </div>

              <div class="d-grid gap-2">
                <button type="button" id="btn-geolocate-edit" class="btn btn-sm btn-primary mb-2">
                  <i class="fas fa-location-arrow"></i> Lokasi Saya
                </button>
                <button type="button" id="btn-open-picker-edit" class="btn btn-sm btn-outline-secondary"
                        data-toggle="modal" data-target="#mapPickerModalEdit">
                  <i class="fas fa-map-marker-alt"></i> Atur Lokasi
                </button>
                <small class="text-muted d-block mt-2">
                  Kamu bisa mengubah lokasi karena status masih <b>diajukan</b>.
                </small>
              </div>
            </div>

            <div class="col-md-8">
              <label class="d-block">Pratinjau Peta</label>
              <div id="mapPreviewEdit" style="height: 320px; border-radius: 8px;"></div>
              <small class="text-muted d-block mt-1">
                Peta ini tidak interaktif. Gunakan <b>Atur Lokasi</b> untuk memindahkan pin.
              </small>
            </div>
          </div>
        @else
          {{-- Read-only jika status bukan diajukan --}}
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Latitude</label>
                <input type="text" class="form-control" value="{{ $pengaduan->lat }}" readonly>
              </div>
              <div class="form-group">
                <label>Longitude</label>
                <input type="text" class="form-control" value="{{ $pengaduan->lng }}" readonly>
              </div>
              <small class="text-muted">Lokasi terkunci karena status: <b>{{ ucfirst($pengaduan->status) }}</b>.</small>
            </div>
            <div class="col-md-8">
              <div id="mapPreviewEdit" style="height: 320px; border-radius: 8px;"></div>
            </div>
          </div>
        @endif
      </div>

      {{-- ==================== KATEGORI & DESKRIPSI ==================== --}}
      <div class="form-group mt-3">
        <label>Kategori</label>
        <select name="kategori" class="form-control" required>
          @foreach(['air_mati'=>'Air Mati','pipa_bocor'=>'Pipa Bocor','meteran_rusak'=>'Meteran Rusak','tagihan'=>'Tagihan','lainnya'=>'Lainnya'] as $k => $v)
            <option value="{{ $k }}" {{ old('kategori', $pengaduan->kategori) == $k ? 'selected' : '' }}>{{ $v }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $pengaduan->deskripsi) }}</textarea>
      </div>

      {{-- ==================== FOTO PELANGGAN ==================== --}}
      <div class="form-group">
        <label>Foto Bukti (Pelanggan, maks. 3)</label>
        <input type="file" name="foto_bukti[]" class="form-control-file" multiple accept="image/*">
        <small class="text-muted">Pilih hingga 3 foto (jpg/png, max 2MB tiap foto).</small>

        @if($pengaduan->photosPelanggan->count())
          <div class="mt-2">
            @foreach($pengaduan->photosPelanggan as $foto)
              <img src="{{ asset('storage/'.$foto->path) }}" width="110" class="img-thumbnail mr-1 mb-1">
            @endforeach
          </div>
        @endif
      </div>

      {{-- ==================== UNTUK DIREKTUR ==================== --}}
      @role('Direktur')
        {{-- Hanya muncul kalau status saat ini "ditugaskan" --}}
        @if($pengaduan->status === 'ditugaskan')
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Status (Direktur)</label>
              <select name="status" id="status-direktur" class="form-control" required>
                <option value="diverifikasi" {{ old('status',$pengaduan->status)=='diverifikasi'?'selected':'' }}>Diverifikasi</option>
                <option value="ditolak"      {{ old('status',$pengaduan->status)=='ditolak'?'selected':'' }}>Ditolak</option>
              </select>
              <small class="text-muted">Direktur hanya bisa memutuskan saat status <b>Ditugaskan</b>.</small>
            </div>
            <div class="form-group col-md-6" id="alasan-ditolak-direktur" style="display:none;">
              <label>Alasan Penolakan</label>
              <textarea name="rejection_note" class="form-control" rows="2">{{ old('rejection_note',$pengaduan->rejection_note) }}</textarea>
            </div>
          </div>
        @else
          <div class="alert alert-secondary py-2">
            Keputusan Direktur hanya tersedia saat status <b>Ditugaskan</b>.
          </div>
        @endif
      @endrole

      {{-- ==================== UNTUK ADMIN / SUPER ADMIN ==================== --}}
      @role('Admin|Super Admin')
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Status</label>
            <select name="status" id="status-admin" class="form-control">
              <option value="ditugaskan" {{ old('status',$pengaduan->status)=='ditugaskan'?'selected':'' }}>Ditugaskan</option>
              <option value="ditolak"     {{ old('status',$pengaduan->status)=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
            <small class="text-muted">Admin hanya boleh menugaskan atau menolak.</small>
          </div>
          <div class="form-group col-md-6">
            <label>Tugaskan ke Trandis</label>
            <select name="petugas_id" class="form-control">
              <option value="">-- Belum ditugaskan --</option>
              @foreach(\App\Models\User::role('Trandis')->get() as $u)
                <option value="{{ $u->id }}" {{ old('petugas_id',$pengaduan->petugas_id)==$u->id?'selected':'' }}>{{ $u->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-group" id="alasan-ditolak-admin" style="display:none;">
          <label>Alasan Penolakan</label>
          {{-- NOTE: pastikan controller menyimpan field ini, name= "rejection_note" --}}
          <textarea name="rejection_note" class="form-control" rows="2">{{ old('rejection_note',$pengaduan->rejection_note) }}</textarea>
        </div>
      @endrole

      {{-- ==================== UNTUK TRANDIS ==================== --}}
      @role('Trandis')
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Status Pekerjaan</label>
            <select name="status" class="form-control">
              @foreach(['ditugaskan','dikerjakan','selesai','ditunda'] as $s)
                <option value="{{ $s }}" {{ old('status', $pengaduan->status) == $s ? 'selected' : '' }}>
                  {{ ucfirst($s) }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="form-group col-md-6">
            <label>ETA Berangkat</label>
            <input type="datetime-local" name="eta_berangkat" class="form-control"
              value="{{ old('eta_berangkat', optional($pengaduan->eta_berangkat)->format('Y-m-d\TH:i')) }}">
            <small class="text-muted">Maks. 24 jam dari sekarang.</small>
          </div>
        </div>

        <div class="form-group">
          <label>Alasan Penundaan (jika status ditunda)</label>
          <textarea name="alasan_penundaan" class="form-control">{{ old('alasan_penundaan', $pengaduan->alasan_penundaan) }}</textarea>
        </div>

        {{-- FOTO SEBELUM & SESUDAH --}}
        <div class="form-group">
          <label>Foto SEBELUM dikerjakan</label>
          <input type="file" name="foto_sebelum[]" class="form-control-file" multiple accept="image/*">
          <small class="text-muted">Unggah kondisi sebelum pekerjaan (maks. 3 foto).</small>
          @if($pengaduan->photosSebelum->count())
            <div class="mt-2">
              @foreach($pengaduan->photosSebelum as $foto)
                <img src="{{ asset('storage/'.$foto->path) }}" width="110" class="img-thumbnail mr-1 mb-1">
              @endforeach
            </div>
          @endif
        </div>

        <div class="form-group">
          <label>Foto SESUDAH dikerjakan</label>
          <input type="file" name="foto_sesudah[]" class="form-control-file" multiple accept="image/*">
          <small class="text-muted">Unggah kondisi setelah pekerjaan (maks. 3 foto).</small>
          @if($pengaduan->photosSesudah->count())
            <div class="mt-2">
              @foreach($pengaduan->photosSesudah as $foto)
                <img src="{{ asset('storage/'.$foto->path) }}" width="110" class="img-thumbnail mr-1 mb-1">
              @endforeach
            </div>
          @endif
        </div>
      @endrole

      {{-- ==================== BUTTON ==================== --}}
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Simpan Perubahan
      </button>
      <a href="{{ route('daftar.pengaduan') }}" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

{{-- ==================== MODAL MAP PICKER (EDIT) ==================== --}}
@if($pengaduan->status === 'diajukan')
<div class="modal fade" id="mapPickerModalEdit" tabindex="-1" role="dialog" aria-labelledby="mapPickerLabelEdit" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="mapPickerLabelEdit">Atur Lokasi Pengaduan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <div class="p-3">
          <p class="mb-2"><span class="badge badge-info">Tip</span> Seret pin untuk menentukan titik lokasi.</p>
          <div class="position-relative">
            <div id="mapPickerEdit" style="height: 420px; border-radius: 8px;"></div>
            <button type="button" id="btn-geolocate-modal-edit"
                    class="btn btn-sm btn-primary"
                    style="position:absolute; right:12px; top:12px; z-index:1000;">
              <i class="fas fa-location-arrow"></i> Lokasi Saya
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-dismiss="modal">Nanti Saja</button>
        <button class="btn btn-primary" id="btn-confirm-location-edit" type="button">Konfirmasi</button>
      </div>
    </div>
  </div>
</div>
@endif
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function(){
  const LAT0 = parseFloat(@json($pengaduan->lat ?? -0.02));
  const LNG0 = parseFloat(@json($pengaduan->lng ?? 109.33));
  const DEFAULT_CENTER = [isNaN(LAT0)?-0.02:LAT0, isNaN(LNG0)?109.33:LNG0];

  // ===== Preview map (non-interaktif agar tidak ganggu scroll)
  const mapPreview = L.map('mapPreviewEdit', {
    center: DEFAULT_CENTER, zoom: 16,
    scrollWheelZoom: false, doubleClickZoom: false,
    boxZoom: false, keyboard: false, dragging: false,
    tap: false, touchZoom: false
  });
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19, attribution:'&copy; OpenStreetMap'}).addTo(mapPreview);
  const previewMarker = L.marker(DEFAULT_CENTER).addTo(mapPreview);

  function refreshPreview(lat, lng, zoom=16){
    previewMarker.setLatLng([lat,lng]);
    mapPreview.setView([lat,lng], zoom);
  }

  @if($pengaduan->status === 'diajukan')
  const latInput = document.getElementById('latEdit');
  const lngInput = document.getElementById('lngEdit');

  // ===== Modal picker (interaktif)
  let mapPicker, pickerMarker;
  function ensurePicker(){
    if (mapPicker) { mapPicker.invalidateSize(); return; }
    mapPicker = L.map('mapPickerEdit', { center: DEFAULT_CENTER, zoom: 16, scrollWheelZoom: true });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19, attribution:'&copy; OpenStreetMap'}).addTo(mapPicker);
    pickerMarker = L.marker(DEFAULT_CENTER, { draggable:true }).addTo(mapPicker);
    mapPicker.on('click', e => pickerMarker.setLatLng(e.latlng));
  }

  function geolocate(cb){
    if (!navigator.geolocation) return alert('Geolokasi tidak didukung browser ini.');
    navigator.geolocation.getCurrentPosition(
      pos => cb(pos.coords.latitude, pos.coords.longitude),
      err => alert('Gagal mendapatkan lokasi: ' + err.message),
      { enableHighAccuracy:true, timeout:10000, maximumAge:0 }
    );
  }

  // tombol "Lokasi Saya" di panel kiri
  const btnGeoLeft = document.getElementById('btn-geolocate-edit');
  if (btnGeoLeft) {
    btnGeoLeft.addEventListener('click', () => {
      geolocate((lat,lng) => {
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
        refreshPreview(lat,lng,17);
        if (pickerMarker) { pickerMarker.setLatLng([lat,lng]); mapPicker.setView([lat,lng],17); }
      });
    });
  }

  // saat modal dibuka
  $('#mapPickerModalEdit').on('shown.bs.modal', function(){
    ensurePicker();
    const lat = parseFloat(latInput.value) || DEFAULT_CENTER[0];
    const lng = parseFloat(lngInput.value) || DEFAULT_CENTER[1];
    pickerMarker.setLatLng([lat,lng]);
    mapPicker.setView([lat,lng],17);
    setTimeout(()=>mapPicker.invalidateSize(), 100);
  });

  // geolocate di modal
  const btnGeoModal = document.getElementById('btn-geolocate-modal-edit');
  if (btnGeoModal) {
    btnGeoModal.addEventListener('click', () => {
      geolocate((lat,lng) => {
        pickerMarker.setLatLng([lat,lng]);
        mapPicker.setView([lat,lng],17);
      });
    });
  }

  // konfirmasi lokasi dari modal -> isi input & update preview
  const btnConfirm = document.getElementById('btn-confirm-location-edit');
  if (btnConfirm) {
    btnConfirm.addEventListener('click', () => {
      const { lat, lng } = pickerMarker.getLatLng();
      latInput.value = lat.toFixed(6);
      lngInput.value = lng.toFixed(6);
      refreshPreview(lat,lng,17);
      $('#mapPickerModalEdit').modal('hide');
    });
  }
  @endif

  // ===== Toggle "Alasan Penolakan" untuk Admin/Super Admin
  (function(){
    const sel = document.getElementById('status-admin');
    const box = document.getElementById('alasan-ditolak-admin');
    if (!sel || !box) return;
    function toggle(){ box.style.display = (sel.value==='ditolak') ? '' : 'none'; }
    sel.addEventListener('change', toggle);
    toggle();
  })();

  // ===== Toggle "Alasan Penolakan" untuk Direktur
  (function(){
    const sel = document.getElementById('status-direktur');
    const box = document.getElementById('alasan-ditolak-direktur');
    if (!sel || !box) return;
    function toggle(){ box.style.display = (sel.value==='ditolak') ? '' : 'none'; }
    sel.addEventListener('change', toggle);
    toggle();
  })();

})();
</script>
@endpush
