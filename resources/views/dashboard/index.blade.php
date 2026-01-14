@extends('layouts.adminlte')
@section('page', 'Dashboard')

@push('styles')
<style>
  .table-compact td, .table-compact th { padding:.5rem .6rem; vertical-align: middle; }
  .empty-state { padding:1rem; border:1px dashed #cbd5e1; border-radius:.75rem; color:#64748b; background:#f8fafc }

  /* Badge status kecil rapi */
  .badge-status {
      display:inline-block;
      padding: .20rem .45rem;
      font-size: .70rem;
      font-weight: 700;
      border-radius: .5rem;
      color:#fff;
      white-space:nowrap;
      line-height: 1;
  }

  /* Spasi antar tombol di header card */
  .card-header .action-buttons .btn + .btn {
      margin-left: .35rem;
  }
</style>
@endpush

@section('content')

@php
  // 🎨 Mapping warna status (sesuai permintaanmu)
  $STATUS_COLORS = [
      'baru'         => '#3b82f6',
      'diajukan'     => '#3b82f6',
      'ditugaskan'   => '#2563eb',
      'diverifikasi' => '#0ea5e9',
      'diproses'     => '#eab308', // kuning proses
      'dikerjakan'   => '#f59e0b',
      'ditunda'      => '#6b7280',
      'selesai'      => '#10b981',
      'ditolak'      => '#ef4444',
  ];

  $labels = $chartLabels ?? [];
  $values = $chartData ?? [];
@endphp

{{-- =======================
  RINGKASAN STATISTIK
======================= --}}
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>{{ \App\Models\Pengaduan::count() }}</h3>
        <p>Total Pengaduan</p>
      </div>
      <div class="icon"><i class="fas fa-list"></i></div>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>{{ \App\Models\Pengaduan::where('status','diajukan')->count() }}</h3>
        <p>Menunggu Verifikasi</p>
      </div>
      <div class="icon"><i class="fas fa-hourglass-half"></i></div>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-primary">
      <div class="inner">
        <h3>{{ \App\Models\Pengaduan::where('status','dikerjakan')->count() }}</h3>
        <p>Sedang Dikerjakan</p>
      </div>
      <div class="icon"><i class="fas fa-tools"></i></div>
    </div>
  </div>
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>{{ \App\Models\Pengaduan::where('status','selesai')->count() }}</h3>
        <p>Selesai</p>
      </div>
      <div class="icon"><i class="fas fa-check"></i></div>
    </div>
  </div>
</div>

{{-- =======================
  PENGADUAN TERBARU + GRAFIK
======================= --}}
<div class="row">

  {{-- Donat Komposisi Kategori --}}
  <div class="col-xl-6 col-lg-7">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Komposisi Pengaduan per Kategori</h3>

        {{-- tombol di kanan header, mirip halaman Pelanggan --}}
        <div class="action-buttons">
          <button type="button" id="btnExportKategoriPdf" class="btn btn-default btn-sm">
            <i class="fa fa-print mr-1"></i> Cetak
          </button>
          <button type="button" id="btnExportKategoriExcel" class="btn btn-success btn-sm">
            <i class="fa fa-file-excel-o mr-1"></i> Export Excel
          </button>
          <button type="button" id="btnToggleKategoriView" class="btn btn-outline-primary btn-sm">
            Lihat semua kategori
          </button>
        </div>
      </div>

      <div class="card-body">

        {{-- Tombol Pilihan Bulan (6 bulan terakhir) --}}
        <div class="btn-group mb-2" role="group" id="bulanGroup">
          @foreach(range(0,5) as $m)
            @php $ts = now()->subMonths($m); @endphp
            <button type="button" class="btn btn-outline-primary btn-sm"
                    data-year="{{ $ts->year }}" data-month="{{ $ts->format('m') }}">
              {{ $ts->translatedFormat('F') }}
            </button>
          @endforeach
        </div>

        {{-- ========== VIEW 1: Donut + Top 10 kategori ========== --}}
        <div id="kategoriDonutView">
          <div class="row">
            <div class="col-md-7">
              <div style="min-height:260px;">
                <canvas id="kategoriDonut"></canvas>
              </div>
            </div>
            <div class="col-md-5 d-flex flex-column justify-content-center">
              <p class="mb-2 text-muted small">
                Menampilkan komposisi pengaduan berdasarkan kategori pada periode yang dipilih.
              </p>
              <h5 class="mb-1">10 kategori paling banyak diadukan</h5>
              <ul class="list-unstyled mb-0 small" id="topKategoriList"></ul>
            </div>
          </div>

          <p class="text-muted mt-3 mb-0" style="font-size: 12px;">
            Data menyesuaikan hak akses Anda (Scope visibilitas).
          </p>
        </div>

        {{-- ========== VIEW 2: List semua kategori (scroll) ========== --}}
        <div id="kategoriListView" style="display:none;">
          <div class="table-responsive" style="max-height:260px; overflow-y:auto;">
            <table class="table table-sm table-bordered mb-2">
              <thead class="thead-light">
                <tr>
                  <th style="width: 60%;">Kategori</th>
                  <th class="text-right">Jumlah Pengaduan</th>
                </tr>
              </thead>
              <tbody id="allKategoriTableBody">
                {{-- diisi lewat JS berdasarkan label & values yang sama --}}
              </tbody>
            </table>
          </div>

          <p class="text-muted mt-1 mb-0" style="font-size: 12px;">
            Data menyesuaikan hak akses Anda (Scope visibilitas).
          </p>
        </div>

      </div>
    </div>
  </div>

  {{-- Pengaduan Terbaru --}}
  <div class="col-xl-6 col-lg-5">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Pengaduan Terbaru</strong>
        <a href="{{ route('daftar.pengaduan') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
      </div>
      <div class="card-body p-0">
        @php $rows = $latest->take(5); @endphp
        <div class="table-responsive">
          <table class="table table-compact mb-0">
            <thead>
              <tr>
                <th>#ID</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kategori</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($rows as $p)
                @php
                  $statusKey   = strtolower($p->status ?? '');
                  $badgeColor  = $STATUS_COLORS[$statusKey] ?? '#ffae00ff';
                  $statusLabel = $p->status_label ?? ucfirst($statusKey ?: '-');
                @endphp
                <tr>
                  <td>#{{ $p->id }}</td>
                  <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                  <td>{{ $p->nama_pelanggan ?: '—' }}</td>
                  <td>{{ ucwords(str_replace('_',' ', $p->kategori)) }}</td>
                  <td>
                    <span class="badge-status" style="background-color: {{ $badgeColor }}">
                      {{ $statusLabel }}
                    </span>
                  </td>
                  <td class="text-right">
                    <div class="btn-group">
                      <a href="{{ route('pengaduan.show', $p) }}" class="btn btn-sm btn-secondary">Detail</a>
                      @can('update', $p)
                      @endcan
                    </div>
                  </td>
                  </td>
                </tr>
              @endforeach
              @for($i = $rows->count(); $i < 5; $i++)
                <tr><td colspan="6" class="text-muted text-center">—</td></tr>
              @endfor
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

{{-- =======================
  REKAP 6 BULAN (DIREKTUR)
======================= --}}
@if(auth()->user() && auth()->user()->hasRole('Direktur'))
  <div class="row mt-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Rekapitulasi Pengaduan (6 Bulan Terakhir)</strong>

          {{-- ✅ HAPUS teks kecil, ganti tombol (style sama kayak card donat) --}}
          <div class="action-buttons">
            <button type="button" id="btnExportRekapPdf" class="btn btn-default btn-sm mr-2">
              <i class="fa fa-print mr-1"></i> Cetak
            </button>

            <button type="button" id="btnExportRekapExcel" class="btn btn-success btn-sm">
              <i class="fa fa-file-excel-o mr-1"></i> Export Excel
            </button>
          </div>
        </div>

        <div class="card-body">
          <div style="min-height: 320px;">
            <canvas id="pengaduanBar6Bulan"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>
@endif

@endsection

@push('scripts')
  {{-- Chart.js CDN --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <script>
    let kategoriChart = null;

    // Palet warna sederhana
    function generateColors(count) {
      const palette = [
        '#1D4ED8', '#3B82F6', '#0EA5E9', '#22C55E', '#F97316',
        '#E11D48', '#8B5CF6', '#6366F1', '#14B8A6', '#F59E0B',
        '#EF4444', '#6B7280'
      ];
      const colors = [];
      for (let i = 0; i < count; i++) {
        colors.push(palette[i % palette.length]);
      }
      return colors;
    }

    function renderKategoriChart(labels, values) {
      const ctx = document.getElementById('kategoriDonut');
      if (!ctx) return;

      const colors = generateColors(labels.length);

      if (!kategoriChart) {
        kategoriChart = new Chart(ctx, {
          type: 'doughnut',
          data: {
            labels: labels,
            datasets: [{
              data: values,
              backgroundColor: colors
            }]
          },
          options: {
            plugins: {
              legend: { display: false }
            },
            cutout: '60%',
            maintainAspectRatio: false
          }
        });
      } else {
        kategoriChart.data.labels = labels;
        kategoriChart.data.datasets[0].data = values;
        kategoriChart.data.datasets[0].backgroundColor = colors;
        kategoriChart.update();
      }

      const pairs = labels.map((label, i) => ({
        label: label,
        value: Number(values[i] || 0)
      })).sort((a, b) => b.value - a.value);

      const top10 = pairs.slice(0, 10);
      const topListEl = document.getElementById('topKategoriList');

      if (topListEl) {
        topListEl.innerHTML = '';
        if (!top10.length) {
          topListEl.innerHTML = '<li class="text-muted">Belum ada data pada periode ini.</li>';
        } else {
          top10.forEach((item, idx) => {
            const li = document.createElement('li');
            li.innerHTML = `<span class="me-1">${idx + 1}.</span> ${item.label} — <strong>${item.value}</strong> pengaduan`;
            topListEl.appendChild(li);
          });
        }
      }

      const tableBody = document.getElementById('allKategoriTableBody');
      if (tableBody) {
        tableBody.innerHTML = '';
        if (!pairs.length) {
          const tr = document.createElement('tr');
          const td = document.createElement('td');
          td.colSpan = 2;
          td.className = 'text-center text-muted';
          td.textContent = 'Belum ada data pada periode ini.';
          tr.appendChild(td);
          tableBody.appendChild(tr);
        } else {
          pairs.forEach(item => {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${item.label}</td><td class="text-right">${item.value}</td>`;
            tableBody.appendChild(tr);
          });
        }
      }
    }

    async function loadDonut(y, m) {
      try {
        const res = await fetch(`{{ route('dashboard.donut') }}?y=${y}&m=${m}`);
        const data = await res.json();
        renderKategoriChart(data.labels || [], data.values || []);
      } catch (e) {
        console.error('Gagal memuat data donat kategori:', e);
      }
    }

    function getCurrentYearMonth() {
      const activeBtn = document.querySelector('#bulanGroup button.active');
      if (activeBtn) {
        return {
          year: activeBtn.dataset.year,
          month: activeBtn.dataset.month
        };
      }
      return {
        year: '{{ now()->year }}',
        month: '{{ now()->format('m') }}'
      };
    }

    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('#bulanGroup button').forEach(btn => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('#bulanGroup button').forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          loadDonut(btn.dataset.year, btn.dataset.month);
        });
      });

      const currentYear  = '{{ now()->year }}';
      const currentMonth = '{{ now()->format('m') }}';
      const currentBtn = Array.from(document.querySelectorAll('#bulanGroup button'))
        .find(b => b.dataset.year === currentYear && b.dataset.month === currentMonth);
      if (currentBtn) currentBtn.classList.add('active');

      loadDonut(currentYear, currentMonth);

      const toggleBtn = document.getElementById('btnToggleKategoriView');
      const donutView = document.getElementById('kategoriDonutView');
      const listView  = document.getElementById('kategoriListView');

      if (toggleBtn && donutView && listView) {
        toggleBtn.addEventListener('click', () => {
          const showingList = listView.style.display === 'block';
          if (showingList) {
            listView.style.display  = 'none';
            donutView.style.display = 'block';
            toggleBtn.textContent   = 'Lihat semua kategori';
          } else {
            donutView.style.display = 'none';
            listView.style.display  = 'block';
            toggleBtn.textContent   = 'Lihat grafik & top 10';
          }
        });
      }

      const exportPdfBase   = @json(route('dashboard.kategori.print'));
      const exportExcelBase = @json(route('dashboard.kategori.export'));

      const btnPdf   = document.getElementById('btnExportKategoriPdf');
      const btnExcel = document.getElementById('btnExportKategoriExcel');

      if (btnPdf) {
        btnPdf.addEventListener('click', () => {
          const { year, month } = getCurrentYearMonth();
          window.open(`${exportPdfBase}?y=${year}&m=${month}`, '_blank');
        });
      }

      if (btnExcel) {
        btnExcel.addEventListener('click', () => {
          const { year, month } = getCurrentYearMonth();
          window.location.href = `${exportExcelBase}?y=${year}&m=${month}`;
        });
      }

      // ===== Rekap 6 bulan (khusus Direktur) =====
      const barCanvas = document.getElementById('pengaduanBar6Bulan');
      if (barCanvas) {
        const barLabels   = @json($barLabels ?? []);
        const barTotal    = @json($barTotal ?? []);
        const barDiterima = @json($barDiterima ?? []);
        const barSelesai  = @json($barSelesai ?? []);
        const barDitolak  = @json($barDitolak ?? []);

        const n = barLabels.length;
        const safe = (arr) => (Array.isArray(arr) ? arr.slice(0, n) : []);

        new Chart(barCanvas.getContext('2d'), {
          type: 'bar',
          data: {
            labels: barLabels,
            datasets: [
              { label: 'Total',    data: safe(barTotal),    backgroundColor: 'rgba(59,130,246,0.7)' },
              { label: 'Diterima', data: safe(barDiterima), backgroundColor: 'rgba(249,115,22,0.7)' },
              { label: 'Selesai',  data: safe(barSelesai),  backgroundColor: 'rgba(34,197,94,0.7)' },
              { label: 'Ditolak',  data: safe(barDitolak),  backgroundColor: 'rgba(239,68,68,0.7)' }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              y: { beginAtZero: true, ticks: { precision: 0 } }
            },
            plugins: {
              legend: { position: 'top' },
              tooltip: { mode: 'index', intersect: false }
            }
          }
        });
      }

      // ✅ Tombol CETAK & EXPORT untuk Rekap 6 bulan
      const rekapPrintUrl  = @json(route('dashboard.rekap6bulan.print'));
      const rekapExcelUrl  = @json(route('dashboard.rekap6bulan.export'));

      const btnRekapPdf   = document.getElementById('btnExportRekapPdf');
      const btnRekapExcel = document.getElementById('btnExportRekapExcel');

      if (btnRekapPdf) {
        btnRekapPdf.addEventListener('click', () => {
          window.open(rekapPrintUrl, '_blank');
        });
      }

      if (btnRekapExcel) {
        btnRekapExcel.addEventListener('click', () => {
          window.location.href = rekapExcelUrl;
        });
      }
    });
  </script>
@endpush
