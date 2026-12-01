<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_alat' => 'required|string|max:30|unique:gears,kode_alat',
            'nama_alat' => 'required|string|max:150',
            'merk' => 'required|string|max:100',
            'harga_sewa_per_hari' => 'required|integer|min:1000',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,perlu_servis',
            'category_id' => 'required|integer|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_alat.required' => 'Kode alat wajib diisi.',
            'kode_alat.unique' => 'Kode alat sudah terdaftar.',
            'nama_alat.required' => 'Nama alat wajib diisi.',
            'merk.required' => 'Merk alat wajib diisi.',
            'harga_sewa_per_hari.required' => 'Harga sewa wajib diisi.',
            'harga_sewa_per_hari.min' => 'Harga sewa minimal Rp 1.000.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'kondisi.required' => 'Kondisi alat wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
        ];
    }
}