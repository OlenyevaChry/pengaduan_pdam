{{-- resources/views/pengaduan/form.blade.php --}}
<div class="card">
  <div class="card-body">
    <form method="POST" enctype="multipart/form-data"
      action="{{ isset($pengaduan) ? route('pengaduan.update', $pengaduan) : route('pengaduan.store') }}">
      @csrf
      @isset($pengaduan) @method('PUT') @endisset

      <div class="form-group">
        <label>Nama Pelanggan</label>
        <input name="nama_pelanggan" class="form-control"
          value="{{ old('nama_pelanggan', $pengaduan->nama_pelanggan ?? auth()->user()->name) }}" required>
      </div>

      <div class="form-group">
        <label>No Pelanggan</label>
        <input name="no_pelanggan" class="form-control"
          value="{{ old('no_pelanggan', $pengaduan->no_pelanggan ?? '') }}">
      </div>

      <div class="form-group">
        <label>No Telepon</label>
        <input name="no_telepon" class="form-control"
          value="{{ old('no_telepon', $pengaduan->no_telepon ?? '') }}">
      </div>

      {{-- ================= Alamat + Koordinat (peta + tombol "Lokasi saya") ================= --}}
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat',$pengaduan->alamat ?? '') }}</textarea>
        </div>
        <div class="form-group col-md-3">
          <label>Latitude</label>
          <input name="lat" id="lat" class="form-control" value="{{ old('lat',$pengaduan->lat ?? '') }}" readonly>
        </div>
        <div class="form-group col-md-3">
          <label>Longitude</label>
          <input name="lng" id="lng" class="form-control" value="{{ old('lng',$pengaduan->lng ?? '') }}" readonly>
        </div>
      </div>

      <div class="mb-3 position-relative">
        <div id="map" style="height: 320px; border-radius: 8px;"></div>
        <button type="button" id="btn-geolocate"
                class="btn btn-sm btn-primary"
                style="position:absolute; right:12px; top:12px; z-index:1000;">
          <i class="fas fa-location-arrow"></i> Lokasi saya
        </button>
        <small class="text-muted d-block mt-1">
          Klik peta untuk memilih titik, atau tekan “Lokasi saya”.
        </small>
      </div>
      {{-- ================= /Alamat + Koordinat ================= --}}

      <div class="form-group">
        <label>Spesifikasi Keluhan</label>
        <select name="kategori" class="form-control" required>
          @foreach(['air_mati' => 'Air Mati', 'pipa_bocor' => 'Pipa Bocor', 'meteran_rusak' => 'Meteran Rusak', 'tagihan' => 'Tagihan', 'lainnya' => 'Lainnya'] as $k => $v)
            <option value="{{ $k }}" @selected(old('kategori', $pengaduan->kategori ?? '') == $k)>{{ $v }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Deskripsi Keluhan</label>
        <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $pengaduan->deskripsi ?? '') }}</textarea>
      </div>

      {{-- 🔹 Foto bukti pelanggan (maks 3 foto) --}}
      <div class="form-group">
        <label>Foto Bukti (maks 3)</label>
        <input type="file" name="foto_bukti[]" class="form-control-file" multiple accept="image/*">
        <small class="text-muted">Pilih sampai 3 foto.</small>

        {{-- tampilkan foto pelanggan yang sudah diupload --}}
        @if(isset($pengaduan) && method_exists($pengaduan,'photosPelanggan') && $pengaduan->photosPelanggan->count())
          <div class="mt-2">
            @foreach($pengaduan->photosPelanggan as $foto)
              <img src="{{ asset('storage/'.$foto->path) }}" width="120" class="mr-2 mb-2 img-thumbnail">
            @endforeach
          </div>
        @endif
      </div>

      {{-- 🔹 BAGIAN UNTUK ADMIN & SUPER ADMIN --}}
      @role('Admin|Super Admin')
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Status</label>
          <select name="status" class="form-control">
            @foreach(['diajukan', 'diverifikasi', 'ditugaskan', 'dikerjakan', 'selesai', 'ditolak', 'ditunda'] as $s)
              <option value="{{ $s }}" @selected(old('status', $pengaduan->status ?? 'diajukan') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group col-md-6">
          <label>Tugaskan ke Trandis</label>
          <select name="petugas_id" class="form-control">
            <option value="">-- Belum ditugaskan --</option>
            @foreach(\App\Models\User::role('Trandis')->get() as $u)
              <option value="{{ $u->id }}" @selected(old('petugas_id', $pengaduan->petugas_id ?? '') == $u->id)>{{ $u->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      @endrole

      {{-- 🔹 BAGIAN UNTUK TRANDIS --}}
      @role('Trandis')
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Status Pekerjaan</label>
          <select name="status" class="form-control">
            @foreach(['ditugaskan', 'dikerjakan', 'selesai', 'ditunda'] as $s)
              <option value="{{ $s }}" @selected(old('status', $pengaduan->status ?? '') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group col-md-6">
          <label>ETA Berangkat</label>
          <input type="datetime-local" name="eta_berangkat" class="form-control"
            value="{{ old('eta_berangkat', optional($pengaduan->eta_berangkat)->format('Y-m-d\TH:i')) }}">
          <small class="text-muted">Maks 24 jam dari sekarang.</small>
        </div>
      </div>

      <div class="form-group">
        <label>Alasan Penundaan (jika status ditunda)</label>
        <textarea name="alasan_penundaan" class="form-control">{{ old('alasan_penundaan', $pengaduan->alasan_penundaan ?? '') }}</textarea>
      </div>

      {{-- 🔹 Upload foto SEBELUM & SESUDAH (khusus Trandis) --}}
      <div class="form-group">
        <label>Foto SEBELUM dikerjakan</label>
        <input type="file" name="foto_sebelum[]" class="form-control-file" multiple accept="image/*">
        <small class="text-muted">Pilih foto kondisi sebelum pekerjaan (maks 3).</small>

        @if(isset($pengaduan) && method_exists($pengaduan,'photosSebelum') && $pengaduan->photosSebelum->count())
          <div class="mt-2">
            @foreach($pengaduan->photosSebelum as $f)
              <img src="{{ asset('storage/'.$f->path) }}" width="120" class="mr-2 mb-2 img-thumbnail">
            @endforeach
          </div>
        @endif
      </div>

      <div class="form-group">
        <label>Foto SESUDAH dikerjakan</label>
        <input type="file" name="foto_sesudah[]" class="form-control-file" multiple accept="image/*">
        <small class="text-muted">Pilih foto kondisi sesudah pekerjaan (maks 3).</small>

        @if(isset($pengaduan) && method_exists($pengaduan,'photosSesudah') && $pengaduan->photosSesudah->count())
          <div class="mt-2">
            @foreach($pengaduan->photosSesudah as $f)
              <img src="{{ asset('storage/'.$f->path) }}" width="120" class="mr-2 mb-2 img-thumbnail">
            @endforeach
          </div>
        @endif
      </div>
      @endrole

      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

{{-- ================= Leaflet Styles & Scripts ================= --}}
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function(){
  const map = L.map('map').setView([-0.02,109.33],13); // posisi default (misal Pontianak)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);
  let marker;

  function setMarker(lat,lng){
    if(marker) map.removeLayer(marker);
    marker = L.marker([lat,lng],{draggable:true}).addTo(map);
    marker.on('dragend',e=>{
      const {lat,lng}=e.target.getLatLng();
      updateInputs(lat,lng);
    });
    updateInputs(lat,lng);
  }

  function updateInputs(lat,lng){
    document.querySelector('[name=lat]').value = lat.toFixed(7);
    document.querySelector('[name=lng]').value = lng.toFixed(7);
  }

  // klik peta → set marker
  map.on('click',e=>setMarker(e.latlng.lat,e.latlng.lng));

  // tombol "Lokasi saya"
  const btn = document.getElementById('btn-geolocate');
  btn.addEventListener('click',()=>{
    if(!navigator.geolocation) return alert('Browser tidak mendukung geolokasi.');
    navigator.geolocation.getCurrentPosition(pos=>{
      const {latitude:lat,longitude:lng}=pos.coords;
      map.setView([lat,lng],17);
      setMarker(lat,lng);
    },err=>alert('Gagal mendapatkan lokasi: '+err.message));
  });

  // otomatis deteksi lokasi saat form pertama kali dibuka (mode buat)
  @if(!isset($pengaduan) || !$pengaduan->lat || !$pengaduan->lng)
    if(navigator.geolocation){
      navigator.geolocation.getCurrentPosition(pos=>{
        const {latitude:lat,longitude:lng}=pos.coords;
        map.setView([lat,lng],17);
        setMarker(lat,lng);
      });
    }
  @endif

  // tampilkan titik lama (mode edit)
  @if(old('lat',$pengaduan->lat ?? false) && old('lng',$pengaduan->lng ?? false))
    setMarker({{ old('lat',$pengaduan->lat) }}, {{ old('lng',$pengaduan->lng) }});
    map.setView([{{ old('lat',$pengaduan->lat) }}, {{ old('lng',$pengaduan->lng) }}], 17);
  @endif
})();
</script>
@endpush
