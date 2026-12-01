@extends('layouts.app')

@section('title', 'Tambah Penyewa')

@section('content')
    <h1>Tambah Penyewa</h1>
    <p><a href="{{ route('customers.index') }}">← Kembali ke daftar penyewa</a></p>

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}">
            @error('nama') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nik_atau_nim">NIK / NIM</label>
            <input type="text" name="nik_atau_nim" id="nik_atau_nim" value="{{ old('nik_atau_nim') }}">
            @error('nik_atau_nim') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" id="nomor_telepon" value="{{ old('nomor_telepon') }}">
            @error('nomor_telepon') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" rows="3">{{ old('alamat') }}</textarea>
            @error('alamat') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="aktif" @selected(old('status', 'aktif') == 'aktif')>Aktif</option>
                <option value="blacklist" @selected(old('status') == 'blacklist')>Blacklist</option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn" style="margin-top: 16px;">Simpan</button>
    </form>
@endsection