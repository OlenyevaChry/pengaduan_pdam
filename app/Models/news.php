<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',

        // legacy (tetap ada)
        'cover_path',

        // ✅ 3 lokasi cover
        'cover_home_path',
        'cover_list_path',
        'cover_detail_path',

        'body',
        'published_at',
        'is_published',
        'created_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    // ========= Legacy accessor (masih ada fallback sesuai desain lama) =========
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_path) {
            return asset('storage/' . $this->cover_path);
        }
        return asset('portal/assets/img/newsbg.png');
    }

    // ========= 3 cover accessor TANPA fallback (biar yg kosong ya kosong) =========
    public function getCoverHomeUrlAttribute(): ?string
    {
        return $this->cover_home_path ? asset('storage/' . $this->cover_home_path) : null;
    }

    public function getCoverListUrlAttribute(): ?string
    {
        return $this->cover_list_path ? asset('storage/' . $this->cover_list_path) : null;
    }

    public function getCoverDetailUrlAttribute(): ?string
    {
        return $this->cover_detail_path ? asset('storage/' . $this->cover_detail_path) : null;
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }
}
