<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\PengaduanLog;
use App\Models\User;
use App\Notifications\PengaduanChanged;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class WorkflowController extends Controller
{
    // ===============================
    // 🔸 Admin: set "Ditugaskan" + pilih Trandis
    // Kirim notifikasi ke Admins & Direktur
    // ===============================
    public function assignToTrandis(Request $r, Pengaduan $pengaduan): RedirectResponse
    {
        // 🔒 Hanya boleh assign kalau status masih DIAJUKAN
        abort_unless(
            $pengaduan->status === Pengaduan::ST_DIAJUKAN,
            403,
            'Hanya pengaduan berstatus DIAJUKAN yang bisa ditugaskan.'
        );

        $data = $r->validate([
            'petugas_id' => ['required', 'exists:users,id']
        ]);

        $from = $pengaduan->status;

        $pengaduan->update([
            'status' => Pengaduan::ST_DITUGASKAN,
            'petugas_id' => $data['petugas_id'],
        ]);

        // 🧾 Log perubahan
        PengaduanLog::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => Auth::id(),
            'actor_name' => Auth::user()?->name ?? 'System',
            'aksi' => 'update_status',
            'dari_status' => $from,
            'ke_status' => Pengaduan::ST_DITUGASKAN,
            'catatan' => null,
            'message' => (Auth::user()?->name ?? 'System') . ' menugaskan pengaduan ke Trandis.',
        ]);

        // 🔔 Kirim notifikasi
        $msg = "Pengaduan #{$pengaduan->id} ditugaskan ke Trandis.";
        $this->notifyAdmins($pengaduan, $msg);
        $this->notifyDirekturs($pengaduan, $msg);

        return back()->with('ok', 'Berhasil ditugaskan. Menunggu verifikasi Direktur.');
    }

    // ===============================
    // 🔸 Direktur: Verifikasi
    // Ubah status jadi "diverifikasi"
    // ===============================
    public function verify(Pengaduan $pengaduan): RedirectResponse
    {
        abort_unless(
            $pengaduan->status === Pengaduan::ST_DITUGASKAN,
            403,
            'Hanya pengaduan berstatus DITUGASKAN yang bisa diverifikasi.'
        );

        $from = $pengaduan->status;
        $pengaduan->update(['status' => Pengaduan::ST_DIVERIF]);

        // 🧾 Log perubahan
        PengaduanLog::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => Auth::id(),
            'actor_name' => Auth::user()?->name ?? 'System',
            'aksi' => 'update_status',
            'dari_status' => $from,
            'ke_status' => Pengaduan::ST_DIVERIF,
            'catatan' => null,
            'message' => (Auth::user()?->name ?? 'System') . ' memverifikasi pengaduan.',
        ]);

        // 🔔 Kirim notifikasi
        $msg = "Pengaduan #{$pengaduan->id} telah diverifikasi Direktur.";
        $this->notifyAdmins($pengaduan, $msg);
        optional($pengaduan->petugas)->notify(new PengaduanChanged($pengaduan, $msg));   // ke Trandis
        optional($pengaduan->pelanggan)->notify(new PengaduanChanged($pengaduan, $msg)); // ke pelanggan

        return back()->with('ok', 'Pengaduan diverifikasi dan dikirim ke Trandis.');
    }

    // ===============================
    // 🔸 Direktur: Tolak
    // Wajib isi alasan penolakan
    // ===============================
    public function reject(Request $r, Pengaduan $pengaduan): RedirectResponse
    {
        abort_unless(
            $pengaduan->status === Pengaduan::ST_DITUGASKAN,
            403,
            'Hanya pengaduan berstatus DITUGASKAN yang bisa ditolak.'
        );

        $data = $r->validate([
            'rejection_note' => ['required', 'string', 'max:2000']
        ]);

        $from = $pengaduan->status;
        $pengaduan->update([
            'status' => Pengaduan::ST_DITOLAK,
            'rejection_note' => $data['rejection_note'],
        ]);

        // 🧾 Log perubahan
        PengaduanLog::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => Auth::id(),
            'actor_name' => Auth::user()?->name ?? 'System',
            'aksi' => 'update_status',
            'dari_status' => $from,
            'ke_status' => Pengaduan::ST_DITOLAK,
            'catatan' => $data['rejection_note'],
            'message' => (Auth::user()?->name ?? 'System') . ' menolak pengaduan. Alasan: ' . $data['rejection_note'],
        ]);

        // 🔔 Kirim notifikasi ke Admin & Pelanggan
        $msg = "Pengaduan #{$pengaduan->id} ditolak oleh Direktur. Alasan: {$data['rejection_note']}";
        $this->notifyAdmins($pengaduan, $msg);
        optional($pengaduan->pelanggan)->notify(new PengaduanChanged($pengaduan, $msg));

        return back()->with('ok', 'Pengaduan ditolak & pelanggan diberi feedback.');
    }

    // ===============================
    // 🔹 Helper: Notifikasi ke semua Admin & Super Admin
    // ===============================
    private function notifyAdmins(Pengaduan $p, string $message): void
    {
        $admins = User::role(['Admin', 'Super Admin'])->get()->unique('id');
        foreach ($admins as $u) {
            $u->notify(new PengaduanChanged($p, $message));
        }

    }

    // ===============================
    // 🔹 Helper: Notifikasi ke semua Direktur
    // ===============================
    private function notifyDirekturs(Pengaduan $p, string $message): void
    {
        $dirs = User::role('Direktur')->get();
        foreach ($dirs as $u) {
            $u->notify(new PengaduanChanged($p, $message));
        }
    }
}
