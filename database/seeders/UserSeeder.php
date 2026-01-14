<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder user.
     */
    public function run(): void
    {
        // ===============================
        // 🔹 Daftar akun demo / default
        // ===============================
        $users = [
            ['name' => 'Admin',     'email' => 'admin@pdam.test',     'role' => 'Admin'],
            ['name' => 'Direktur',  'email' => 'direktur@pdam.test',  'role' => 'Direktur'],
            ['name' => 'Trandis',   'email' => 'trandis@pdam.test',   'role' => 'Trandis'],
            ['name' => 'Pelanggan', 'email' => 'pelanggan@pdam.test', 'role' => 'Pelanggan'],
        ];

        // ===============================
        // 🔹 Pastikan roles tersedia
        // ===============================
        foreach (collect($users)->pluck('role')->unique() as $roleName) {
            Role::findOrCreate($roleName);
        }

        // ===============================
        // 🔹 Buat / perbarui user
        // ===============================
        foreach ($users as $u) {
            // Cek apakah user dengan email ini sudah ada
            $user = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name'     => $u['name'],
                    'password' => Hash::make('password'),
                ]
            );

            // Sinkronkan role agar sesuai (hapus role lama jika ada)
            $user->syncRoles([$u['role']]);
        }

        // ===============================
        // ✅ Output hasil ke terminal
        // ===============================
        $this->command->table(
            ['Role', 'Email', 'Password'],
            collect($users)->map(fn($u) => [$u['role'], $u['email'], 'password'])->toArray()
        );

        $this->command->info('✅ UserSeeder selesai! Akun demo sudah siap digunakan.');
    }
}
