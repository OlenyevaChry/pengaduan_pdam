<?php

namespace App\Notifications;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PengaduanChanged extends Notification
{
    use Queueable;

    /**
     * @param \App\Models\Pengaduan $pengaduan
     * @param string $message
     */
    public function __construct(
        public Pengaduan $pengaduan,
        public string $message
    ) {}

    /**
     * Channel pengiriman notifikasi.
     * Simpan ke database (tabel notifications).
     */
    public function via($notifiable): array
    {
        return ['database']; // tambah 'mail' kalau ingin email juga
    }

    /**
     * Payload yang disimpan ke tabel `notifications`.
     */
    public function toDatabase($notifiable): array
    {
        return [
            'message'      => $this->message,
            'pengaduan_id' => $this->pengaduan->id,
            'status'       => $this->pengaduan->status,
            'url'          => route('pengaduan.show', $this->pengaduan), // route model binding OK
        ];
    }

    /**
     * (Opsional) Mirror payload jika dipakai channel lain.
     */
    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
