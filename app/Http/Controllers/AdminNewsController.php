<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminNewsController extends Controller
{
    public function index(Request $r)
    {
        $q = News::query()->latest();

        if ($r->filled('q')) {
            $q->where('title', 'like', '%' . $r->q . '%');
        }

        $news = $q->paginate(10)->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:50',
            'body'         => 'required|string',
            'published_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',

            // upload sumber (opsional)
            'cover_source' => 'nullable|image|max:4096',

            // hasil crop base64 (opsional, tapi kalau upload gambar wajib ada)
            'cropped_home'   => 'nullable|string',
            'cropped_list'   => 'nullable|string',
            'cropped_detail' => 'nullable|string',
        ]);

        // Jika user upload cover_source, maka 3 crop harus ada
        if ($r->hasFile('cover_source')) {
            if (empty($data['cropped_home']) || empty($data['cropped_list']) || empty($data['cropped_detail'])) {
                return back()
                    ->withErrors(['cover_source' => 'Silakan lakukan crop untuk 3 lokasi (Beranda/List/Detail) lalu simpan.'])
                    ->withInput();
            }
        }

        $paths = [
            'home' => null,
            'list' => null,
            'detail' => null,
        ];

        if ($r->hasFile('cover_source')) {
            $paths['home']   = $this->storeCroppedBase64($data['cropped_home'],   'news/home');
            $paths['list']   = $this->storeCroppedBase64($data['cropped_list'],   'news/list');
            $paths['detail'] = $this->storeCroppedBase64($data['cropped_detail'], 'news/detail');
        }

        News::create([
            'title'            => $data['title'],
            'category'         => $data['category'],

            // ✅ 3 cover
            'cover_home_path'  => $paths['home'],
            'cover_list_path'  => $paths['list'],
            'cover_detail_path'=> $paths['detail'],

            // legacy: biar portal lama yang pakai cover_path tetap aman
            'cover_path'       => $paths['detail'],

            'body'             => $data['body'],
            'published_at'     => $data['published_at'] ?? now(),
            'is_published'     => (bool)($data['is_published'] ?? true),
            'created_by'       => $r->user()->id,
        ]);

        return redirect()->route('admin.news.index')->with('ok', 'Berita berhasil dibuat.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $r, News $news)
    {
        $data = $r->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:50',
            'body'         => 'required|string',
            'published_at' => 'nullable|date',
            'is_published' => 'nullable|boolean',

            'cover_source' => 'nullable|image|max:4096',
            'cropped_home'   => 'nullable|string',
            'cropped_list'   => 'nullable|string',
            'cropped_detail' => 'nullable|string',
        ]);

        // Kalau upload cover_source baru, wajib ada 3 crop
        if ($r->hasFile('cover_source')) {
            if (empty($data['cropped_home']) || empty($data['cropped_list']) || empty($data['cropped_detail'])) {
                return back()
                    ->withErrors(['cover_source' => 'Silakan lakukan crop untuk 3 lokasi (Beranda/List/Detail) lalu simpan.'])
                    ->withInput();
            }

            // hapus cover lama
            $this->deleteIfExists($news->cover_home_path);
            $this->deleteIfExists($news->cover_list_path);
            $this->deleteIfExists($news->cover_detail_path);
            // legacy
            if ($news->cover_path && $news->cover_path !== $news->cover_detail_path) {
                $this->deleteIfExists($news->cover_path);
            }

            // simpan baru
            $news->cover_home_path   = $this->storeCroppedBase64($data['cropped_home'],   'news/home');
            $news->cover_list_path   = $this->storeCroppedBase64($data['cropped_list'],   'news/list');
            $news->cover_detail_path = $this->storeCroppedBase64($data['cropped_detail'], 'news/detail');

            // legacy: samakan dengan detail
            $news->cover_path = $news->cover_detail_path;
        }

        $news->title        = $data['title'];
        $news->category     = $data['category'];
        $news->body         = $data['body'];
        $news->published_at = $data['published_at'] ?? $news->published_at;
        $news->is_published = (bool)($data['is_published'] ?? false);

        $news->save();

        return redirect()->route('admin.news.index')->with('ok', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        $this->deleteIfExists($news->cover_home_path);
        $this->deleteIfExists($news->cover_list_path);
        $this->deleteIfExists($news->cover_detail_path);

        if ($news->cover_path && $news->cover_path !== $news->cover_detail_path) {
            $this->deleteIfExists($news->cover_path);
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('ok', 'Berita berhasil dihapus.');
    }

    private function deleteIfExists(?string $path): void
    {
        if (!empty($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Simpan base64 dataURL -> storage/public/{folder}/....
     * return path relatif (untuk disimpan ke DB).
     */
    private function storeCroppedBase64(string $dataUrl, string $folder): string
    {
        if (!preg_match('/^data:image\/(png|jpeg|jpg);base64,/', $dataUrl, $m)) {
            abort(422, 'Format gambar hasil crop tidak valid.');
        }

        $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
        $base64 = preg_replace('/^data:image\/(png|jpeg|jpg);base64,/', '', $dataUrl);
        $binary = base64_decode($base64, true);

        if ($binary === false) {
            abort(422, 'Gagal decode gambar crop.');
        }

        $name = $folder . '/' . now()->format('Ymd_His') . '_' . Str::random(10) . '.' . $ext;
        Storage::disk('public')->put($name, $binary);

        return $name;
    }
}
