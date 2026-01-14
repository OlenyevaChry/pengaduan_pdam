<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class PortalAccountController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        return view('portal.account', compact('user'));
    }

    public function update(Request $request)
    {
        $u = $request->user();

        $data = $request->validate([
            'email'      => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($u->id)],
            'no_telepon' => ['nullable', 'string', 'max:30'],

            // alamat + lokasi (opsional, disimpan kalau kolomnya ada)
            'alamat'     => ['nullable', 'string', 'max:1000'],
            'lat'        => ['nullable', 'numeric', 'between:-90,90'],
            'lng'        => ['nullable', 'numeric', 'between:-180,180'],

            // password opsional
            'password'   => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        // email
        if ($data['email'] !== $u->email) {
            $u->email_verified_at = null;
        }
        $u->email = $data['email'];

        // no telepon (kolomnya memang ada di projectmu)
        $u->no_telepon = $data['no_telepon'] ?? $u->no_telepon;

        // alamat/lat/lng (AMAN: hanya update kalau kolom ada)
        if (Schema::hasColumn('users', 'alamat')) {
            $u->alamat = $data['alamat'] ?? $u->alamat;
        }
        if (Schema::hasColumn('users', 'lat')) {
            $u->lat = $data['lat'] ?? $u->lat;
        }
        if (Schema::hasColumn('users', 'lng')) {
            $u->lng = $data['lng'] ?? $u->lng;
        }

        // password (opsional)
        if (!empty($data['password'])) {
            $u->password = Hash::make($data['password']);
        }

        $u->save();

        return back()->with('ok', 'Akun berhasil diperbarui.');
    }
}
