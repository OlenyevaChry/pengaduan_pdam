<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Rekap Pengaduan 6 Bulan - {{ now()->format('Y-m-d') }}</title>

  <style>
    * { box-sizing: border-box; }
    body { font-family: Arial, sans-serif; font-size: 12px; color:#111827; margin:0; padding:0; }
    h3 { margin: 0 0 6px 0; text-align:center; font-size: 14px; }
    .meta { text-align:center; font-size:11px; margin-bottom:10px; }

    .wrap { padding: 10mm; }

    /* Chart dibuat “ngisi” halaman (A4 landscape) */
    .chart-wrap {
      width: 100%;
      height: 110mm;
      margin: 6px 0 10px 0;
    }

    canvas { width: 100% !important; height: 100% !important; }

    table { width:100%; border-collapse:collapse; margin-top: 6px; }
    th, td { border:1px solid #000; padding:4px 6px; font-size:11px; }
    th { background:#e5e7eb; text-align:left; }
    .text-right { text-align:right; }
    .text-center { text-align:center; }

    @media print {
      @page { size: A4 landscape; margin: 8mm; }
      .wrap { padding: 0; }
      table { page-break-inside: avoid; }
    }
  </style>
</head>

<body>
  <div class="wrap">
    <h3>Rekapitulasi Pengaduan (6 Bulan Terakhir)</h3>
    <div class="meta">Total, Diterima, Selesai, Ditolak</div>

    <div class="chart-wrap">
      <canvas id="pengaduanBar6BulanPrint"></canvas>
    </div>

    <table>
      <thead>
        <tr>
          <th style="width:5%;">No</th>
          <th style="width:25%;">Bulan</th>
          <th class="text-right">Total</th>
          <th class="text-right">Diterima</th>
          <th class="text-right">Selesai</th>
          <th class="text-right">Ditolak</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $i => $row)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $row['bulan'] }}</td>
            <td class="text-right">{{ $row['total'] }}</td>
            <td class="text-right">{{ $row['diterima'] }}</td>
            <td class="text-right">{{ $row['selesai'] }}</td>
            <td class="text-right">{{ $row['ditolak'] }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center">Belum ada data.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    window.addEventListener('load', function () {
      const labels   = @json($labels ?? []);
      const total    = @json($total ?? []);
      const diterima = @json($diterima ?? []);
      const selesai  = @json($selesai ?? []);
      const ditolak  = @json($ditolak ?? []);

      const canvas = document.getElementById('pengaduanBar6BulanPrint');
      let chart = null;

      if (canvas) {
        chart = new Chart(canvas.getContext('2d'), {
          type: 'bar',
          data: {
            labels,
            datasets: [
              { label: 'Total',    data: total,    backgroundColor: 'rgba(59,130,246,0.7)' },
              { label: 'Diterima', data: diterima, backgroundColor: 'rgba(249,115,22,0.7)' },
              { label: 'Selesai',  data: selesai,  backgroundColor: 'rgba(34,197,94,0.7)' },
              { label: 'Ditolak',  data: ditolak,  backgroundColor: 'rgba(239,68,68,0.7)' }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            plugins: { legend: { position: 'top' } },
            animation: { duration: 0 } // render cepat untuk print
          }
        });
      }

      function doPrint() {
        if (chart) {
          chart.resize();
          chart.update('none');
        }
        setTimeout(() => window.print(), 300);
      }

      // tunggu 2 frame supaya layout settle
      requestAnimationFrame(() => requestAnimationFrame(doPrint));
    });
  </script>
</body>
</html>
