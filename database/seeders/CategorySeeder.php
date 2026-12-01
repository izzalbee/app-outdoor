<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Tenda & Shelter', 'deskripsi' => 'Tenda dome, flysheet, dan footprint berbagai kapasitas'],
            ['nama_kategori' => 'Carrier & Daypack', 'deskripsi' => 'Tas gunung kapasitas 40L hingga 80L beserta raincover'],
            ['nama_kategori' => 'Alat Masak & Logistik', 'deskripsi' => 'Kompor portable, nesting, gas kaleng, dan alat makan'],
            ['nama_kategori' => 'Penerangan & Navigasi', 'deskripsi' => 'Headlamp, lentera tenda, dan kompas'],
            ['nama_kategori' => 'Sleeping Gear', 'deskripsi' => 'Sleeping bag polar, matras foil, dan hammock'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}