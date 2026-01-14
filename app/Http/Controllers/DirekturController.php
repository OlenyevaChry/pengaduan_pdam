<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DirekturController extends Controller
{
    // =========================
    // 🔹 Daftar Direktur
    // =========================
    public function index(Request $request): View
    {
        $q = User::query()
            ->when(method_exists(new User, 'roles'), fn ($qr) =>
                $qr->whereHas('roles', fn ($r) => $r->where('name', 'Direktur'))
            )
            ->when($request->filled('s') || $request->filled('cari'), function ($qr) use ($request) {
                $term = '%' . ($request->input('s') ?? $request->input('cari')) . '%';
                $qr->where(function ($x) use ($term) {
                    $x->where('name', 'like', $term)
                      ->orWhere('email', 'like', $term)
                      ->orWhere('no_telepon', 'like', $term)
                      ->orWhere('alamat', 'like', $term);
                });
            })
            ->orderBy('name');

        $users = $q->paginate(15)->withQueryString();

        return view('direktur.index', compact('users'));
    }

    // =========================
    // 🔹 Form Tambah Direktur
    // =========================
    public function create(): View
    {
        return view('direktur.create');
    }

    // =========================
    // 🔹 Simpan Direktur Baru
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

        $plain = $data['password'] ?? Str::password(10);

        $user = User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => Hash::make($plain),
            'no_telepon' => $data['phone'] ?? null,
            'alamat'     => $data['alamat'] ?? null,
        ]);

        if (method_exists($user, 'assignRole')) {
            $user->assignRole('Direktur');
        }

        return redirect()->route('direktur.index')
            ->with('ok', "Akun Direktur {$user->name} dibuat. Password: {$plain}");
    }

    // =========================
    // 🔹 Form Edit Direktur
    // =========================
    public function edit(User $user): View
    {
        return view('direktur.edit', compact('user'));
    }

    // =========================
    // 🔹 Update Direktur
    // =========================
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone'    => ['nullable', 'string', 'max:30'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->fill([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'no_telepon' => $data['phone'] ?? null,
            'alamat'     => $data['alamat'] ?? null,
        ])->save();

        return redirect()->route('direktur.index')->with('ok', "Akun Direktur {$user->name} diperbarui.");
    }

    // =========================
    // 🔹 Hapus Direktur
    // =========================
    public function destroy(User $user)
    {
        $name = $user->name;
        $user->delete();

        return back()->with('ok', "Akun Direktur {$name} telah dihapus.");
    }
}
