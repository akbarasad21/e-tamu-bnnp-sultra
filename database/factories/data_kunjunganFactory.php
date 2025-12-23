<?php

namespace Database\Factories;

use App\Models\data_kunjungan;
use Illuminate\Database\Eloquent\Factories\Factory;

class data_kunjunganFactory extends Factory
{
    protected $model = data_kunjungan::class;

    public function definition(): array
    {
        return [
            'nama_pengunjung'   => $this->faker->name(),
            'unit_id'           => $this->faker->numberBetween(1, 4), // sesuaikan dengan data unit
            'nomor_telepon'     => $this->faker->phoneNumber(),
            'email'             => $this->faker->safeEmail(),
            'alamat'            => $this->faker->address(),
            'jumlah_tamu'       => $this->faker->numberBetween(1, 10),
            'instansi_asal'     => $this->faker->company(),
            'tanggal_kunjungan' => $this->faker
    ->dateTimeBetween('2025-01-01', '2025-12-31')
    ->format('Y-m-d'),

            'tujuan_kunjungan'  => $this->faker->sentence(10),
            'swafoto'           => 'swafoto_dummy.jpg',
            'signature'         => 'signature_dummy.png',
            'created_at'        => now(),
            'updated_at'        => now(),
        ];
    }
}
