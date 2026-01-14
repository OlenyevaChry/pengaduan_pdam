{{-- resources/views/pengaduan/create.blade.php --}}
@extends('layouts.adminlte')

@section('page', 'Buat Pengaduan')

@section('content')
<div class="card">
  <div class="card-body">
    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      {{-- ==================== DATA PELANGGAN ==================== --}}
      <div class="form-group">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan') }}" required>
        @error('nama_pelanggan')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>No. Pelanggan</label>
        <input type="text" name="no_pelanggan" class="form-control" value="{{ old('no_pelanggan') }}">
      </div>

      <div class="form-group">
        <label>No. Telepon</label>
        <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon') }}">
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat') }}</textarea>
        @error('alamat')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      {{-- ==================== KOORDINAT & MAP PREVIEW ==================== --}}
      <div class="row align-items-stretch">
        <div class="col-md-4">
          <div class="form-group">
            <label>Latitude</label>
            <input type="text" id="lat" name="lat" class="form-control" value="{{ old('lat') }}" readonly>
          </div>
          <div class="form-group">
            <label>Longitude</label>
            <input type="text" id="lng" name="lng" class="form-control" value="{{ old('lng') }}" readonly>
          </div>

          <div class="d-grid gap-2">
            <button type="button" id="btn-geolocate-main" class="btn btn-sm btn-primary mb-2">
              <i class="fas fa-location-arrow"></i> Lokasi Saya
            </button>
            <button type="button" id="btn-open-picker" class="btn btn-sm btn-outline-secondary" data-toggle="modal" data-target="#mapPickerModal">
              <i class="fas fa-map-marker-alt"></i> Atur Lokasi
            </button>
          </div>
        </div>

        <div class="col-md-8">
          <label class="d-block">Peta Lokasi</label>
          <div id="mapPreview" style="height: 320px; border-radius: 8px;"></div>
          <small class="text-muted d-block mt-1">
            Peta ini hanya pratinjau. Tekan <b>Atur Lokasi</b> untuk menggeser titik.
          </small>
        </div>
      </div>

      {{-- ==================== KATEGORI & DESKRIPSI ==================== --}}
      <div class="form-group mt-3">
        <label>Kategori</label>
        <select name="kategori" class="form-control" required>
          <option value="">-- Pilih Kategori --</option>
          <option value="air_mati" {{ old('kategori')=='air_mati'?'selected':'' }}>Air Mati</option>
          <option value="pipa_bocor" {{ old('kategori')=='pipa_bocor'?'selected':'' }}>Pipa Bocor</option>
          <option value="meteran_rusak" {{ old('kategori')=='meteran_rusak'?'selected':'' }}>Meteran Rusak</option>
          <option value="tagihan" {{ old('kategori')=='tagihan'?'selected':'' }}>Tagihan</option>
          <option value="lainnya" {{ old('kategori')=='lainnya'?'selected':'' }}>Lainnya</option>
        </select>
        @error('kategori')<small class="text-danger">{{ $message }}</small>@enderror
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
      </div>

      {{-- ==================== FOTO BUKTI MULTIPLE ==================== --}}
      <div class="form-group">
        <label>Foto Bukti (maks. 3 foto)</label>
        <input type="file" name="foto_bukti[]" class="form-control-file" multiple accept="image/*">
        <small class="text-muted">Pilih hingga 3 foto (jpg, png, max 2 MB tiap foto).</small>
        @error('foto_bukti.*')<div class="text-danger small">{{ $message }}</div>@enderror
      </div>

      {{-- ==================== SUBMIT ==================== --}}
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Simpan Pengaduan
      </button>
      <a href="{{ route('daftar.pengaduan') }}" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

{{-- ==================== MODAL MAP PICKER ==================== --}}
<div class="modal fade" id="mapPickerModal" tabindex="-1" role="dialog" aria-labelledby="mapPickerLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="mapPickerLabel">Atur Lokasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <div class="p-3">
          <p class="mb-2"><span class="badge badge-info">Tip</span> Seret pin merah untuk menentukan titik lokasi yang akurat.</p>
          <div class="position-relative">
            <div id="mapPicker" style="height: 420px; border-radius: 8px;"></div>
            <button type="button" id="btn-geolocate-modal"
                    class="btn btn-sm btn-primary"
                    style="position:absolute; right:12px; top:12px; z-index:1000;">
              <i class="fas fa-location-arrow"></i> Lokasi Saya
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" data-dismiss="modal">Nanti Saja</button>
        <button class="btn btn-primary" id="btn-confirm-location">Konfirmasi</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function(){
  // ========= helper =========
  const DEFAULT_CENTER = [-0.02, 109.33]; // ganti sesuai kota defaultmu
  const latInput = document.getElementById('lat');
  const lngInput = document.getElementById('lng');

  function setInputs(lat, lng){
    latInput.value = (lat ?? '').toString();
    lngInput.value = (lng ?? '').toString();
  }

  // ========= Map Preview (non-interaktif agar tak ganggu scroll) =========
  const mapPreview = L.map('mapPreview', {
    center: DEFAULT_CENTER,
    zoom: 14,
    scrollWheelZoom: false,
    doubleClickZoom: false,
    boxZoom: false,
    keyboard: false,
    dragging: false,
    tap: false,
    touchZoom: false
  });
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution:'&copy; OpenStreetMap'}).addTo(mapPreview);
  let previewMarker = L.marker(DEFAULT_CENTER).addTo(mapPreview);

  function updatePreview(lat, lng, zoom=16){
    previewMarker.setLatLng([lat, lng]);
    mapPreview.setView([lat, lng], zoom);
  }

  // ========= Map Picker di Modal (interaktif) =========
  let mapPicker, pickerMarker;

  function ensurePicker(){
    if (mapPicker) { mapPicker.invalidateSize(); return; }
    mapPicker = L.map('mapPicker', {
      center: DEFAULT_CENTER,
      zoom: 15,
      scrollWheelZoom: true
    });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19, attribution:'&copy; OpenStreetMap'}).addTo(mapPicker);
    pickerMarker = L.marker(DEFAULT_CENTER, {draggable:true}).addTo(mapPicker);
    mapPicker.on('click', e => pickerMarker.setLatLng(e.latlng));
  }

  // ========= Geolokasi umum =========
  function geolocate(successCb){
    if (!navigator.geolocation) {
      alert('Geolokasi tidak didukung browser ini.');
      return;
    }
    navigator.geolocation.getCurrentPosition(
      pos => {
        const { latitude, longitude } = pos.coords;
        successCb(latitude, longitude);
      },
      err => {
        console.warn('Geolokasi gagal:', err.message);
        alert('Tidak bisa mengambil lokasi otomatis. Kamu bisa atur manual.');
      },
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
  }

  // ========= Auto-geolocate saat halaman dibuka =========
  (function autoLocateOnLoad(){
    const latOld = parseFloat(latInput.value);
    const lngOld = parseFloat(lngInput.value);
    if (!isNaN(latOld) && !isNaN(lngOld)) {
      updatePreview(latOld, lngOld, 16);
      return;
    }
    geolocate((lat,lng) => {
      setInputs(lat, lng);
      updatePreview(lat, lng, 17);
    });
  })();

  // ========= Tombol "Lokasi Saya" di panel kiri =========
  document.getElementById('btn-geolocate-main').addEventListener('click', () => {
    geolocate((lat,lng) => {
      setInputs(lat, lng);
      updatePreview(lat, lng, 17);
      if (pickerMarker) {
        pickerMarker.setLatLng([lat, lng]);
        mapPicker.setView([lat, lng], 17);
      }
    });
  });

  // ========= Modal events =========
  $('#mapPickerModal').on('shown.bs.modal', function () {
    ensurePicker();
    // sinkronkan posisi awal dengan input
    const lat = parseFloat(latInput.value) || DEFAULT_CENTER[0];
    const lng = parseFloat(lngInput.value) || DEFAULT_CENTER[1];
    pickerMarker.setLatLng([lat, lng]);
    mapPicker.setView([lat, lng], 17);
    mapPicker.invalidateSize();
  });

  // tombol geolokasi di modal
  document.getElementById('btn-geolocate-modal').addEventListener('click', () => {
    geolocate((lat,lng) => {
      pickerMarker.setLatLng([lat, lng]);
      mapPicker.setView([lat, lng], 17);
    });
  });

  // konfirmasi dari modal -> isi input & update preview
  document.getElementById('btn-confirm-location').addEventListener('click', () => {
    const { lat, lng } = pickerMarker.getLatLng();
    setInputs(lat.toFixed(6), lng.toFixed(6));
    updatePreview(lat, lng, 17);
    $('#mapPickerModal').modal('hide');
  });
})();
</script>
@endpush
