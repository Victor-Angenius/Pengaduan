<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Seed the application's database. */
    public function run(): void
    {
        // Create admin account
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.sch.id',
            'password' => bcrypt('password'),
        ]);

        // Create sample kategori (only if not already exist)
        $existingKategori = \App\Models\Kategori::whereIn('keterangan', ['Sarana & Prasarana', 'Kebersihan', 'Keamanan', 'Kedisiplinan'])->pluck('keterangan')->toArray();
        if (empty($existingKategori)) {
            \App\Models\Kategori::create(['keterangan' => 'Sarana & Prasarana']);
            \App\Models\Kategori::create(['keterangan' => 'Kebersihan']);
            \App\Models\Kategori::create(['keterangan' => 'Keamanan']);
            \App\Models\Kategori::create(['keterangan' => 'Kedisiplinan']);
        }

        // Create sample siswa
        \App\Models\Siswa::create(['nis' => '2024001', 'kelas' => 'XI RPL 1']);
        \App\Models\Siswa::create(['nis' => '2024002', 'kelas' => 'XI TKJ 1']);
        \App\Models\Siswa::create(['nis' => '2024003', 'kelas' => 'XII RPL 1']);

        // Create sample input aspirasi - ambil kategori_id dari database
        $kategoriSarana = \App\Models\Kategori::where('keterangan', 'Sarana & Prasarana')->first();
        $kategoriKebersihan = \App\Models\Kategori::where('keterangan', 'Kebersihan')->first();

        \App\Models\InputAspirasi::create([
            'nis' => '2024001',
            'kategori_id' => $kategoriSarana->id,
            'lokasi' => 'Kantong',
            'keterangan' => 'Lintasan toilet bocor',
            'foto' => 'placeholder.jpg',
        ]);
        \App\Models\InputAspirasi::create([
            'nis' => '2024002',
            'kategori_id' => $kategoriKebersihan->id,
            'lokasi' => 'Kelas',
            'keterangan' => 'AC tidak berfungsi',
            'foto' => 'placeholder.jpg',
        ]);

        // Create sample aspirasi for the first input
        $firstInput = \App\Models\InputAspirasi::where('nis', '2024001')->first();
        if ($firstInput) {
            \App\Models\Aspirasi::create([
                'input_aspirasi_id' => $firstInput->id,
                'status' => 'Proses',
                'feedback' => 'Telp pelaksana untuk memperbaiki',
            ]);
        }
    }
}