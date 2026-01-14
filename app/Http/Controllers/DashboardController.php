<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Pengaduan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KategoriPengaduanExport;
use App\Exports\RekapPengaduan6BulanExport;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman Dashboard.
     * - Data dibatasi oleh scope visibleFor($user)
     * - Menampilkan 5 pengaduan terbaru
     * - Menyusun data komposisi kategori untuk chart donut (berdasar kategori_kode)
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Query dasar sesuai scope visibilitas
        $base = Pengaduan::query()->visibleFor($user);

        // 🔹 Pengaduan terbaru (5 item)
        $latest = (clone $base)
            ->with(['petugas'])
            ->latest('id')
            ->limit(5)
            ->get();

        // 🔹 Komposisi per kategori_kode (semua periode)
        // Urutan & label ambil dari config/pengaduan_kategori.php
        $catConfig = config('pengaduan_kategori', []);
        $allCodes  = array_keys($catConfig);

        $counts = (clone $base)
            ->selectRaw('kategori_kode as kode, COUNT(*) as total')
            ->whereNotNull('kategori_kode')
            ->groupBy('kode')
            ->pluck('total', 'kode')
            ->toArray();

        $chartLabels = [];
        $chartData   = [];
        foreach ($allCodes as $code) {
            $chartLabels[] = $catConfig[$code] ?? $code;
            $chartData[]   = (int) ($counts[$code] ?? 0);
        }

        // ✅ Rekap 6 bulan (khusus Direktur) — tetap kirim variabel biar aman
        $rekap = $this->buildRekap6BulanData($user, $base);

        return view('dashboard.index', [
            'latest'      => $latest,
            'chartLabels' => $chartLabels,
            'chartData'   => $chartData,

            // rekap 6 bulan
            'barLabels'   => $rekap['labels'],
            'barTotal'    => $rekap['total'],
            'barDiterima' => $rekap['diterima'],
            'barSelesai'  => $rekap['selesai'],
            'barDitolak'  => $rekap['ditolak'],
        ]);
    }

    /**
     * Helper: hitung komposisi kategori untuk tahun & bulan tertentu.
     * Jika $year / $month null -> semua periode.
     */
    protected function buildKategoriData($user, ?int $year = null, ?int $month = null): array
    {
        // Gunakan scope visibleFor agar sesuai hak akses user
        $base = Pengaduan::query()->visibleFor($user);

        $catConfig = config('pengaduan_kategori', []);
        $allCodes  = array_keys($catConfig);

        $query = (clone $base)->whereNotNull('kategori_kode');

        if ($year !== null && $month !== null) {
            $query->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
        }

        $data = $query
            ->selectRaw('kategori_kode as kode, COUNT(*) as total')
            ->groupBy('kode')
            ->pluck('total', 'kode')
            ->toArray();

        $labels = [];
        $values = [];
        foreach ($allCodes as $code) {
            $labels[] = $catConfig[$code] ?? $code;
            $values[] = (int) ($data[$code] ?? 0);
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

    /**
     * ✅ Helper: rekap 6 bulan (Total / Diterima / Selesai / Ditolak)
     */
    protected function buildRekap6BulanData($user, $baseQuery = null): array
    {
        $labels   = [];
        $total    = [];
        $diterima = [];
        $selesai  = [];
        $ditolak  = [];

        // kalau bukan direktur -> kosong (aman untuk dashboard)
        if (!($user && method_exists($user, 'hasRole') && $user->hasRole('Direktur'))) {
            return compact('labels', 'total', 'diterima', 'selesai', 'ditolak');
        }

        $base = $baseQuery ?: Pengaduan::query()->visibleFor($user);

        $months = collect(range(0, 5))->map(function ($i) {
            // urut: dari 5 bulan lalu sampai bulan ini
            return now()->startOfMonth()->subMonths(5 - $i);
        });

        $start = $months->first()->copy()->startOfMonth();
        $end   = $months->last()->copy()->endOfMonth();

        $rows = (clone $base)
            ->whereBetween('created_at', [$start, $end])
            ->get(['status', 'created_at']);

        // status yang dihitung sebagai "Diterima"
        $statusDiterima = ['diterima', 'diproses', 'dikerjakan', 'ditunda'];

        $map = [];
        foreach ($months as $m) {
            $key = $m->format('Y-m');
            $map[$key] = [
                'label'    => $m->translatedFormat('M Y'),
                'total'    => 0,
                'diterima' => 0,
                'selesai'  => 0,
                'ditolak'  => 0,
            ];
        }

        foreach ($rows as $r) {
            $key = optional($r->created_at)->format('Y-m');
            if (!isset($map[$key])) continue;

            $status = strtolower((string) $r->status);

            $map[$key]['total']++;

            if (in_array($status, $statusDiterima, true)) {
                $map[$key]['diterima']++;
            } elseif ($status === 'selesai') {
                $map[$key]['selesai']++;
            } elseif ($status === 'ditolak') {
                $map[$key]['ditolak']++;
            }
        }

        foreach ($months as $m) {
            $key = $m->format('Y-m');
            $labels[]   = $map[$key]['label'];
            $total[]    = (int) $map[$key]['total'];
            $diterima[] = (int) $map[$key]['diterima'];
            $selesai[]  = (int) $map[$key]['selesai'];
            $ditolak[]  = (int) $map[$key]['ditolak'];
        }

        return compact('labels', 'total', 'diterima', 'selesai', 'ditolak');
    }

    /**
     * Endpoint AJAX untuk Donut Chart per bulan (dipanggil dari dashboard via fetch)
     */
    public function donut(Request $r)
    {
        $user  = $r->user();
        $year  = (int) ($r->input('y', now()->year));
        $month = (int) ($r->input('m', now()->format('m')));

        $data = $this->buildKategoriData($user, $year, $month);

        return response()->json([
            'labels' => $data['labels'],
            'values' => $data['values'],
        ]);
    }

    /**
     * Halaman cetak komposisi kategori (dipakai tombol "Cetak").
     * Browser bisa diset ke "Save as PDF" kalau mau file PDF.
     */
    public function kategoriPrint(Request $r): View
    {
        $user  = $r->user();
        $year  = (int) ($r->input('y', now()->year));
        $month = (int) ($r->input('m', now()->format('m')));

        $data = $this->buildKategoriData($user, $year, $month);

        $items = [];
        foreach ($data['labels'] as $i => $label) {
            $items[] = [
                'kategori' => $label,
                'jumlah'   => $data['values'][$i] ?? 0,
            ];
        }

        return view('dashboard.kategori-print', [
            'year'  => $year,
            'month' => $month,
            'items' => $items,
        ]);
    }

    /**
     * Export komposisi kategori ke Excel (dipakai tombol "Export Excel").
     */
    public function kategoriExport(Request $r)
    {
        $user  = $r->user();
        $year  = (int) ($r->input('y', now()->year));
        $month = (int) ($r->input('m', now()->format('m')));

        $data = $this->buildKategoriData($user, $year, $month);

        // Siapkan baris [Kategori, Jumlah]
        $rows = [];
        foreach ($data['labels'] as $i => $label) {
            $rows[] = [
                $label,
                $data['values'][$i] ?? 0,
            ];
        }

        $filename = 'komposisi-pengaduan-per-kategori-' . now()->format('Y-m-d') . '.xlsx';


        return Excel::download(new KategoriPengaduanExport($rows), $filename);
    }

    /**
     * ✅ Cetak Rekap 6 bulan (chart + tabel) — khusus Direktur (di-route sudah pakai middleware)
     */
    public function rekap6BulanPrint(Request $r): View
    {
        $user = $r->user();

        // base query sesuai hak akses
        $base = Pengaduan::query()->visibleFor($user);

        $rekap = $this->buildRekap6BulanData($user, $base);

        $items = [];
        foreach ($rekap['labels'] as $i => $label) {
            $items[] = [
                'bulan'    => $label,
                'total'    => $rekap['total'][$i] ?? 0,
                'diterima' => $rekap['diterima'][$i] ?? 0,
                'selesai'  => $rekap['selesai'][$i] ?? 0,
                'ditolak'  => $rekap['ditolak'][$i] ?? 0,
            ];
        }

        return view('dashboard.rekap6bulan-print', [
            'labels'   => $rekap['labels'],
            'total'    => $rekap['total'],
            'diterima' => $rekap['diterima'],
            'selesai'  => $rekap['selesai'],
            'ditolak'  => $rekap['ditolak'],
            'items'    => $items,
        ]);
    }

    /**
     * ✅ Export Rekap 6 bulan ke Excel — khusus Direktur
     */
    public function rekap6BulanExport(Request $r)
    {
        $user = $r->user();

        $base  = Pengaduan::query()->visibleFor($user);
        $rekap = $this->buildRekap6BulanData($user, $base);

        $rows = [];
        foreach ($rekap['labels'] as $i => $label) {
            $rows[] = [
                $label,
                (int)($rekap['total'][$i] ?? 0),
                (int)($rekap['diterima'][$i] ?? 0),
                (int)($rekap['selesai'][$i] ?? 0),
                (int)($rekap['ditolak'][$i] ?? 0),
            ];
        }

        $filename = 'rekap-pengaduan-6-bulan-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new RekapPengaduan6BulanExport($rows), $filename);
    }
}
