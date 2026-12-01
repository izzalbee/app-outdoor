<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'nik_atau_nim' => 'required|string|max:25|unique:customers,nik_atau_nim',
            'email' => 'required|email|max:100|unique:customers,email',
            'nomor_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',
            'status' => 'required|in:aktif,blacklist',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama penyewa wajib diisi.',
            'nik_atau_nim.required' => 'NIK/NIM wajib diisi.',
            'nik_atau_nim.unique' => 'NIK/NIM sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }
}