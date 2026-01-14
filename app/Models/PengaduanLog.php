<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaduanLog extends Model
{
    protected $fillable = ['pengaduan_id', 'user_id', 'aksi', 'dari_status', 'ke_status', 'catatan'];
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
