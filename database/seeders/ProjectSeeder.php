<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project; // Panggil Model Project

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Masukkan data awal project yang diinginkan di sini
        Project::create([
            'id_project'   => 'PJ001',
            'nama_project' => 'Sistem Informasi Manajemen Perpustakaan',
            'deadline'     => '2026-08-30',
        ]);

        Project::create([
            'id_project'   => 'PJ002',
            'nama_project' => 'Aplikasi Pengadaan Barang & Inventaris',
            'deadline'     => '2026-09-15',
        ]);

        Project::create([
            'id_project'   => 'PJ003',
            'nama_project' => 'Redesign Profil Perusahaan (Company Profile)',
            'deadline'     => '2026-10-01',
        ]);
    }
}
