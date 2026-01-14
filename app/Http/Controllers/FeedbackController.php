<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // ==========================================================
    // 🔹 Halaman Index Feedback + Statistik (WEB + PETUGAS)
    // ==========================================================
    public function index(Request $r)
    {
        $u = $r->user();

        // ======== DAFTAR FEEDBACK (LISTING KIRI) ========
        $q = Feedback::query()
            ->with(['pengaduan', 'user', 'trandis'])
            ->latest();

        // Filter akses per peran
        if ($u->hasAnyRole(['Admin', 'Super Admin', 'Direktur'])) {
            // lihat semua
        } elseif ($u->hasRole('Trandis')) {
            // Trandis hanya lihat feedback dari pengaduan yang pernah dia tangani
            $q->whereHas('pengaduan', function ($p) use ($u) {
                $p->where('petugas_id', $u->id);
            });
        } else {
            // Pelanggan hanya lihat feedback miliknya
            $q->where('user_id', $u->id);
        }

        $feedback = $q->paginate(12);

        // ==========================================================
        // 🔸 Statistik GLOBAL PETUGAS (rating_trandis)
        // ==========================================================
        $summary = Feedback::selectRaw('
                AVG(rating_trandis) as avg_rating,
                COUNT(*)            as total
            ')
            ->whereNotNull('rating_trandis')
            ->first();

        // variabel yang dipakai desain kanan (global petugas)
        $petugasSummary = $summary;

        // Distribusi rating (1..5)
        $distribution = Feedback::selectRaw('rating_trandis, COUNT(*) as total')
            ->whereNotNull('rating_trandis')
            ->groupBy('rating_trandis')
            ->pluck('total', 'rating_trandis');

        // ==========================================================
        // 🔸 Statistik PER TRANDIS (akun ketua/petugas) (opsional)
        // ==========================================================
        // Tetap disediakan kalau suatu saat mau tampilkan list ranking petugas.
        $perTrandis = User::role('Trandis')
            ->withAvg([
                'feedbacksReceived as avg_rating' => function ($q) {
                    $q->whereNotNull('rating_trandis');
                }
            ], 'rating_trandis')
            ->withCount([
                'feedbacksReceived as feedback_count' => function ($q) {
                    $q->whereNotNull('rating_trandis');
                }
            ])
            ->get();

        // ==========================================================
        // 🔸 Statistik WEBSITE (rating_website)
        // ==========================================================
        $websiteSummary = Feedback::selectRaw('
                AVG(rating_website)   as avg_rating,
                COUNT(rating_website) as total
            ')
            ->whereNotNull('rating_website')
            ->first();

        $websiteAspects = Feedback::selectRaw('
                AVG(web_kemudahan)   as web_kemudahan,
                AVG(web_kecepatan)   as web_kecepatan,
                AVG(web_stabilitas)  as web_stabilitas,
                AVG(web_kejelasan)   as web_kejelasan
            ')
            ->first();

        // ==========================================================
        // 🔸 Statistik PER-ASPEK PETUGAS (GLOBAL)
        // ==========================================================
        $petugasAspects = Feedback::selectRaw('
                AVG(petugas_keramahan)       as petugas_keramahan,
                AVG(petugas_kecepatan)       as petugas_kecepatan,
                AVG(petugas_kecakapan)       as petugas_kecakapan,
                AVG(petugas_profesionalitas) as petugas_profesionalitas
            ')
            ->first();

        // ==========================================================
        // ✅ STATISTIK PER "TEAM" BERDASARKAN AKUN KETUA (trandis_id)
        // ==========================================================
        // "Team" dalam rancangan kamu = 1 akun ketua team.
        // Jadi kartu dibuat per trandis_id yang pernah menerima rating.
        $ketuaIds = Feedback::query()
            ->whereNotNull('rating_trandis')
            ->whereNotNull('trandis_id')
            ->distinct()
            ->pluck('trandis_id');

        // Ambil akun ketua team (biasanya role Trandis), urutkan berdasarkan nama
        $ketuaTeams = User::query()
            ->whereIn('id', $ketuaIds)
            ->orderBy('name')
            ->get();

        // Build kartu dinamis
        $teamPetugasCards = $ketuaTeams->map(function ($ketua) {
            $base = Feedback::query()
                ->whereNotNull('rating_trandis')
                ->where('trandis_id', $ketua->id);

            $summary = (clone $base)
                ->selectRaw('AVG(rating_trandis) as avg_rating, COUNT(*) as total')
                ->first();

            $aspects = (clone $base)
                ->selectRaw('
                    AVG(petugas_keramahan)       as petugas_keramahan,
                    AVG(petugas_kecepatan)       as petugas_kecepatan,
                    AVG(petugas_kecakapan)       as petugas_kecakapan,
                    AVG(petugas_profesionalitas) as petugas_profesionalitas
                ')
                ->first();

            return [
                // nama ketua = nama team (sesuai rancangan kamu)
                'team'    => $ketua->name,
                'summary' => $summary,
                'aspects' => $aspects,
            ];
        })->values();

        return view('feedback.index', compact(
            'feedback',

            // lama (kalau masih dipakai di view)
            'summary',
            'distribution',
            'perTrandis',

            // website
            'websiteSummary',
            'websiteAspects',

            // global petugas
            'petugasSummary',
            'petugasAspects',

            // ✅ baru: kartu per ketua/team
            'teamPetugasCards'
        ));
    }

    // ==========================================================
    // 🔹 Store Feedback versi Dashboard / Backoffice
    // ==========================================================
    public function store(Request $r, Pengaduan $pengaduan)
    {
        $u = $r->user();

        // validasi otorisasi
        abort_unless($u->hasRole('Pelanggan'), 403);
        abort_unless($pengaduan->pelanggan_id === $u->id, 403, 'Ini bukan pengaduan Anda.');
        abort_unless($pengaduan->status === Pengaduan::ST_SELESAI, 403, 'Feedback hanya untuk pengaduan selesai.');
        abort_unless(!$pengaduan->feedbackFrom($u->id), 422, 'Anda sudah memberi feedback.');

        // validasi input
        $data = $r->validate([
            'rating_trandis'   => 'required|integer|min:1|max:5',
            'komentar_trandis' => 'nullable|string|max:2000',
        ], [
            'rating_trandis.required' => 'Silakan beri rating 1–5 bintang untuk petugas.',
        ]);

        // simpan feedback
        Feedback::create([
            'pengaduan_id'     => $pengaduan->id,
            'user_id'          => $u->id,
            // ✅ "team" yang dinilai = ketua team yang dipilih sebagai petugas di pengaduan
            'trandis_id'       => $pengaduan->petugas_id,
            'rating_trandis'   => $data['rating_trandis'],
            'komentar_trandis' => $data['komentar_trandis'] ?? null,
            // website tidak diisi di dashboard (khusus portal)
        ]);

        return redirect()
            ->route('pengaduan.show', $pengaduan)
            ->with('ok', 'Terima kasih atas feedback Anda!');
    }
}
