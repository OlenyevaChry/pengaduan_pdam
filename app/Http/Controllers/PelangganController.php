<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PelangganExport;

class PelangganController extends Controller
{
    // =========================
    // 🔹 Daftar Pelanggan
    // =========================
    public function index(Request $request): View
    {
        $q = User::query()
            ->when(method_exists(new User, 'roles'), fn ($qr) =>
                $qr->whereHas('roles', fn ($r) => $r->where('name', 'Pelanggan'))
            )
            ->when($request->filled('s') || $request->filled('cari'), function ($qr) use ($request) {
                $term = '%' . ($request->input('s') ?? $request->input('cari')) . '%';
                $qr->where(function ($x) use ($term) {
                    $x->where('name', 'like', $term)
                      ->orWhere('email', 'like', $term)
                      ->orWhere('no_pelanggan', 'like', $term)
                      ->orWhere('no_telepon', 'like', $term)
                      ->orWhere('alamat', 'like', $term);
                });
            })
            ->orderBy('name');

        $users = $q->paginate(15)->withQueryString();

        return view('pelanggan.index', compact('users'));
    }

    // =========================
    // 🔹 Halaman Cetak
    // =========================
    public function print(): View
    {
        $items = User::query()
            ->when(method_exists(new User, 'roles'), fn ($qr) =>
                $qr->whereHas('roles', fn ($r) => $r->where('name', 'Pelanggan'))
            )
            ->orderBy('name')
            ->get();

        return view('pelanggan.print', compact('items'));
    }

    // =========================
    // 🔹 Export ke Excel
    // =========================
    public function export()
    {
        // ✅ format mirip rekap: pakai tanggal
        $date = now()->format('Y-m-d');
        $filename = "data-pelanggan-{$date}.xlsx";

        return Excel::download(new PelangganExport, $filename);
    }

    // =========================
    // 🔹 Form Tambah Pelanggan
    // =========================
    public function create(): View
    {
        return view('pelanggan.create');
    }

    // =========================
    // 🔹 Simpan Pelanggan Baru
    // =========================
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:30'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        // ======================================================
        // 🔹 Generate no_pelanggan otomatis mulai dari 10100000
        // ======================================================
        $lastId = User::max('no_pelanggan');

        if (!$lastId || $lastId < 10100000) {
            $newNoPelanggan = 10100000;
        } else {
            $newNoPelanggan = $lastId + 1;
        }

        // ======================================================
        // 🔹 Generate password random jika tidak diisi
        // ======================================================
        $plain = $data['password'] ?? Str::password(10);

        // ======================================================
        // 🔹 Buat user pelanggan
        // ======================================================
        $user = User::create([
            'name'         => $data['name'],
            'email'        => $data['email'],
            'password'     => Hash::make($plain),
            'no_pelanggan' => $newNoPelanggan,
            'no_telepon'   => $data['phone'] ?? null,
            'alamat'       => $data['alamat'] ?? null,
        ]);

        if (method_exists($user, 'assignRole')) {
            $user->assignRole('Pelanggan');
        }

        return redirect()->route('pelanggan.index')
            ->with('ok', "Pelanggan {$user->name} dibuat. ID Pelanggan: {$newNoPelanggan} | Password: {$plain}");
    }

    // =========================
    // 🔹 Edit Pelanggan
    // =========================
    public function edit(User $user): View
    {
        return view('pelanggan.edit', compact('user'));
    }

    // =========================
    // 🔹 Update Pelanggan
    // =========================
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'no_pelanggan' => ['nullable', 'string', 'max:50', 'unique:users,no_pelanggan,' . $user->id],
            'phone'        => ['nullable', 'string', 'max:30'],
            'alamat'       => ['nullable', 'string', 'max:255'],
            'password'     => ['nullable', 'string', 'min:8'],
        ]);

        $user->update([
            'name'         => $data['name'],
            'email'        => $data['email'],
            'no_pelanggan' => $data['no_pelanggan'] ?? $user->no_pelanggan,
            'no_telepon'   => $data['phone'] ?? $user->no_telepon,
            'alamat'       => $data['alamat'] ?? $user->alamat,
            'password'     => !empty($data['password']) ? Hash::make($data['password']) : $user->password,
        ]);

        return redirect()->route('pelanggan.index')->with('ok', 'Pelanggan berhasil diperbarui.');
    }

    // =========================
    // 🔹 Hapus Pelanggan
    // =========================
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('pelanggan.index')->with('ok', 'Pelanggan berhasil dihapus.');
    }
}
