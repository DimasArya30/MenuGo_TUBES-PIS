<?php

namespace Database\Factories;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UmkmFactory extends Factory
{
    protected $model = Umkm::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_umkm' => fake()->company() . ' Culinary',
            'status' => 'pending',
            'deskripsi' => fake()->sentence(),
            'no_telp' => '08' . fake()->numerify('##########'),
            'alamat' => fake()->address(),
            'jam_buka' => '08:00:00',
            'jam_tutup' => '21:00:00',
            'status_verifikasi' => 'pending',
            'is_active' => true,
        ];
    }
}
