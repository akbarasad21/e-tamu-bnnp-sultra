<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\daftar_unit;
use App\Models\data_kunjungan;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

         // data seed kategori
        daftar_unit::create([
            'nama_unit' => 'Bidang Umum',
            'nama_ketua' => 'Sitti Nur Haliza',
        ]);

        daftar_unit::create([
            'nama_unit' => 'Bidang Pencegahan dan Pemberdayaan Masyarakat',
            'nama_ketua' => 'Ricky Ariansyah',
        ]);

        daftar_unit::create([
            'nama_unit' => 'Bidang Rehabilitasi',
            'nama_ketua' => 'La Ode Arus Hidayat',
        ]);

        daftar_unit::create([
            'nama_unit' => 'Bidang Pemberantasan',
            'nama_ketua' => 'Ardiansyah Latif',
        ]);


        User::factory()->create([
            'name' => 'Test User',
            'email' => 'riki@gmail.com',
            'password' => '12345678',
        ]);


        User::factory()->create([
            'name' => 'acad',
            'email' => 'acad@gmail.com',
            'password' => 'acad',
            
        ]);

          User::factory()->create([
            'name' => 'ricky',
            'email' => 'ricky@gmail.com',
            'password' => 'ricky',
            
        ]);

        data_kunjungan::factory()->count(500)->create();
    }
}
