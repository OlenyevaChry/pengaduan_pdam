<?php

namespace App\Services;

use App\Models\Pengaduan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class WhatsappNotifier
{
    /**
     * Dipanggil setiap status pengaduan berubah,
     * misal dari controller: app(WhatsappNotifier::class)->sendStatusUpdate($pengaduan);
     */
    public function sendStatusUpdate(Pengaduan $pengaduan): void
    {
        // 1) cek apakah WA diaktifkan lewat .env (WHATSAPP_ENABLED=true/false)
        if (!Config::get('services.whatsapp.enabled')) {
            Log::info('WA disabled, skip sendStatusUpdate.');
            return;
        }

        // 2) ambil nomor HP pelanggan
        $phone = $this->resolveCustomerPhone($pengaduan);

        if (!$phone) {
            Log::warning("WA: nomor pelanggan kosong untuk pengaduan ID {$pengaduan->id}");
            return;
        }

        // 3) normalisasi (0812... -> 62812...)
        $phone = $this->normalizePhone($phone);

        $ticket = $pengaduan->nomor_tiket ?? $pengaduan->kode ?? $pengaduan->id;
        $status = strtolower($pengaduan->status);

        // 4) bentuk pesan sesuai status
        $message = $this->buildMessageForStatus($pengaduan, $ticket, $status);

        if (!$message) {
            Log::info("WA: tidak ada template pesan untuk status {$status}");
            return;
        }

        // 5) kirim ke gateway
        $this->sendToGateway($phone, $message);
    }

    /**
     * Cari nomor telepon pelanggan dari model Pengaduan / relasi User.
     * Disesuaikan dengan field yang kamu pakai sekarang.
     */
    protected function resolveCustomerPhone(Pengaduan $pengaduan): ?string
    {
        // Prioritas: kolom di tabel pengaduans dulu
        if (!empty($pengaduan->no_telepon)) {
            return $pengaduan->no_telepon;
        }

        // Lalu cek relasi user, kalau ada
        if ($pengaduan->user && !empty($pengaduan->user->telepon)) {
            return $pengaduan->user->telepon;
        }

        if ($pengaduan->user && !empty($pengaduan->user->phone)) {
            return $pengaduan->user->phone;
        }

        return null;
    }

    /**
     * Ubah "08123 456-789" -> "628123456789"
     */
    protected function normalizePhone(string $phone): string
    {
        // buang semua karakter kecuali angka
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // kalau mulai dengan 0, ganti jadi 62
        if (strpos($phone, '0') === 0) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }

    /**
     * Bentuk pesan WA berdasarkan status pengaduan.
     * Field-field disesuaikan dengan struktur pengaduan kamu:
     * - eta_berangkat
     * - alasan_penundaan / alasan_tunda
     * - rejection_note / alasan_tolak
     * - waktu_selesai
     */
    protected function buildMessageForStatus(Pengaduan $pengaduan, string $ticket, string $status): ?string
    {
        $appName = Config::get('services.whatsapp.name', 'Sistem Pengaduan');
        $nama    = $pengaduan->nama_pelanggan
                    ?? optional($pengaduan->user)->name
                    ?? 'Pelanggan';

        $base = "Halo {$nama},\n"
              . "Ini informasi terbaru terkait pengaduan Anda dengan nomor tiket *{$ticket}*.\n\n";

        $fmt = function ($dt) {
            return $dt ? Carbon::parse($dt)->format('d M Y H:i') : '-';
        };

        switch ($status) {
            // --- status awal (opsional dikirimin WA) ---
            case 'baru':
            case 'diajukan':
                return $base
                    . "Status pengaduan: *DIAJUKAN* 📨\n"
                    . "Pengaduan Anda telah kami terima dan menunggu proses verifikasi.\n\n"
                    . "Terima kasih atas laporan Anda.\n- {$appName}";

            case 'ditugaskan':
                $petugas = optional($pengaduan->petugas)->name ?? 'petugas lapangan kami';

                return $base
                    . "Status pengaduan: *DITUGASKAN* 📌\n"
                    . "Pengaduan Anda telah ditugaskan kepada {$petugas} untuk ditindaklanjuti.\n\n"
                    . "Anda akan mendapatkan informasi jadwal kedatangan petugas berikutnya.\n\n"
                    . "Terima kasih.\n- {$appName}";

            case 'diverifikasi':
                return $base
                    . "Status pengaduan: *DIVERIFIKASI* ✅\n"
                    . "Laporan Anda sudah diverifikasi dan akan segera dijadwalkan penanganannya.\n\n"
                    . "Terima kasih atas kesabaran Anda.\n- {$appName}";

            // --- status diterima (alur baru) ---
            case 'diterima':
                $petugas = optional($pengaduan->petugas)->name ?? 'petugas lapangan kami';

                return $base
                    . "Status pengaduan: *DITERIMA* ✅\n"
                    . "Pengaduan Anda sudah diverifikasi dan akan ditangani oleh {$petugas}.\n\n"
                    . "Silakan menunggu informasi jadwal kedatangan petugas berikutnya.\n\n"
                    . "Terima kasih.\n- {$appName}";

            // --- diproses ---
            case 'diproses':
                $etaRaw = $pengaduan->eta_berangkat
                    ?? $pengaduan->eta_petugas
                    ?? $pengaduan->eta_berikutnya;

                $eta = $etaRaw ? $fmt($etaRaw) : null;

                return $base
                    . "Status pengaduan: *DIPROSES* 📅\n"
                    . ($eta
                        ? "Petugas direncanakan datang pada:\n*{$eta}*\n\n"
                        : "Petugas sedang dijadwalkan untuk datang ke lokasi Anda.\n\n")
                    . "Mohon pastikan nomor telepon Anda aktif jika petugas perlu menghubungi.\n\n"
                    . "Terima kasih.\n- {$appName}";

            // --- dikerjakan ---
            case 'dikerjakan':
                $start = $fmt(
                    $pengaduan->started_at
                    ?? $pengaduan->jadwal_kerja
                    ?? $pengaduan->updated_at
                );

                return $base
                    . "Status pengaduan: *DIKERJAKAN* 🔧\n"
                    . "Petugas sedang melakukan penanganan di lapangan (mulai: {$start}).\n\n"
                    . "Mohon menunggu sampai pekerjaan selesai.\n\n"
                    . "Terima kasih.\n- {$appName}";

            // --- ditunda ---
            case 'ditunda':
                $reason = $pengaduan->alasan_tunda
                    ?? $pengaduan->alasan_penundaan
                    ?? '-';

                return $base
                    . "Status pengaduan: *DITUNDA* ⏸️\n"
                    . "Alasan: {$reason}\n\n"
                    . "Kami akan menginformasikan kembali jadwal penanganan berikutnya.\n\n"
                    . "Terima kasih atas pengertiannya.\n- {$appName}";

            // --- ditolak ---
            case 'ditolak':
                $reason = $pengaduan->alasan_tolak
                    ?? $pengaduan->rejection_note
                    ?? '-';

                return $base
                    . "Status pengaduan: *DITOLAK* ❌\n"
                    . "Alasan penolakan: {$reason}\n\n"
                    . "Jika Anda merasa ada kekeliruan, silakan hubungi layanan pelanggan atau buat pengaduan baru dengan data yang lebih lengkap.\n\n"
                    . "Terima kasih.\n- {$appName}";

            // --- selesai ---
            case 'selesai':
                $finish = $fmt(
                    $pengaduan->finished_at
                    ?? $pengaduan->waktu_selesai
                    ?? $pengaduan->updated_at
                );

                // URL tracking tiket portal pelanggan
                $ticketUrl = url('/portal-app/ticket/' . $ticket);

                return $base
                    . "Status pengaduan: *SELESAI* ✅\n"
                    . "Pekerjaan telah diselesaikan pada: {$finish}.\n\n"
                    . "Kami sangat menghargai jika Anda dapat memberikan penilaian terhadap petugas dan layanan kami melalui link berikut:\n{$ticketUrl}\n\n"
                    . "Terima kasih atas kepercayaan Anda.\n- {$appName}";

            default:
                // kalau status lain belum ingin dikirimi WA, return null saja
                return null;
        }
    }

    /**
     * Fungsi yang benar-benar nembak gateway WA pakai HTTP.
     * Disesuaikan dengan config('services.whatsapp.*') dan format Fonnte.
     */
    protected function sendToGateway(string $phone, string $message): void
    {
        $url   = Config::get('services.whatsapp.url');
        $token = Config::get('services.whatsapp.token');

        // kalau URL / token belum diisi, jangan error — cuma tulis ke log "preview"
        if (!$url || !$token) {
            Log::warning('WA: url/token belum dikonfigurasi, skip kirim.');
            Log::info("WA Preview to {$phone}:\n" . $message);
            return;
        }

        try {
            // Format sesuai Fonnte: Authorization header + form-data/URL-encoded
            $response = Http::withHeaders([
                    'Authorization' => $token,
                ])
                ->asForm()
                ->post($url, [
                    'target'  => $phone,
                    'message' => $message,
                    // kalau mau: 'countryCode' => '62', dsb sesuai dokumentasi Fonnte
                ]);

            if ($response->failed()) {
                Log::error('WA: gagal kirim ke gateway', [
                    'phone'   => $phone,
                    'status'  => $response->status(),
                    'body'    => $response->body(),
                ]);
            } else {
                Log::info('WA: berhasil kirim', [
                    'phone'    => $phone,
                    'response' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('WA: exception saat kirim', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
