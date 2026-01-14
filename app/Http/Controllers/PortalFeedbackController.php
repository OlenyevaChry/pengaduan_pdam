<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalFeedbackController extends Controller
{
    /**
     * Simpan / update feedback dari portal pelanggan
     * Route: POST /portal-app/ticket/{nomor_tiket}/feedback
     * Name : portal.ticket.feedback.store
     */
    public function store(Request $request, $ticket)
    {
        $user = Auth::user();
        abort_unless($user, 401, 'Silakan login terlebih dahulu.');
        abort_unless($user->hasRole('Pelanggan'), 403, 'Hanya pelanggan yang bisa memberi feedback.');

        // Cari pengaduan berdasarkan nomor tiket & pemiliknya (pelanggan yang login)
        $pengaduan = Pengaduan::where('nomor_tiket', $ticket)
            ->where('pelanggan_id', $user->id)
            ->firstOrFail();

        // Hanya boleh kasih feedback jika sudah selesai
        abort_unless(
            $pengaduan->status === Pengaduan::ST_SELESAI,
            403,
            'Feedback hanya bisa diberikan untuk pengaduan yang sudah selesai.'
        );

        // Jika sudah pernah feedback oleh user ini untuk pengaduan ini, kita UPDATE (bukan tolak)
        $feedback = Feedback::where('pengaduan_id', $pengaduan->id)
            ->where('user_id', $user->id)
            ->first();

        // Validasi input
        $data = $request->validate([
            // rating global (sudah diisi JS dari rata-rata aspek)
            'rating_trandis'    => 'required|integer|min:1|max:5',
            'rating_website'    => 'nullable|integer|min:1|max:5',

            // aspek petugas
            'petugas_keramahan'       => 'nullable|integer|min:1|max:5',
            'petugas_kecepatan'       => 'nullable|integer|min:1|max:5',
            'petugas_kecakapan'       => 'nullable|integer|min:1|max:5',
            'petugas_profesionalitas' => 'nullable|integer|min:1|max:5',

            // aspek website
            'web_kemudahan'    => 'nullable|integer|min:1|max:5',
            'web_kecepatan'    => 'nullable|integer|min:1|max:5',
            'web_stabilitas'   => 'nullable|integer|min:1|max:5',
            'web_kejelasan'    => 'nullable|integer|min:1|max:5',

            // komentar
            'komentar_trandis' => 'nullable|string|max:2000',
            'komentar_website' => 'nullable|string|max:2000',
        ], [
            'rating_trandis.required' => 'Silakan beri rating 1–5 bintang untuk petugas.',
        ]);

        // Jika belum ada record, buat baru
        if (! $feedback) {
            $feedback = new Feedback();
            $feedback->pengaduan_id = $pengaduan->id;
            $feedback->user_id      = $user->id;
            $feedback->trandis_id   = $pengaduan->petugas_id;
        }

        // Simpan rating global
        $feedback->rating_trandis   = $data['rating_trandis'];
        $feedback->rating_website   = $data['rating_website'] ?? null;
        $feedback->komentar_trandis = $data['komentar_trandis'] ?? null;
        $feedback->komentar_website = $data['komentar_website'] ?? null;

        // Simpan aspek petugas
        $feedback->petugas_keramahan       = $data['petugas_keramahan'] ?? null;
        $feedback->petugas_kecepatan       = $data['petugas_kecepatan'] ?? null;
        $feedback->petugas_kecakapan       = $data['petugas_kecakapan'] ?? null;
        $feedback->petugas_profesionalitas = $data['petugas_profesionalitas'] ?? null;

        // Simpan aspek website
        $feedback->web_kemudahan  = $data['web_kemudahan'] ?? null;
        $feedback->web_kecepatan  = $data['web_kecepatan'] ?? null;
        $feedback->web_stabilitas = $data['web_stabilitas'] ?? null;
        $feedback->web_kejelasan  = $data['web_kejelasan'] ?? null;

        $feedback->save();

        // Tulis ke log pengaduan (timeline) kalau controller ini punya method logStatus
        if (method_exists($this, 'logStatus')) {
            $this->logStatus(
                $pengaduan,
                $user,
                $pengaduan->status,
                $pengaduan->status, // status tidak berubah, tapi kita catat event
                'Pelanggan memberikan feedback melalui portal.'
            );
        }

        return back()->with('success', 'Terima kasih, feedback Anda sudah tersimpan.');
    }
}
