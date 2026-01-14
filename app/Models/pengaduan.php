<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Pengaduan extends Model
{
    protected $table = 'pengaduans';

    protected $fillable = [
        'pelanggan_id',
        'nama_pelanggan',
        'no_pelanggan',
        'no_telepon',
        'alamat',
        'lat',
        'lng',
        // gunakan 'kategori' di kode, akan dipetakan ke kategori_kode via accessor/mutator di bawah
        'kategori',           // <- dipetakan ke kategori_kode
        'kategori_kode',      // jaga-jaga jika kamu assign langsung
        'judul',
        'deskripsi',
        'alasan_penundaan',
        'status',

        // kolom terkait status admin
        'status_admin_at',    // kapan admin mengubah status (diterima/ditolak/dll)
        'waktu_diterima',     // kapan status menjadi "diterima"

        'petugas_id',
        'waktu_pengaduan',
        'eta_berangkat',
        'eta_berikutnya',
        'waktu_ditunda',
        'jadwal_kerja',       // = waktu_mulai
        'waktu_selesai',
        'rejection_note',
        'user_id',
        'nomor_tiket',
        'foto_bukti',
        'foto_sebelum_path',
        'foto_sesudah_path',
    ];

    protected $casts = [
        'lat'              => 'float',
        'lng'              => 'float',
        'waktu_pengaduan'  => 'datetime',
        'waktu_ditunda'    => 'datetime',
        'eta_berangkat'    => 'datetime',
        'eta_berikutnya'   => 'datetime',
        'jadwal_kerja'     => 'datetime',
        'waktu_selesai'    => 'datetime',

        // cast datetime untuk kolom baru
        'status_admin_at'  => 'datetime',
        'waktu_diterima'   => 'datetime',

        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    // ===============================
    // BOOT EVENT — generate nomor tiket otomatis
    // ===============================
    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->nomor_tiket)) {
                $model->nomor_tiket = static::generateTicket();
            }
            if (empty($model->status)) {
                $model->status = self::ST_BARU;
            }
            if (empty($model->waktu_pengaduan)) {
                $model->waktu_pengaduan = now();
            }
        });
    }

    // ===============================
    // GENERATOR NOMOR TIKET
    // ===============================
    public static function generateTicket(): string
    {
        $prefix = 'PD-' . now()->format('ymd') . '-';
        do {
            $suffix = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            $ticket = $prefix . $suffix; // contoh: PD-251109-0427
        } while (static::where('nomor_tiket', $ticket)->exists());

        return $ticket;
    }

    // ===============================
    // KONSTANTA STATUS (lowercase sesuai enum DB)
    // ===============================
    public const ST_BARU       = 'baru';
    public const ST_DITERIMA   = 'diterima';
    public const ST_DIPROSES   = 'diproses';
    public const ST_DIKERJAKAN = 'dikerjakan';
    public const ST_DITUNDA    = 'ditunda';
    public const ST_SELESAI    = 'selesai';
    public const ST_DITOLAK    = 'ditolak';

    // helper array semua status kalau mau dipakai di dropdown:
    public static function allStatuses(): array
    {
        return [
            self::ST_BARU,
            self::ST_DITERIMA,
            self::ST_DIPROSES,
            self::ST_DIKERJAKAN,
            self::ST_DITUNDA,
            self::ST_SELESAI,
            self::ST_DITOLAK,
        ];
    }

    // ===============================
    // RELASI USER
    // ===============================

    // pelanggan yang membuat pengaduan
    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }

    // alias: beberapa kode lama memanggil ->user() untuk pelanggan
    public function user()
    {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }

    // petugas (Trandis) yang ditugaskan
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // ===============================
    // RELASI LOG
    // ===============================
    public function logs()
    {
        return $this->hasMany(PengaduanLog::class)->latest();
    }

    // ===============================
    // RELASI FOTO
    // ===============================
    public function photos()
    {
        return $this->hasMany(PengaduanPhoto::class);
    }

    public function photosPelanggan()
    {
        return $this->photos()->where('tipe', 'pelanggan');
    }

    public function photosSebelum()
    {
        return $this->photos()->where('tipe', 'sebelum');
    }

    public function photosSesudah()
    {
        return $this->photos()->where('tipe', 'sesudah');
    }

    // ===============================
    // RELASI FEEDBACK
    // ===============================

    /**
     * Feedback utama untuk pengaduan ini.
     * (1 pengaduan 1 feedback — dibatasi oleh unique index di tabel feedbacks)
     */
    public function feedback()
    {
        // foreign key di tabel feedbacks = pengaduan_id
        return $this->hasOne(\App\Models\Feedback::class, 'pengaduan_id');
    }

    /**
     * Semua feedback yang terkait dengan pengaduan ini
     * (kalau suatu saat kamu izinkan lebih dari 1 feedback per pengaduan).
     */
    public function feedbacks()
    {
        return $this->hasMany(\App\Models\Feedback::class, 'pengaduan_id');
    }

    /**
     * Feedback spesifik dari user tertentu.
     */
    public function feedbackFrom($userId)
    {
        return $this->feedbacks()->where('user_id', $userId)->first();
    }

    // ===============================
    // SCOPE VISIBILITAS (filter berdasarkan role)
    // ===============================
    public function scopeVisibleFor(Builder $q, \App\Models\User $user): Builder
    {
        // Admin & Super Admin (dan Direktur, jika ada): lihat semua
        if ($user->hasAnyRole(['Admin', 'Super Admin', 'Direktur'])) {
            return $q;
        }

        // Trandis: hanya yang ditugaskan ke dirinya & status kerja
        if ($user->hasRole('Trandis')) {
            return $q->where('petugas_id', $user->id)
                     ->whereIn('status', [
                         self::ST_DIPROSES,
                         self::ST_DIKERJAKAN,
                         self::ST_DITUNDA,
                         self::ST_SELESAI,
                         // kalau nanti mau Trandis bisa lihat yang sudah "diterima",
                         // tinggal aktifkan baris ini:
                         // self::ST_DITERIMA,
                     ]);
        }

        // Pelanggan: hanya miliknya
        return $q->where('pelanggan_id', $user->id);
    }

    // ===============================
    // KOMPATIBILITAS: kategori ↔ kategori_kode
    // ===============================
    public function getKategoriAttribute(): ?string
    {
        return $this->attributes['kategori_kode'] ?? null;
    }

    public function setKategoriAttribute($value): void
    {
        $this->attributes['kategori_kode'] = $value;
    }
}
