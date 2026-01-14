<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class PortalAvatarController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        return view('portal.avatar', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'cropped_image' => ['required', 'string'],
        ], [
            'cropped_image.required' => 'Gambar belum dipilih / belum di-crop.',
        ]);

        $dataUrl = $request->input('cropped_image');

        if (!preg_match('/^data:image\/(png|jpeg|jpg);base64,/', $dataUrl, $m)) {
            return back()->withErrors(['cropped_image' => 'Format gambar tidak valid.'])->withInput();
        }

        $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
        $base64 = preg_replace('/^data:image\/(png|jpeg|jpg);base64,/', '', $dataUrl);
        $binary = base64_decode($base64, true);

        if ($binary === false) {
            return back()->withErrors(['cropped_image' => 'Gagal memproses gambar.'])->withInput();
        }

        if (strlen($binary) > 2 * 1024 * 1024) {
            return back()->withErrors(['cropped_image' => 'Ukuran gambar hasil crop maksimal 2MB.'])->withInput();
        }

        // Hapus file lama (dua kemungkinan kolom)
        if (!empty($user->photo_path)) {
            Storage::disk('public')->delete($user->photo_path);
        }
        if (Schema::hasColumn('users', 'profile_photo_path') && !empty($user->profile_photo_path)) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Simpan baru
        $fileName = 'profile/' . $user->id . '_' . Str::random(10) . '.' . $ext;
        Storage::disk('public')->put($fileName, $binary);

        // ✅ Simpan ke kolom yang dipakai portal + (kalau ada) kolom jetstream
        $user->photo_path = $fileName;
        if (Schema::hasColumn('users', 'profile_photo_path')) {
            $user->profile_photo_path = $fileName;
        }
        $user->save();

        return redirect()->route('portal.account')->with('ok', 'Foto profil berhasil diperbarui.');
    }
}
    