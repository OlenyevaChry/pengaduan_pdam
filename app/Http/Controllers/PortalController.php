<?php

namespace App\Http\Controllers;

use App\Models\News;

class PortalController extends Controller
{
    public function home()
    {
        // ✅ ambil berita terbaru untuk beranda (terbaru selalu urutan 1)
        $news = News::published()
            ->orderByDesc('published_at')
            ->orderByDesc('updated_at')
            ->take(9)
            ->get();

        return view('portal.home', compact('news'));
    }

    public function about()
    {
        return view('portal.about');
    }

    public function news()
    {
        $news = News::published()
            ->orderByDesc('published_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('portal.news', compact('news'));
    }
}
