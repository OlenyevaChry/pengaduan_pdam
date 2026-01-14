<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan form profil pengguna.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update informasi profil pengguna (hanya field dasar + opsional foto).
     * alamat/lat/lng tidak diedit di sini.
     */
    public function update(Request $r): RedirectResponse
    {
        $u = $r->user();

        // ✅ Hanya field dasar
        $data = $r->validate([
            'name'         => ['required','string','max:100'],
            'email'        => ['required','email','max:150', Rule::unique('users','email')->ignore($u->id)],
            'no_pelanggan' => ['nullable','string','max:50'],
            'no_telepon'   => ['nullable','string','max:30'],
        ]);
        // alamat/lat/lng tidak diedit di sini

        // 🔁 Reset verifikasi email jika email berubah
        if ($data['email'] !== $u->email) {
            $u->email_verified_at = null;
        }

        // 🖼️ Foto profil (opsional) – validasi & replace bila ada
        if ($r->hasFile('photo')) {
            $r->validate([
                'photo' => ['nullable','image','mimes:jpg,jpeg,png','max:2048'],
            ],[
                'photo.image' => 'Foto profil harus berupa gambar (JPG/PNG), maksimal 2 MB.',
            ]);

            if ($u->photo_path) {
                Storage::disk('public')->delete($u->photo_path);
            }
            $data['photo_path'] = $r->file('photo')->store('profile', 'public');
        }

        // 💾 Simpan
        $u->update($data);

        return Redirect::route('profile.edit')->with('ok', 'Profil berhasil diperbarui.');
    }

    /**
     * Halaman ubah foto profil (crop avatar)
     */
    public function avatar()
    {
        $u = auth()->user();
        return view('profile.avatar', compact('u'));
    }

    /**
     * Simpan hasil crop avatar (base64 image)
     */
    public function avatarUpdate(Request $r)
    {
        $r->validate([
            'avatar' => ['required'], // base64 dari cropper
        ]);

        $u = $r->user();

        // Terima base64 data:image/png;base64,...
        $data = $r->string('avatar');
        if (preg_match('/^data:image\/(\w+);base64,/', $data, $m)) {
            $type = strtolower($m[1]); // png|jpg|jpeg
            if (!in_array($type, ['jpg','jpeg','png'])) $type = 'png';
            $data = substr($data, strpos($data, ',') + 1);
            $data = base64_decode($data);
            $name = 'profile/'.uniqid('ava_').'.'.$type;

            // Hapus lama
            if ($u->photo_path) {
                Storage::disk('public')->delete($u->photo_path);
            }

            Storage::disk('public')->put($name, $data);
            $u->update(['photo_path' => $name]);
        }

        return redirect()->route('profile.edit')->with('ok','Foto profil diperbarui.');
    }

    /**
     * Hapus akun pengguna (konfirmasi password diperlukan).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Hapus foto profil di storage (jika ada)
        if ($user->photo_path) {
            Storage::disk('public')->delete($user->photo_path);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with('ok', 'Akun berhasil dihapus.');
    }
}
