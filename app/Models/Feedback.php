<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    // Pakai tabel "feedbacks" (default sudah benar)
    protected $table = 'feedbacks';

    protected $fillable = [
        'pengaduan_id',
        'user_id',
        'trandis_id',

        // Rating global
        'rating_trandis',
        'rating_website',

        // Komentar
        'komentar_trandis',
        'komentar_website',

        // ===== Aspek Petugas =====
        'petugas_keramahan',
        'petugas_kecepatan',
        'petugas_kecakapan',
        'petugas_profesionalitas',

        // ===== Aspek Website =====
        'web_kemudahan',
        'web_kecepatan',
        'web_stabilitas',
        'web_kejelasan',
    ];

    // Relasi ke Pengaduan
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    // User yang memberi feedback (pelanggan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Trandis yang dinilai
    public function trandis()
    {
        return $this->belongsTo(User::class, 'trandis_id');
    }
}
