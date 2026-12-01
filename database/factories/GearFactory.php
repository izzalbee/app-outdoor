<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class GearFactory extends Factory
{
    public function definition(): array
    {
        $katalog = [
            ['nama' => 'Tenda Eiger Guardian 4P', 'merk' => 'Eiger', 'harga' => 55000],
            ['nama' => 'Tenda Consina Magnum 4', 'merk' => 'Consina', 'harga' => 45000],
            ['nama' => 'Tenda Arei Elliott 2P', 'merk' => 'Arei', 'harga' => 35000],
            ['nama' => 'Carrier Consina Tarebbi 60L', 'merk' => 'Consina', 'harga' => 30000],
            ['nama' => 'Carrier Eiger Rhinos 60L', 'merk' => 'Eiger', 'harga' => 40000],
            ['nama' => 'Daypack Arei Toba 30L', 'merk' => 'Arei', 'harga' => 20000],
            ['nama' => 'Kompor Portable Windproof', 'merk' => 'Kovar', 'harga' => 15000],
            ['nama' => 'Nesting DS-308 Aluminium', 'merk' => 'Cooking Set', 'harga' => 15000],
            ['nama' => 'Headlamp Petzl Actik Core', 'merk' => 'Petzl', 'harga' => 20000],
            ['nama' => 'Lentera Tenda LED Lipat', 'merk' => 'Naturehike', 'harga' => 10000],
            ['nama' => 'Sleeping Bag Polar Bulu Angsa', 'merk' => 'Naturehike', 'harga' => 20000],
            ['nama' => 'Matras Aluminium Foil Double', 'merk' => 'Eiger', 'harga' => 10000],
        ];

        $item = fake()->randomElement($katalog);

        return [
            'kode_alat' => strtoupper(fake()->unique()->bothify('GEAR-###')),
            'nama_alat' => $item['nama'],
            'merk' => $item['merk'],
            'harga_sewa_per_hari' => $item['harga'],
            'stok' => fake()->numberBetween(3, 10),
            'kondisi' => fake()->randomElement(['baik', 'baik', 'baik', 'perlu_servis']),
            'category_id' => Category::inRandomOrder()->value('id') ?? 1,
        ];
    }
}