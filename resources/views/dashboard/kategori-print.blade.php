<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  {{-- ✅ DISAMAKAN DENGAN REKAP --}}
  <title>Komposisi Pengaduan per Kategori - {{ now()->format('Y-m-d') }}</title>

  <style>
    * { box-sizing: border-box; }

    html, body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      font-size: 12px;
      color: #111827;
    }

    .wrap { padding: 10mm; }

    h3 {
      margin: 0;
      text-align: center;
      font-size: 14px;
    }

    .meta {
      text-align: center;
      font-size: 11px;
      margin: 4px 0 10px;
      color: #374151;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }

    th, td {
      border: 1px solid #000;
      padding: 4px 6px;
      font-size: 11px;
    }

    th {
      background: #e5e7eb;
      text-align: center;
    }

    td:first-child { text-align: left; }
    td:last-child  { text-align: right; }

    @page {
      size: A4 portrait;
      margin: 10mm;
    }

    @media print {
      * {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      .wrap { padding: 0; }
      table { page-break-inside: avoid; }
    }
  </style>
</head>

<body>
  <div class="wrap">
    <h3>Komposisi Pengaduan per Kategori</h3>
    <div class="meta">
      Periode {{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}
    </div>

    <table>
      <thead>
        <tr>
          <th style="width:5%;">No</th>
          <th style="width:75%;">Kategori</th>
          <th style="width:20%;">Jumlah</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $i => $item)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $item['kategori'] }}</td>
            <td>{{ $item['jumlah'] }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="3" style="text-align:center;">Belum ada data</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <script>
    // ✅ pastikan nama file PDF konsisten walau tab lama
    document.title = 'Komposisi Pengaduan per Kategori - {{ now()->format('Y-m-d') }}';
    setTimeout(() => window.print(), 300);
  </script>
</body>
</html>
