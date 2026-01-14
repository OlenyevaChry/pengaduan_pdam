<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrandisController extends Controller
{
    // =========================
    // 🔹 Daftar Trandis/Petugas
    // =========================
    public function index(Request $request): View
    {
        $q = User::query()
            ->when(method_exists(new User, 'roles'), fn ($qr) =>
                $qr->whereHas('roles', fn ($r) => $r->where('name', 'Trandis'))
            )
            ->when($request->filled('cari'), function ($qr) use ($request) {
                $term = '%' . $request->input('cari') . '%';
                $qr->where(function ($x) use ($term) {
                    $x->where('name', 'like', $term)
                      ->orWhere('email', 'like', $term)
                      ->orWhere('no_telepon', 'like', $term)
                      ->orWhere('alamat', 'like', $term);
                });
            })
            ->orderBy('name');

        $users = $q->paginate(15)->withQueryString();

        return view('trandis.index', compact('users'));
    }

    // =========================
    // 🔹 Form Tambah Trandis
    // =========================
    public function create(): View
    {
        return view('trandis.create');
    }

    // =========================
    // 🔹 Simpan Trandis Baru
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
            $user->assignRole('Trandis');
        }

        return redirect()->route('trandis.index')
            ->with('ok', "Trandis {$user->name} dibuat. Password: {$plain}");
    }

    // =========================
    // 🔹 Edit Trandis
    // =========================
    public function edit(User $user): View
    {
        return view('trandis.edit', compact('user'));
    }

    // =========================
    // 🔹 Update Trandis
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
        unset($data['password']);

        $user->fill([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'no_telepon' => $data['phone'] ?? null,
            'alamat'     => $data['alamat'] ?? null,
        ])->save();

        return redirect()->route('trandis.index')
            ->with('ok', "Trandis {$user->name} diperbarui.");
    }

    // =========================
    // 🔹 Hapus Trandis
    // =========================
    public function destroy(User $user)
    {
        $name = $user->name;
        $user->delete();

        return back()->with('ok', "Trandis {$name} telah dihapus.");
    }
}
