<?php

namespace App\Policies;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PengaduanPolicy
{
    use HandlesAuthorization;

    /** ===== VIEW LIST / ANY ===== */
    public function viewAny(User $u): bool
    {
        return $u->hasAnyRole(['Admin','Direktur','Trandis','Pelanggan']);
    }

    /** ===== VIEW DETAIL ===== */
    public function view(User $u, Pengaduan $p): bool
    {
        return $u->hasAnyRole(['Admin','Direktur'])
            || $p->pelanggan_id === $u->id
            || $p->petugas_id   === $u->id;
    }

    /** ===== CREATE ===== */
    public function create(User $u): bool
    {
        return $u->hasAnyRole(['Pelanggan','Admin']);
    }

    /**
     * ===== UPDATE (aksi umum pada tiket) =====
     * Admin: selalu boleh
     * Trandis: boleh jika tiket ditugaskan ke dirinya (petugas_id = user id)
     */
    public function update(User $user, Pengaduan $pengaduan): bool
    {
        if ($user->hasRole('Admin')) return true;

        if ($user->hasRole('Trandis')
            && $pengaduan->petugas_id === $user->id
        ) {
            return true;
        }

        return false;
    }

    /**
     * ===== DELETE =====
     * Tidak ada yang boleh (supaya tombol Hapus tidak muncul).
     */
    public function delete(User $u, Pengaduan $p): bool
    {
        return false;
    }

    /**
     * ===== UPLOAD FOTO (sebelum/sesudah) =====
     * Admin: boleh
     * Trandis: tiket miliknya & status dikerjakan/selesai
     */
    public function uploadPhoto(User $u, Pengaduan $p): bool
    {
        if ($u->hasRole('Admin')) return true;

        if ($u->hasRole('Trandis')) {
            return $p->petugas_id === $u->id
                && in_array($p->status, ['dikerjakan','selesai'], true);
        }

        return false;
    }

    /**
     * ===== IZIN UMUM UBAH STATUS =====
     *
     * Admin  : hanya kalau status SEKARANG masih "baru"
     *          (alur: Pelanggan -> BARU, Admin -> DITERIMA / DITOLAK)
     *
     * Trandis: hanya tiket miliknya, dan status sekarang
     *          salah satu dari: diterima, diproses, dikerjakan, ditunda
     *          (alur: DITERIMA -> DIPROSES/DIKERJAKAN/DITUNDA/SELESAI)
     */
    public function updateStatus(User $u, Pengaduan $p): bool
    {
        $statusNow = strtolower($p->status);

        // Admin: hanya boleh kalau status sekarang BARU
        if ($u->hasRole('Admin')) {
            return $statusNow === 'baru'
                || (defined(Pengaduan::class.'::ST_BARU')
                    && $p->status === Pengaduan::ST_BARU);
        }

        // Trandis: tiket miliknya & status sekarang di workflow kerja
        if ($u->hasRole('Trandis')) {
            if ($p->petugas_id !== $u->id) {
                return false;
            }

            return in_array($statusNow, [
                'diterima',
                'diproses',
                'dikerjakan',
                'ditunda',
            ], true);
        }

        return false;
    }

    /** Trandis boleh set "dikerjakan" jika sudah ada foto SEBELUM */
    public function canSetDikerjakan(User $u, Pengaduan $p): bool
    {
        if (!$u->hasRole('Trandis') || $p->petugas_id !== $u->id) return false;
        return $p->photos()->where('tipe','sebelum')->exists();
    }

    /** Trandis boleh set "selesai" jika sudah ada foto SESUDAH */
    public function canSetSelesai(User $u, Pengaduan $p): bool
    {
        if (!$u->hasRole('Trandis') || $p->petugas_id !== $u->id) return false;
        return $p->photos()->where('tipe','sesudah')->exists();
    }

    // Tidak dipakai
    public function restore(User $u, Pengaduan $p): bool { return false; }
    public function forceDelete(User $u, Pengaduan $p): bool { return false; }
}
