<?php

namespace Database\Seeders;

use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh admin. GANTI password & email sebelum produksi.
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin Kelompok 3', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        if ($admin->role !== 'admin') {
            $admin->update(['role' => 'admin']);
        }

        $samples = [
            ['name' => 'Mikroskop', 'code' => 'LAB-MK-001', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Biologi', 'quantity' => 3, 'quantity_available' => 3, 'description' => 'Mikroskop cahaya.'],
            ['name' => 'Osiloskop', 'code' => 'LAB-EL-001', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Fisika', 'quantity' => 2, 'quantity_available' => 2, 'description' => 'Osiloskop digital.'],
            ['name' => 'Stopwatch', 'code' => 'LAB-FS-001', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Fisika', 'quantity' => 5, 'quantity_available' => 5, 'description' => null],
            ['name' => 'Proyektor', 'code' => 'RW-PR-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RT', 'quantity' => 1, 'quantity_available' => 1, 'description' => 'Proyektor rapat warga.'],
            ['name' => 'Kursi Lipat', 'code' => 'RW-KR-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RW', 'quantity' => 20, 'quantity_available' => 20, 'description' => null],
            ['name' => 'Sound System', 'code' => 'RW-SS-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'perbaikan', 'location' => 'Gudang RW', 'quantity' => 1, 'quantity_available' => 0, 'description' => 'Sedang perbaikan.'],
        ];

        foreach ($samples as $s) {
            Tool::updateOrCreate(['code' => $s['code']], $s);
        }
    }
}
