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
            // Alat Lab
            ['name' => 'Mikroskop', 'code' => 'LAB-MK-001', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Biologi', 'quantity' => 3, 'quantity_available' => 3, 'description' => 'Mikroskop cahaya.'],
            ['name' => 'Osiloskop', 'code' => 'LAB-EL-001', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Fisika', 'quantity' => 2, 'quantity_available' => 2, 'description' => 'Osiloskop digital.'],
            ['name' => 'Stopwatch', 'code' => 'LAB-FS-001', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Fisika', 'quantity' => 5, 'quantity_available' => 5, 'description' => null],
            ['name' => 'Multimeter Digital', 'code' => 'LAB-EL-002', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Elektronika', 'quantity' => 6, 'quantity_available' => 6, 'description' => 'Untuk praktikum listrik dan elektronika.'],
            ['name' => 'Solder Listrik', 'code' => 'LAB-EL-003', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Elektronika', 'quantity' => 4, 'quantity_available' => 4, 'description' => 'Solder dengan dudukan.'],
            ['name' => 'Power Supply', 'code' => 'LAB-EL-004', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Elektronika', 'quantity' => 2, 'quantity_available' => 2, 'description' => 'Power supply DC variabel.'],
            ['name' => 'Kit Arduino', 'code' => 'LAB-EL-005', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Komputer', 'quantity' => 8, 'quantity_available' => 8, 'description' => 'Kit praktikum mikrokontroler.'],
            ['name' => 'Gelas Ukur', 'code' => 'LAB-KM-001', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Kimia', 'quantity' => 10, 'quantity_available' => 10, 'description' => 'Gelas ukur 100 ml.'],
            ['name' => 'Tabung Reaksi', 'code' => 'LAB-KM-002', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Kimia', 'quantity' => 24, 'quantity_available' => 24, 'description' => 'Tabung reaksi kaca.'],
            ['name' => 'Neraca Digital', 'code' => 'LAB-KM-003', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Kimia', 'quantity' => 2, 'quantity_available' => 2, 'description' => 'Neraca digital presisi 0,01 g.'],
            ['name' => 'Mikropipet', 'code' => 'LAB-BI-002', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Biologi', 'quantity' => 4, 'quantity_available' => 4, 'description' => 'Mikropipet volume 100–1000 µl.'],
            ['name' => 'Termometer Digital', 'code' => 'LAB-FS-002', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Fisika', 'quantity' => 5, 'quantity_available' => 5, 'description' => 'Termometer digital praktikum.'],
            ['name' => 'Laptop Praktikum', 'code' => 'LAB-KM-004', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Komputer', 'quantity' => 6, 'quantity_available' => 6, 'description' => 'Laptop untuk praktikum dan coding.'],
            ['name' => 'Kabel Jumper', 'code' => 'LAB-EL-006', 'category' => 'Alat Lab', 'condition' => 'baik', 'location' => 'Lab Elektronika', 'quantity' => 15, 'quantity_available' => 15, 'description' => 'Set kabel jumper male-male.'],
            // Fasilitas RT-RW
            ['name' => 'Proyektor', 'code' => 'RW-PR-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RT', 'quantity' => 1, 'quantity_available' => 1, 'description' => 'Proyektor rapat warga.'],
            ['name' => 'Kursi Lipat', 'code' => 'RW-KR-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RW', 'quantity' => 20, 'quantity_available' => 20, 'description' => null],
            ['name' => 'Sound System', 'code' => 'RW-SS-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'perbaikan', 'location' => 'Gudang RW', 'quantity' => 1, 'quantity_available' => 0, 'description' => 'Sedang perbaikan.'],
            ['name' => 'Tenda Acara', 'code' => 'RW-TN-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RW', 'quantity' => 4, 'quantity_available' => 4, 'description' => 'Tenda lipat untuk kegiatan warga.'],
            ['name' => 'Meja Lipat', 'code' => 'RW-MJ-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RW', 'quantity' => 10, 'quantity_available' => 10, 'description' => 'Meja lipat serbaguna.'],
            ['name' => 'Megaphone', 'code' => 'RW-SS-002', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RT', 'quantity' => 2, 'quantity_available' => 2, 'description' => 'Untuk pengumuman dan kegiatan warga.'],
            ['name' => 'Kabel Roll', 'code' => 'RW-EL-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RT', 'quantity' => 3, 'quantity_available' => 3, 'description' => 'Kabel roll 25 meter.'],
            ['name' => 'Lampu Sorot', 'code' => 'RW-EL-002', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RT', 'quantity' => 4, 'quantity_available' => 4, 'description' => 'Lampu sorot untuk kegiatan malam.'],
            ['name' => 'Bor Listrik', 'code' => 'RW-PR-002', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RT', 'quantity' => 2, 'quantity_available' => 2, 'description' => 'Bor listrik untuk kerja bakti.'],
            ['name' => 'Tangga Aluminium', 'code' => 'RW-TL-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RT', 'quantity' => 2, 'quantity_available' => 2, 'description' => 'Tangga aluminium 3 meter.'],
            ['name' => 'Mesin Pemotong Rumput', 'code' => 'RW-AL-001', 'category' => 'Fasilitas RT-RW', 'condition' => 'baik', 'location' => 'Gudang RW', 'quantity' => 1, 'quantity_available' => 1, 'description' => 'Untuk perawatan taman lingkungan.'],
        ];

        foreach ($samples as $s) {
            Tool::updateOrCreate(['code' => $s['code']], $s);
        }
    }
}
