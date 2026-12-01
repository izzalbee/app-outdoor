<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake('id_ID')->name(),
            'nik_atau_nim' => fake('id_ID')->unique()->numerify('3578############'),
            'email' => fake('id_ID')->unique()->safeEmail(),
            'nomor_telepon' => fake('id_ID')->numerify('08##########'),
            'alamat' => fake('id_ID')->address(),
            'status' => fake()->randomElement(['aktif', 'aktif', 'aktif', 'blacklist']),
        ];
    }
}