<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Buat akun admin dari kredensial environment.
     */
    public function run(): void
    {
        $email = config('simia.admin.email');
        $password = config('simia.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('AdminUserSeeder dilewati: isi ADMIN_EMAIL dan ADMIN_PASSWORD di .env.');

            return;
        }

        $admin = User::firstOrNew(['email' => $email]);

        $admin->name = config('simia.admin.name', 'Admin Si MIA');
        $admin->username = config('simia.admin.username') ?: null;
        $admin->password = Hash::make($password);
        $admin->role = 'admin';
        $admin->save();

        // Pastikan tidak ada akun lain yang masih berstatus admin.
        User::where('email', '!=', $email)
            ->where('role', 'admin')
            ->update(['role' => 'peminjam']);
    }
}
