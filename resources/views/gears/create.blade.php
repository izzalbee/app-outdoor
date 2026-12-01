@extends('layouts.app')

@section('title', 'Tambah Alat Outdoor')

@section('content')
    <h1>Tambah Alat Outdoor</h1>
    <p><a href="{{ route('gears.index') }}">← Kembali ke daftar alat</a></p>

    <form action="{{ route('gears.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="kode_alat">Kode Alat</label>
            <input type="text" name="kode_alat" id="kode_alat" value="{{ old('kode_alat') }}" placeholder="Contoh: TND-001">
            @error('kode_alat') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_alat">Nama Alat</label>
            <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat') }}">
            @error('nama_alat') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="merk">Merk</label>
            <input type="text" name="merk" id="merk" value="{{ old('merk') }}">
            @error('merk') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="harga_sewa_per_hari">Harga Sewa per Hari (Rp)</label>
            <input type="number" name="harga_sewa_per_hari" id="harga_sewa_per_hari" value="{{ old('harga_sewa_per_hari', 25000) }}">
            @error('harga_sewa_per_hari') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" value="{{ old('stok', 1) }}">
            @error('stok') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="kondisi">Kondisi</label>
            <select name="kondisi" id="kondisi">
                <option value="baik" @selected(old('kondisi', 'baik') == 'baik')>Baik</option>
                <option value="perlu_servis" @selected(old('kondisi') == 'perlu_servis')>Perlu Servis</option>
            </select>
            @error('kondisi') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn" style="margin-top: 16px;">Simpan</button>
    </form>
@endsection