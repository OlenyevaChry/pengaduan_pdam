{{-- resources/views/portal/pengaduan/create.blade.php --}}
@extends('layouts.portal')

@section('title','Buat Pengaduan')

@push('head')
  {{-- Leaflet CSS untuk peta --}}
  <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""/>

  <style>
    .form-label, .fw-600 { font-weight: 600; }
    #map { height: 480px; width: 100%; }

    /* ===============================
       BACKGROUND FULL 1 LAYAR (samain mine)
       =============================== */
    .pengaduan-create-bg{
      min-height: 100vh;                 /* 🔑 1 layar penuh */
      width: 100%;

      background-image: url('{{ asset('portal/assets/img/bg/create-page-bg.png') }}');
      background-repeat: no-repeat;

      /* Full nutup vertikal & horizontal */
      background-size: cover;

      /* Posisi gambar (ubah angka kalau mau naik/turun) */
      background-position: center 70%;

      /* Background diam saat scroll */
      background-attachment: fixed;

      /* Jarak dari navbar & bawah */
      padding-top: 90px;
      padding-bottom: 90px;

      overflow: hidden;
    }

    /* Card biar formnya “mengambang” dan rapi */
    .pengaduan-card{
      background: rgba(255,255,255,.92);
      border-radius: 18px;
      box-shadow: 0 18px 45px rgba(15, 23, 42, .10);
      padding: 26px 26px;
      border: 1px solid rgba(2, 132, 199, .10);
    }

    /* Judul tengah + warna seperti contoh */
    .page-title-center{
      text-align:center;
      margin: 0 0 30px;
    }
    .page-title-center h2{
      margin:0;
      font-weight:800;
      letter-spacing:.02em;
      color:#1e3a8a;
      font-size:34px;
    }

    /* Badge tip + tombol "Lokasi Saya" */
    .map-tip{
      display:inline-flex;align-items:center;gap:8px;
      background:#f1f5f9;color:#0f172a;border-radius:999px;
      padding:6px 10px;font-size:12px;margin:10px 10px 0;
    }
    .map-tip .dot{
      display:inline-block;width:18px;height:18px;line-height:18px;text-align:center;
      border-radius:999px;background:#0ea5e9;color:#fff;font-weight:700;
    }
    .map-wrapper{position:relative}
    .locate-btn{position:absolute;right:10px;top:10px;z-index:1000}
  </style>
@endpush

@section('content')

@php
  $u = auth()->user();

  // Ambil koordinat dari akun (pakai beberapa kemungkinan nama kolom biar aman)
  $accLat = $u->latitude ?? $u->lat ?? null;
  $accLng = $u->longitude ?? $u->lng ?? null;

  // Prioritas: old() dulu (kalau validasi gagal), kalau tidak ada pakai akun
  $latVal = old('lat', $accLat);
  $lngVal = old('lng', $accLng);
@endphp

  {{-- Breadcrumb sengaja DIHILANGKAN --}}

  {{-- @include('portal.partials.breadcrumb', ['current' => 'BUAT PENGADUAN']) --}}

  <div class="pengaduan-create-bg">
    <div class="container">
      <div class="row">
        <div class="col-md-8 col-md-offset-2">

          {{-- Alert error validasi --}}
          @if ($errors->any())
            <div class="alert alert-danger">
              <strong>Terjadi kesalahan:</strong>
              <ul class="m-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          {{-- Judul halaman --}}
          <div class="page-title-center">
            <h2>Buat Pengaduan</h2>
          </div>

          <div class="pengaduan-card">
            <form action="{{ route('portal.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="contact-form needs-validation" novalidate>
              @csrf

              {{-- ========== IDENTITAS PELANGGAN ========== --}}
              <div class="form-group">
                <label class="form-label">ID Pelanggan</label>
                <input type="text"
       name="id_pelanggan"
       class="form-control"
       value="{{ old('id_pelanggan', auth()->user()->no_pelanggan ?? '') }}"
       readonly
       required>

                <div class="invalid-feedback"></div>
              </div>

              <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text"
       name="nama"
       class="form-control"
       value="{{ old('nama', auth()->user()->name ?? '') }}"
       readonly
       required>

                <div class="invalid-feedback"></div>
              </div>

              <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <input type="tel"
       name="telepon"
       class="form-control"
       value="{{ old('telepon', auth()->user()->no_telepon ?? '') }}"
       readonly
       placeholder="08xxxxxxxxxx"
       required>

                <div class="invalid-feedback"></div>
              </div>

              {{-- ========== LOKASI / ALAMAT + TOMBOL MAP ========== --}}
              <div class="form-group">
                <label class="form-label">Alamat Pengaduan</label>
                <textarea name="alamat"
          rows="3"
          class="form-control"
          required
          readonly>{{ old('alamat', auth()->user()->alamat ?? '') }}</textarea>


                <div class="invalid-feedback"></div>
              </div>

              <div class="form-group">
                <label class="form-label d-block">Koordinat Lokasi</label>
                <div class="d-flex align-items-center" style="gap:10px;">
                  
                  <small class="text-muted">
                    Titik peta: <span id="lokasiPreview">
                      @if($latVal && $lngVal)
  {{ $latVal }}, {{ $lngVal }}
@else
  belum diatur
@endif

                    </span>
                  </small>
                </div>

                {{-- Hidden lat/lng untuk disimpan (backend) --}}
                <input type="hidden" name="lat" id="lat" value="{{ $latVal }}">
<input type="hidden" name="lng" id="lng" value="{{ $lngVal }}">

<input type="hidden" name="latitude"  id="field-latitude"  value="{{ old('latitude', $latVal) }}">
<input type="hidden" name="longitude" id="field-longitude" value="{{ old('longitude', $lngVal) }}">

              </div>

              {{-- ========== DATA PENGADUAN ========== --}}
              <div class="form-group">
                <label for="judul" class="fw-600">Judul</label>
                <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul') }}" required>
              </div>

              <div class="form-group">
                <label for="kategori_kode" class="fw-600">Kategori</label>
                <select id="kategori_kode" name="kategori_kode" class="form-control" required>
                  <option value="">-- Pilih Kategori --</option>
                  @foreach(config('pengaduan_kategori') as $kode => $nama)
                    <option value="{{ $kode }}" {{ old('kategori_kode')===$kode ? 'selected' : '' }}>
                      {{ $kode }} — {{ $nama }}
                    </option>
                  @endforeach
                </select>
                <small class="help-block">Pilih kategori yang paling sesuai dengan keluhan Anda.</small>
              </div>

              <div class="form-group">
                <label for="deskripsi" class="fw-600">Detail Masalah</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control" required>{{ old('deskripsi') }}</textarea>
                <small class="help-block">Tuliskan lokasi spesifik, waktu kejadian, dan detail lain yang membantu.</small>
              </div>

              <div class="form-group">
                <label for="foto_bukti" class="fw-600">Foto Masalah (opsional)</label>
                <input type="file" id="foto_bukti" name="foto_bukti" class="form-control" accept="image/*">
                <small class="help-block">Format: JPG/PNG. Maksimal 2MB (sesuaikan validasi server).</small>

                {{-- Preview --}}
                <div id="preview-wrap" class="mt-10" style="display:none;">
                  <img id="preview-img" src="#" alt="Preview Foto" class="img-responsive img-thumbnail" style="max-height:240px;">
                </div>
              </div>

              {{-- Tombol submit --}}
              <div class="text-right">
                <a href="{{ route('portal.pengaduan.mine') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-theme effect">Kirim Pengaduan</button>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>

  {{-- ================= Modal Peta (Bootstrap 4) ================= --}}
  <div class="modal fade" id="modalLokasi" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <h4 class="modal-title">Atur Lokasi</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="map-tip">
          <span class="dot">Tip</span>
          Seret pin merah untuk menentukan titik lokasi yang akurat.
        </div>

        <div class="modal-body pt-2">
          <div class="map-wrapper">
            <button type="button" class="btn btn-primary btn-sm locate-btn" id="btnLocate">
              <i class="fa fa-location-arrow"></i> Lokasi Saya
            </button>
            <div id="map"></div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Nanti Saja</button>
          <button type="button" class="btn btn-primary" id="btnConfirm">Konfirmasi</button>
        </div>
      </div>
    </div>
  </div>

@endsection

@push('scripts')
  {{-- Leaflet JS untuk peta --}}
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
          integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
          crossorigin=""></script>

  <script>
  (function(){
    let map, marker, initialized = false;

    function setLatLng(lat, lng, updateMarker = true) {
      const latInput = document.getElementById('lat');
      const lngInput = document.getElementById('lng');
      const latField = document.getElementById('field-latitude');
      const lngField = document.getElementById('field-longitude');

      if (latInput)  latInput.value  = lat;
      if (lngInput)  lngInput.value  = lng;
      if (latField)  latField.value  = lat;
      if (lngField)  lngField.value  = lng;

      const pv = document.getElementById('lokasiPreview');
      if (pv) pv.textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);

      if (updateMarker && marker) marker.setLatLng([lat, lng]);
    }

    function initMap(){
      if (initialized) return;
      initialized = true;

      const def = {lat: -2.5489, lng: 118.0149, z: 5};
      map = L.map('map').setView([def.lat, def.lng], def.z);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);

      const latOld = parseFloat(document.getElementById('lat').value);
      const lngOld = parseFloat(document.getElementById('lng').value);
      const start = (!isNaN(latOld) && !isNaN(lngOld)) ? [latOld, lngOld] : [def.lat, def.lng];

      marker = L.marker(start, { draggable: true }).addTo(map);

      marker.on('dragend', function(e){
        const {lat, lng} = e.target.getLatLng();
        setLatLng(lat, lng, false);
      });

      map.on('click', function(e){
        const {lat, lng} = e.latlng;
        setLatLng(lat, lng);
      });
    }

    $('#modalLokasi').on('shown.bs.modal', function () {
      initMap();
      setTimeout(() => { map.invalidateSize(); }, 200);
    });

    $(document).on('click', '#btnLocate', function(){
      const $btn = $(this);
      if (!navigator.geolocation) { alert('Peramban tidak mendukung geolokasi.'); return; }
      $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span>Mendeteksi...');
      navigator.geolocation.getCurrentPosition(function(pos){
        const lat = pos.coords.latitude, lng = pos.coords.longitude;
        if (!map) initMap();
        map.setView([lat, lng], 17);
        if (!marker) marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        marker.setLatLng([lat, lng]);
        setLatLng(lat, lng);
        $btn.prop('disabled', false).html('<i class="fa fa-location-arrow"></i> Lokasi Saya');
      }, function(err){
        alert('Gagal mendeteksi lokasi: ' + (err && err.message ? err.message : 'izin ditolak.'));
        $btn.prop('disabled', false).html('<i class="fa fa-location-arrow"></i> Lokasi Saya');
      }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
    });

    $('#btnConfirm').on('click', function(){
      if (!marker) { alert('Silakan pilih titik pada peta.'); return; }
      $('#modalLokasi').modal('hide');
    });

    (function(){
      const input = document.getElementById('foto_bukti');
      const wrap  = document.getElementById('preview-wrap');
      const img   = document.getElementById('preview-img');
      if(!input) return;
      input.addEventListener('change', function(e){
        const file = e.target.files && e.target.files[0];
        if(!file || !file.type.match(/^image\//)){ wrap.style.display = 'none'; return; }
        const reader = new FileReader();
        reader.onload = function(evt){
          img.src = evt.target.result;
          wrap.style.display = 'block';
        };
        reader.readAsDataURL(file);
      });
    })();

    (() => {
      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault(); event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();
  })();
  </script>
@endpush
