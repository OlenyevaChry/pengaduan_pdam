{{-- resources/views/portal/account.blade.php --}}
@extends('layouts.portal')

@section('title', 'Akun Saya')

@push('head')
  {{-- Leaflet (kalau di layout portal kamu sudah include, bagian ini boleh dihapus biar gak double) --}}
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

  <style>
    .account-bg{
      min-height: 100vh;
      width: 100%;
      background-image: url('{{ asset('portal/assets/img/bg/mine-page-bg.png') }}');
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center 70%;
      background-attachment: fixed;
      padding-top: 90px;
      padding-bottom: 90px;
      overflow: hidden;
    }

    .account-card{
      background: rgba(255,255,255,.92);
      border-radius: 18px;
      box-shadow: 0 18px 45px rgba(15, 23, 42, .10);
      border: 1px solid rgba(2,132,199,.10);
      padding: 24px;
    }

    .page-title-center{
      text-align:center;
      margin-bottom:30px;
    }
    .page-title-center h2{
      margin:0;
      font-weight:800;
      letter-spacing:.02em;
      color:#1e3a8a;
      font-size:34px;
    }
    .page-title-center p{
      margin:8px 0 0;
      color:#64748b;
    }

    .form-label{
      font-weight: 700;
      color:#0f172a;
    }

    .help-text{
      font-size: 12px;
      color:#64748b;
      margin-top: 6px;
    }

    .avatar-box{
      background: #ffffff;
      border-radius: 16px;
      border: 1px solid rgba(2,132,199,.12);
      padding: 18px;
      box-shadow: 0 12px 24px rgba(15,23,42,.08);
      text-align: center;
    }

    .avatar-box img{
      width: 120px;
      height: 120px;
      border-radius: 999px;
      object-fit: cover;
      border: 3px solid rgba(37,99,235,.35);
      background: #fff;
    }

    .btn-primary-solid{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding: 10px 20px;
      border-radius: 10px;
      border: none;
      font-weight: 700;
      background: #2563eb;
      color: #fff;
      box-shadow: 0 10px 18px rgba(37,99,235,.25);
    }
    .btn-primary-solid:hover{
      background:#1d4ed8;
      color:#fff;
    }

    .btn-soft{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding: 9px 14px;
      border-radius: 10px;
      border: 1px solid rgba(2,132,199,.18);
      background:#ffffff;
      font-weight:700;
      color:#0f172a;
    }
    .btn-soft:hover{ background:#f8fafc; }

    .is-readonly{
      background:#f1f5f9 !important;
      cursor:not-allowed;
    }

    /* Map */
    .map-wrap{
      border-radius: 14px;
      overflow: hidden;
      border: 1px solid rgba(2,132,199,.18);
      box-shadow: 0 10px 20px rgba(15,23,42,.06);
      background: #fff;
      margin-top: 12px;
    }
    #leafletMap{
      width: 100%;
      height: 280px;
    }
  </style>
@endpush

@section('content')
<div class="account-bg">
  <div class="container">
    <div class="row">
      <div class="col-md-12">

        <div class="page-title-center">
          <h2>Akun Saya</h2>
          <p>Kelola informasi akun Anda untuk keamanan & kenyamanan.</p>
        </div>

        @if(session('ok'))
          <div class="alert alert-success">
            <i class="fa fa-check-circle"></i> {{ session('ok') }}
          </div>
        @endif

        @if($errors->any())
          <div class="alert alert-danger">
            <strong>Periksa kembali input:</strong>
            <ul style="margin:8px 0 0 18px;">
              @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="account-card">
          <form method="POST" action="{{ route('portal.account.update') }}">
            @csrf
            @method('PUT')

            <div class="row">

              {{-- LEFT: FORM --}}
              <div class="col-md-7">

                {{-- ID Pelanggan (readonly) --}}
                <div class="form-group">
                  <label class="form-label">ID Pelanggan</label>
                  <input type="text"
                         class="form-control is-readonly"
                         value="{{ $user->no_pelanggan ?? $user->id }}"
                         readonly>
                  <div class="help-text">ID pelanggan tidak bisa diubah.</div>
                </div>

                {{-- Nama (readonly) --}}
                <div class="form-group">
                  <label class="form-label">Nama</label>
                  <input type="text"
                         class="form-control is-readonly"
                         value="{{ $user->name }}"
                         readonly>
                  <div class="help-text">Nama tidak bisa diubah.</div>
                </div>

                {{-- Email (editable) --}}
                <div class="form-group">
                  <label class="form-label">Email</label>
                  <input type="email"
                         name="email"
                         class="form-control"
                         value="{{ old('email', $user->email) }}"
                         required>
                </div>

                {{-- No Telepon (editable) --}}
                <div class="form-group">
                  <label class="form-label">Nomor Telepon</label>
                  <input type="text"
                         name="no_telepon"
                         class="form-control"
                         value="{{ old('no_telepon', $user->no_telepon) }}"
                         placeholder="08xxxxxxxxxx">
                </div>

                {{-- Password (optional) --}}
                <div class="form-group">
                  <label class="form-label">Password Baru</label>
                  <input type="password"
                         name="password"
                         class="form-control"
                         placeholder="Kosongkan jika tidak ingin mengubah">
                  <div class="help-text">
                    Password minimal 8 karakter. Kosongkan jika tidak ingin mengubah.
                  </div>
                </div>

                <div class="form-group">
                  <label class="form-label">Konfirmasi Password Baru</label>
                  <input type="password"
                         name="password_confirmation"
                         class="form-control"
                         placeholder="Ulangi password baru">
                </div>

                {{-- Alamat --}}
                <div class="form-group">
                  <label class="form-label">Alamat</label>
                  <textarea name="alamat"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat lengkap">{{ old('alamat', $user->alamat ?? '') }}</textarea>
                </div>

                {{-- Atur Lokasi --}}
                <div class="form-group">
                  <label class="form-label">Atur Lokasi</label>

                  <div class="row">
                    <div class="col-md-6">
                      <input type="text"
                             name="lat"
                             id="lat"
                             class="form-control"
                             value="{{ old('lat', $user->lat ?? '') }}"
                             placeholder="Latitude">
                    </div>
                    <div class="col-md-6">
                      <input type="text"
                             name="lng"
                             id="lng"
                             class="form-control"
                             value="{{ old('lng', $user->lng ?? '') }}"
                             placeholder="Longitude">
                    </div>
                  </div>

                  <div style="display:flex; gap:10px; align-items:center; margin-top:10px; flex-wrap:wrap;">
                    <button type="button" class="btn-soft" id="btnGeo">
                      <i class="fa fa-location-arrow"></i>&nbsp; Gunakan Lokasi Saat Ini
                    </button>
                    <button type="button" class="btn-soft" id="btnCenter">
                      <i class="fa fa-crosshairs"></i>&nbsp; Fokus ke Marker
                    </button>
                  </div>

                  <div class="map-wrap">
                    <div id="leafletMap"></div>
                  </div>

                  <div class="help-text">
                    Klik peta untuk mengisi koordinat. Marker akan mengikuti titik yang dipilih.
                  </div>
                </div>

                <div style="margin-top:18px; display:flex; justify-content:flex-end;">
                  <button type="submit" class="btn-primary-solid">
                    <i class="fa fa-save"></i>&nbsp; Simpan
                  </button>
                </div>

              </div>

              {{-- RIGHT: AVATAR BOX --}}
              <div class="col-md-5">
                <div class="avatar-box">
                  @php
  $avatarSrc = !empty($user->photo_path)
    ? asset('storage/'.$user->photo_path).'?v='.optional($user->updated_at)->timestamp
    : ($user->profile_photo_url ?? asset('portal/assets/img/avatar-default.png'));
@endphp

<img src="{{ $avatarSrc }}" alt="Avatar">

                  <div style="margin-top:12px; font-weight:800; font-size:18px;">
                    {{ $user->name }}
                  </div>
                  <div style="margin-top:4px; color:#64748b; font-weight:700;">
                    ID Pelanggan: {{ $user->no_pelanggan ?? $user->id }}
                  </div>

                  <div style="margin-top:16px;">
                    <a href="{{ route('portal.avatar') }}" class="btn-soft" style="text-decoration:none;">
                      <i class="fa fa-image"></i>&nbsp; Ubah Foto Profil
                    </a>
                  </div>
                </div>
              </div>

            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  {{-- Leaflet JS (kalau di layout sudah ada, boleh hapus biar gak double) --}}
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
          integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <script>
    (function () {
      const latEl = document.getElementById('lat');
      const lngEl = document.getElementById('lng');
      const btnGeo = document.getElementById('btnGeo');
      const btnCenter = document.getElementById('btnCenter');

      // default center (Kalbar / Ketapang-ish) - aman sebagai fallback
      let lat = parseFloat(latEl.value) || -1.820000;
      let lng = parseFloat(lngEl.value) || 109.970000;

      const map = L.map('leafletMap', { zoomControl: true }).setView([lat, lng], 13);

      // Tile OSM (gratis)
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);

      const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

      function setLatLng(newLat, newLng, moveMap = true) {
        latEl.value = Number(newLat).toFixed(6);
        lngEl.value = Number(newLng).toFixed(6);
        marker.setLatLng([newLat, newLng]);
        if (moveMap) map.setView([newLat, newLng], map.getZoom());
      }

      // klik peta -> set koordinat
      map.on('click', function (e) {
        setLatLng(e.latlng.lat, e.latlng.lng, false);
      });

      // drag marker -> update input
      marker.on('dragend', function () {
        const p = marker.getLatLng();
        setLatLng(p.lat, p.lng, false);
      });

      // jika user mengetik manual -> pindahkan marker
      function syncFromInputs() {
        const a = parseFloat(latEl.value);
        const b = parseFloat(lngEl.value);
        if (!isNaN(a) && !isNaN(b)) {
          marker.setLatLng([a, b]);
        }
      }
      latEl.addEventListener('input', syncFromInputs);
      lngEl.addEventListener('input', syncFromInputs);

      // Lokasi saat ini
      btnGeo.addEventListener('click', function () {
        if (!navigator.geolocation) {
          alert('Browser tidak mendukung geolocation.');
          return;
        }
        navigator.geolocation.getCurrentPosition(function (pos) {
          setLatLng(pos.coords.latitude, pos.coords.longitude, true);
          map.setZoom(16);
        }, function (err) {
          alert('Gagal mengambil lokasi: ' + (err.message || 'Unknown error'));
        }, { enableHighAccuracy: true, timeout: 10000 });
      });

      // Fokus ke marker
      btnCenter.addEventListener('click', function () {
        const p = marker.getLatLng();
        map.setView([p.lat, p.lng], 16);
      });
    })();
  </script>
@endpush
