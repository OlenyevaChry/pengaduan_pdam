<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use HasRoles;

    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'photo_path',
        'no_pelanggan',
        'no_telepon',
        'phone',
        'alamat',
        'lat',
        'lng',
    ];

    /**
     * Kolom yang disembunyikan.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast kolom otomatis.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ============================================================
    // RELASI FEEDBACK
    // ============================================================

    /**
     * Semua feedback yang diberikan pelanggan kepada trandis ini.
     * (langsung memakai kolom trandis_id di tabel feedbacks)
     *
     * contoh penggunaan:
     *    $user->feedbacksReceived
     */
    public function feedbacksReceived()
    {
        return $this->hasMany(\App\Models\Feedback::class, 'trandis_id');
    }

    /**
     * Feedback yang diterima trandis ini melalui pengaduan
     * yang sedang / pernah ia kerjakan.
     *
     * contoh penggunaan:
     *    $user->handledFeedback
     */
    public function handledFeedback()
    {
        return $this->hasManyThrough(
            \App\Models\Feedback::class,      // model akhir
            \App\Models\Pengaduan::class,     // model perantara
            'petugas_id',                     // fk di pengaduans → users.id
            'pengaduan_id',                   // fk di feedback → pengaduans.id
            'id',                             // pk users
            'id'                              // pk pengaduans
        );
    }

    // ============================================================
    // RELASI TAMBAHAN (jika dipakai di fitur lain)
    // ============================================================

    /**
     * Pengaduan yang dibuat user ini (jika user adalah pelanggan)
     */
    public function pengaduans()
    {
        return $this->hasMany(\App\Models\Pengaduan::class, 'pelanggan_id');
    }

    /**
     * Pengaduan yang dikerjakan user ini (jika user adalah trandis)
     */
    public function tugas()
    {
        return $this->hasMany(\App\Models\Pengaduan::class, 'petugas_id');
    }
}
