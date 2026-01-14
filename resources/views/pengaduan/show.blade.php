{{-- resources/views/pengaduan/show.blade.php --}}
@extends('layouts.adminlte')
@section('page', 'Detail Pengaduan')

@push('styles')
  {{-- Leaflet --}}
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    /* === Tampilan Detail Pengaduan === */
    .card-title-compact{ font-size: 1rem; margin-bottom:.25rem }
    .map-preview {
      width: 100%;
      height: 280px;
      border-radius: .5rem;
      overflow: hidden;
      border: 1px solid #e5e7eb;
    }
    .map-tools { display:flex; gap:.5rem; margin-top:.5rem }
    .badge-status { font-weight:600 }
    .thumb-bukti { width:110px; height:110px; object-fit:cover; border-radius:.4rem; border:1px solid #eee; }
  </style>
@endpush

@section('content')
@php
  // alias singkat
  $p = $pengaduan;

  $hasLatLng   = filled($p->lat) && filled($p->lng);
  $statusLower = strtolower($p->status ?? '');
  $me          = auth()->user();
  $isAdmin     = $me->hasRole('Admin'); // ✅ hanya Admin
  $isTrandis   = $me->hasRole('Trandis');

  // === FEEDBACK (opsional) ===
  $isOwner = $me?->id === $p->pelanggan_id;
  $existingFeedback = $me && $isOwner ? $p->feedbackFrom($me->id) : null;

  // Ambil waktu "mulai dikerjakan" & "selesai" dari LOG status
  $logDikerjakan = optional($p->logs->firstWhere('ke_status','dikerjakan'))?->created_at;
  $logSelesai    = optional($p->logs->firstWhere('ke_status','selesai'))?->created_at;

  // Label kategori dari kategori_kode
  $kategoriLabel = $p->kategori_kode
      ? str_replace('_',' ', ucfirst($p->kategori_kode))
      : '-';

  // List trandis untuk panel Admin
  $trandis = isset($trandis) ? $trandis : \App\Models\User::role('Trandis')->get();

  // 🎨 Warna status (sama seperti di index)
  $STATUS_COLORS = [
    'baru'         => '#18d4f5ff',
    'diterima'     => '#ffae00ff',
    'diproses'     => '#e100ffff',
    'dikerjakan'   => '#0059ffff',
    'ditunda'      => '#6b7280',
    'selesai'      => '#32CD32',
    'ditolak'      => '#ef4444',
  ];

  $statusColor = $STATUS_COLORS[$statusLower] ?? '#6b7280';
  $statusLabel = $p->status_label ?? ucfirst($statusLower ?: '-');

  // Opsi status untuk form Admin & Trandis (alur baru)
  $ADMIN_STATUS_OPTIONS = [
      'diterima' => 'Diterima',
      'ditolak'  => 'Ditolak',
  ];

  $TRANDIS_STATUS_OPTIONS = [
      'diproses'   => 'Diproses',
      'dikerjakan' => 'Dikerjakan',
      'ditunda'    => 'Ditunda',
      'selesai'    => 'Selesai',
  ];
@endphp

<div class="row">
  {{-- ====================== KIRI: DETAIL ====================== --}}
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <dl class="row mb-0">

          {{-- Nomor tiket (WAJIB) --}}
          <dt class="col-sm-4">Nomor Tiket</dt>
          <dd class="col-sm-8">{{ $p->nomor_tiket ?? '-' }}</dd>

          {{-- (Opsional) tampilkan ID internal juga --}}
          <dt class="col-sm-4">ID</dt>
          <dd class="col-sm-8">#{{ $p->id }}</dd>

          {{-- Tanggal/Jam pengaduan --}}
          <dt class="col-sm-4">Tgl/Jam Pengaduan</dt>
          <dd class="col-sm-8">
            {{ $p->waktu_pengaduan?->format('d/m/Y H:i') ?? $p->created_at?->format('d/m/Y H:i') ?? '-' }}
          </dd>

          {{-- Nama pengadu --}}
          <dt class="col-sm-4">Nama Pengadu</dt>
          <dd class="col-sm-8">
            {{ $p->nama_pelanggan ?? '-' }}
            @if($p->pelanggan_id)
              <span class="text-muted">(ID User: {{ $p->pelanggan_id }})</span>
            @endif
          </dd>

          {{-- Nomor pelanggan --}}
          <dt class="col-sm-4">Nomor Pelanggan</dt>
          <dd class="col-sm-8">{{ $p->no_pelanggan ?? '-' }}</dd>

          {{-- Nomor telepon --}}
          <dt class="col-sm-4">Nomor Telepon</dt>
          <dd class="col-sm-8">{{ $p->no_telepon ?? '-' }}</dd>

          {{-- Alamat --}}
          <dt class="col-sm-4">Alamat</dt>
          <dd class="col-sm-8">{{ $p->alamat ?? '-' }}</dd>

          {{-- Koordinat --}}
          <dt class="col-sm-4">Koordinat</dt>
          <dd class="col-sm-8">
            @if($hasLatLng) {{ $p->lat }}, {{ $p->lng }} @else <span class="text-muted">-</span> @endif
          </dd>

          {{-- Kategori (pakai kategori_kode) --}}
          <dt class="col-sm-4">Kategori</dt>
          <dd class="col-sm-8">{{ $kategoriLabel }}</dd>

          {{-- Deskripsi --}}
          <dt class="col-sm-4">Deskripsi</dt>
          <dd class="col-sm-8">{{ $p->deskripsi ?? '-' }}</dd>

          {{-- ====================== FOTO MASALAH ====================== --}}
          <dt class="col-sm-4">Foto Masalah</dt>
          <dd class="col-sm-8">
            @php $adaRelasi = $p->photosPelanggan()->exists(); @endphp
            @if($adaRelasi)
              @foreach($p->photosPelanggan as $ph)
                <a href="{{ asset('storage/'.$ph->path) }}" target="_blank">
                  <img src="{{ asset('storage/'.$ph->path) }}" class="thumb-bukti mr-1 mb-1" alt="Bukti">
                </a>
              @endforeach
            @elseif($p->foto_bukti)
              {{-- fallback ke kolom lama kalau ada --}}
              <a href="{{ asset('storage/'.$p->foto_bukti) }}" target="_blank">
                <img src="{{ asset('storage/'.$p->foto_bukti) }}" class="thumb-bukti" alt="Bukti">
              </a>
            @else
              <span class="text-muted">-</span>
            @endif
          </dd>

          {{-- ====================== FOTO SEBELUM / SESUDAH ====================== --}}
          <dt class="col-sm-4">Foto sebelum dikerjakan</dt>
          <dd class="col-sm-8">
            @forelse($p->photosSebelum as $ph)
              <a href="{{ asset('storage/'.$ph->path) }}" target="_blank">
                <img src="{{ asset('storage/'.$ph->path) }}" class="thumb-bukti mr-1 mb-1" alt="Foto Sebelum">
              </a>
            @empty
              <span class="text-muted">-</span>
            @endforelse
          </dd>

          <dt class="col-sm-4">Foto sesudah dikerjakan</dt>
          <dd class="col-sm-8">
            @forelse($p->photosSesudah as $ph)
              <a href="{{ asset('storage/'.$ph->path) }}" target="_blank">
                <img src="{{ asset('storage/'.$ph->path) }}" class="thumb-bukti mr-1 mb-1" alt="Foto Sesudah">
              </a>
            @empty
              <span class="text-muted">-</span>
            @endforelse
          </dd>

          {{-- ====================== PETUGAS & WAKTU KERJA ====================== --}}
          <dt class="col-sm-4">Petugas</dt>
          <dd class="col-sm-8">{{ $p->petugas->name ?? '-' }}</dd>

          <dt class="col-sm-4">Estimasi Kedatangan Petugas</dt>
          <dd class="col-sm-8">{{ $p->eta_berangkat?->format('d/m/Y H:i') ?? '-' }}</dd>

          <dt class="col-sm-4">Mulai Dikerjakan</dt>
          <dd class="col-sm-8">{{ $logDikerjakan?->format('d/m/Y H:i') ?? '-' }}</dd>

          <dt class="col-sm-4">Selesai Dikerjakan</dt>
          <dd class="col-sm-8">{{ $logSelesai?->format('d/m/Y H:i') ?? '-' }}</dd>

          {{-- ====================== STATUS & ALASAN ====================== --}}
          <dt class="col-sm-4">Status Pengaduan</dt>
          <dd class="col-sm-8">
            <span
              class="badge-status"
              style="
                display:inline-block;
                padding: .25rem .6rem;
                border-radius:999px;
                background-color: {{ $statusColor }};
                color:#ffffff;
                font-size:.8rem;
              ">
              {{ $statusLabel }}
            </span>
          </dd>

          @if($statusLower === 'ditunda')
            <dt class="col-sm-4">Alasan Tertunda</dt>
            <dd class="col-sm-8">{{ $p->alasan_penundaan ?? '-' }}</dd>
          @endif
        </dl>
      </div>
    </div>

    {{-- ====================== FEEDBACK PELANGGAN (opsional) ====================== --}}
    @if($p->status === 'selesai' && $me && $me->hasRole('Pelanggan') && $isOwner)
      <div class="card mt-3">
        <div class="card-header"><strong>Berikan Feedback</strong></div>
        <div class="card-body">
          @if($existingFeedback)
            <div class="mb-2">
              @for($i=1;$i<=5;$i++)
                <i class="fas fa-star" style="color:{{ $i <= $existingFeedback->rating ? '#EAB308' : '#cbd5e1' }}"></i>
              @endfor
            </div>
            <div class="text-muted">
              Terima kasih, kamu sudah memberi feedback pada {{ $existingFeedback->created_at->format('d/m/Y H:i') }}.
            </div>
            @if($existingFeedback->komentar ?? $existingFeedback->message ?? null)
              <div class="mt-2"><em>"{{ $existingFeedback->komentar ?? $existingFeedback->message }}"</em></div>
            @endif
          @else
            <form method="POST" action="{{ route('feedback.store', $p) }}">
              @csrf
              <div class="form-group">
                <label>Rating</label>
                <div id="starWrap" class="mb-2" style="font-size:1.5rem; cursor:pointer">
                  @for($i=1;$i<=5;$i++)
                    <i class="far fa-star star" data-value="{{ $i }}"></i>
                  @endfor
                </div>
                <input type="hidden" name="rating" id="rating" required>
                @error('rating') <div class="text-danger small">{{ $message }}</div> @enderror
              </div>
              <div class="form-group">
                <label>Masukan / Kritik / Saran (opsional)</label>
                <textarea name="message" class="form-control" rows="3" placeholder="Tulis pesan Anda..."></textarea>
              </div>
              <button class="btn btn-primary">Kirim Feedback</button>
            </form>
          @endif
        </div>
      </div>
    @endif
    {{-- ====================== /FEEDBACK ====================== --}}
  </div>

  {{-- ====================== KANAN: MAP Preview + Panel Aksi + Timeline ====================== --}}
  <div class="col-md-4">

    {{-- MAP PREVIEW --}}
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <h6 class="card-title-compact mb-2">Lokasi Pengaduan</h6>
          <span class="text-muted small">{{ $hasLatLng ? '' : 'Koordinat belum ada' }}</span>
        </div>
        <div id="mapPreview" class="map-preview {{ $hasLatLng ? '' : 'bg-light' }}"></div>
        <div class="map-tools">
          <button class="btn btn-primary btn-sm" id="btnOpenMap" {{ $hasLatLng ? '' : 'disabled' }}>
            Lihat di Peta
          </button>
        </div>
      </div>
    </div>

    {{-- ====================== FORM ADMIN (status BARU → diterima/ditolak) ====================== --}}
    @if($isAdmin)
      <div class="card mb-3">
        <div class="card-header">Aksi Admin</div>
        <div class="card-body">
          <form action="{{ route('pengaduan.update-status', $pengaduan) }}" method="POST">
            @csrf

            <div class="form-group">
              <label>Status</label>
              <select name="status" class="form-control" id="admin-status">
                <option value="">-- Pilih Status --</option>
                @foreach($ADMIN_STATUS_OPTIONS as $value => $label)
                  <option value="{{ $value }}" {{ $pengaduan->status === $value ? 'selected' : '' }}>
                    {{ $label }}
                  </option>
                @endforeach
              </select>
              <small class="form-text text-muted">
                Hanya pengaduan <strong>BARU</strong> yang bisa diubah oleh Admin.
              </small>
            </div>

            <div class="form-group" id="field-petugas" style="display:none;">
              <label>Pilih Trandis</label>
              <select name="petugas_id" class="form-control">
                <option value="">-- Pilih Trandis --</option>
                @foreach($trandis as $petugas)
                  <option value="{{ $petugas->id }}" {{ $pengaduan->petugas_id == $petugas->id ? 'selected' : '' }}>
                    {{ $petugas->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group" id="field-alasan-tolak" style="display:none;">
              <label>Alasan Penolakan</label>
              <textarea name="alasan_tolak" class="form-control" rows="2">{{ old('alasan_tolak', $pengaduan->rejection_note ?? '') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
          </form>
        </div>
      </div>
    @endif

    {{-- ====================== FORM TRANDIS (diproses/dikerjakan/ditunda/selesai) ====================== --}}
    @if($isTrandis && $p->petugas_id === $me->id)
      <div class="card mb-3">
        <div class="card-header">Form Status Trandis</div>
        <div class="card-body">
          <form action="{{ route('pengaduan.update-status', $pengaduan) }}"
                method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
              <label>Status Pekerjaan</label>
              <select name="status" class="form-control" id="status-trandis">
                @foreach($TRANDIS_STATUS_OPTIONS as $value => $label)
                  <option value="{{ $value }}" {{ $p->status === $value ? 'selected' : '' }}>
                    {{ $label }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group" id="field-eta-trandis" style="display:none;">
              <label>ETA Petugas</label>
              <input type="datetime-local" name="eta_petugas" class="form-control"
                  value="{{ old('eta_petugas', optional($p->eta_berangkat)->format('Y-m-d\TH:i')) }}">
            </div>

            <div class="form-group" id="field-foto-sebelum" style="display:none;">
              <label>Foto Sebelum Dikerjakan</label>
              <input type="file" name="foto_sebelum" class="form-control-file">
            </div>

            <div class="form-group" id="field-foto-sesudah" style="display:none;">
              <label>Foto Sesudah Dikerjakan</label>
              <input type="file" name="foto_sesudah" class="form-control-file">
            </div>

            <div class="form-group" id="field-alasan-tunda-trandis" style="display:none;">
              <label>Alasan Penundaan</label>
              <textarea name="alasan_tunda" class="form-control" rows="2">{{ old('alasan_tunda', $p->alasan_penundaan) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
          </form>
        </div>
      </div>
    @endif

    {{-- TIMELINE --}}
    @include('pengaduan._timeline', ['pengaduan' => $p])
  </div>
</div>

{{-- ======================= MODAL MAP INTERAKTIF ======================= --}}
<div class="modal fade" id="modalMap" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Peta Lokasi</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-0">
        <div id="mapInteractive" style="width:100%; height:480px;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" id="btnRecenter" class="btn btn-outline-secondary">
          Cari Titik Awal
        </button>
        <button type="button" class="btn btn-primary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    (function(){
      const hasLatLng = @json($hasLatLng);
      const LAT = parseFloat(@json($p->lat));
      const LNG = parseFloat(@json($p->lng));

      // MAP PREVIEW
      if (hasLatLng) {
        const preview = L.map('mapPreview', {
          center: [LAT, LNG],
          zoom: 16,
          zoomControl: false,
          dragging: false,
          scrollWheelZoom: false,
          doubleClickZoom: false,
          boxZoom: false,
          keyboard: false,
          touchZoom: false
        });
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap'
        }).addTo(preview);
        L.marker([LAT, LNG]).addTo(preview);
        setTimeout(()=>preview.invalidateSize(), 200);
      }

      // MODAL MAP (opsional kalau mau dipakai)
      let modalMap = null, marker = null;
      function initModalMap(){
        if (modalMap) { setTimeout(()=>modalMap.invalidateSize(), 200); return; }
        modalMap = L.map('mapInteractive', { center: [LAT, LNG], zoom: 16 });
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19, attribution: '&copy; OpenStreetMap'
        }).addTo(modalMap);
        marker = L.marker([LAT, LNG], {draggable:false}).addTo(modalMap);
      }
      document.getElementById('btnOpenMap')?.addEventListener('click', function(){
        $('#modalMap').modal('show');
        setTimeout(initModalMap, 250);
      });
      document.getElementById('btnRecenter')?.addEventListener('click', function(){
        if (!modalMap) return;
        modalMap.setView([LAT, LNG], 16);
        if (marker) marker.setLatLng([LAT, LNG]);
      });
      $('#modalMap').on('shown.bs.modal', ()=> modalMap && modalMap.invalidateSize());
    })();
  </script>

  {{-- === Admin: show/hide field Petugas & Alasan Tolak === --}}
  <script>
    function toggleAdminFields() {
      var select = document.getElementById('admin-status');
      if (!select) return;

      var status = select.value;
      var fieldPetugas = document.getElementById('field-petugas');
      var fieldAlasan  = document.getElementById('field-alasan-tolak');

      if (fieldPetugas) {
        fieldPetugas.style.display = (status === 'diterima') ? 'block' : 'none';
      }
      if (fieldAlasan) {
        fieldAlasan.style.display = (status === 'ditolak') ? 'block' : 'none';
      }
    }

    document.addEventListener('DOMContentLoaded', function () {
      var selectStatus = document.getElementById('admin-status');
      if (selectStatus) {
        selectStatus.addEventListener('change', toggleAdminFields);
        toggleAdminFields();
      }
    });
  </script>

  {{-- === Trandis: show/hide ETA, foto, alasan tunda === --}}
  <script>
    function toggleTrandisFields() {
      var select = document.getElementById('status-trandis');
      if (!select) return;

      var status = select.value;

      document.getElementById('field-eta-trandis').style.display =
        (status === 'diproses' || status === 'ditunda') ? 'block' : 'none';

      document.getElementById('field-foto-sebelum').style.display =
        (status === 'dikerjakan') ? 'block' : 'none';

      document.getElementById('field-foto-sesudah').style.display =
        (status === 'selesai') ? 'block' : 'none';

      document.getElementById('field-alasan-tunda-trandis').style.display =
        (status === 'ditunda') ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
      var selectStatusTrandis = document.getElementById('status-trandis');
      if (selectStatusTrandis) {
        selectStatusTrandis.addEventListener('change', toggleTrandisFields);
        toggleTrandisFields();
      }
    });
  </script>
@endpush
