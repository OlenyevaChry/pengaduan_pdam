<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Support\Facades\Schema;

class PortalNewsController extends Controller
{
    public function show($id)
    {
        $news = News::findOrFail($id);

        $cover = $this->resolveNewsCover($news);

        return view('portal.news-detail', [
            'newsTitle'     => $news->title ?? 'Judul Berita',
            'newsCover'     => $cover, // ✅ null kalau tidak ada gambar
            'newsUpdatedAt' => optional($news->updated_at)->format('Y/m/d H:i') . ' (WIB)',
            'newsDate'      => optional($news->published_at ?? $news->created_at)->format('Y/m/d H:i') . ' (WIB)',
            'newsCategory'  => $news->category ?? ($news->kategori ?? 'Pengumuman'),
            'newsBody'      => $news->body ?? $news->content ?? '<p>Tidak ada isi berita.</p>',
        ]);
    }

    /**
     * Ambil cover berita kalau memang ada (tanpa fallback gambar default).
     * Kalau kolom gambar kosong -> return null.
     */
    private function resolveNewsCover($news): ?string
{
    // kemungkinan nama kolom file gambar di DB
    $candidates = [
        'cover_path', 'cover', 'image', 'image_path', 'gambar', 'gambar_path',
        'thumbnail', 'thumbnail_path', 'banner', 'banner_path', 'foto', 'foto_path',
    ];

    // nilai placeholder yang harus dianggap "tidak ada gambar"
    $placeholders = [
        'newsbg.png',
        '1500x700.png',
        'placeholder.png',
    ];

    foreach ($candidates as $col) {
        // ambil RAW dari DB (bypass accessor)
        $val = $news->getRawOriginal($col);

        if (empty($val)) continue;

        $valTrim = trim((string) $val);

        // kalau isinya ternyata placeholder/fallback, anggap tidak ada
        foreach ($placeholders as $ph) {
            if (stripos($valTrim, $ph) !== false) {
                continue 2;
            }
        }

        // kalau sudah URL langsung pakai
        if (preg_match('#^https?://#i', $valTrim)) {
            return $valTrim;
        }

        // kalau path relatif -> storage
        if (str_starts_with($valTrim, 'storage/')) {
            return asset($valTrim);
        }

        return asset('storage/' . ltrim($valTrim, '/'));
    }

    // ✅ penting: JANGAN pakai cover_url/image_url accessor,
    // karena dia bisa ngasih fallback default walau tidak upload.
    return null;
}


    /**
     * Ubah value gambar jadi URL yang bisa dipakai <img>.
     * - Jika sudah URL http/https -> pakai apa adanya
     * - Jika path relatif -> anggap file ada di storage/public
     */
    private function normalizeImageValue(string $val): string
    {
        $val = trim($val);

        if (preg_match('#^https?://#i', $val)) {
            return $val;
        }

        // kalau sudah mengandung "storage/" biarkan
        if (str_starts_with($val, 'storage/')) {
            return asset($val);
        }

        // default: file di storage/public/...
        return asset('storage/' . ltrim($val, '/'));
    }
}
