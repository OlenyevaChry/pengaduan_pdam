{{-- resources/views/pelanggan/print.blade.php --}}
<!doctype html>
<html>
<head>
  <meta charset="utf-8">

  {{-- ✅ format mirip rekap: pakai tanggal --}}
  <title>Daftar Pelanggan - {{ now()->format('Y-m-d') }}</title>

  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; font-size:12px; color:#111}
    h3{margin:0 0 10px}
    table{width:100%; border-collapse:collapse}
    th,td{border:1px solid #888; padding:6px; vertical-align:top}
    th{background:#f2f2f2; text-align:left}
    @media print{@page{size:A4 landscape; margin:12mm}}
  </style>
</head>

<body>
  <h3>Daftar Pelanggan</h3>

  <table>
    <thead>
      <tr>
        <th style="width:50px">No</th>
        <th style="width:200px">Nama</th>
        <th style="width:220px">Email</th>
        <th style="width:140px">No. Pelanggan</th>
        <th style="width:140px">No. Telepon</th>
        <th>Alamat</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $i => $p)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $p->name }}</td>
          <td>{{ $p->email }}</td>
          <td>{{ $p->no_pelanggan }}</td>
          <td>{{ $p->no_telepon }}</td>
          <td>{{ $p->alamat }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <script>
    // ✅ pastikan filename PDF ikut judul tab
    document.title = 'Daftar Pelanggan - {{ now()->format('Y-m-d') }}';
    setTimeout(() => window.print(), 300);
  </script>
</body>
</html>
