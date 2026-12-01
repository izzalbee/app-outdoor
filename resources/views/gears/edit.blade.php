@extends('layouts.app')

@section('title', 'Edit Alat Outdoor')

@section('content')
    <h1>Edit Alat Outdoor</h1>
    <p><a href="{{ route('gears.index') }}">← Kembali ke daftar alat</a></p>

    <form action="{{ route('gears.update', $gear->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="kode_alat">Kode Alat</label>
            <input type="text" name="kode_alat" id="kode_alat" value="{{ old('kode_alat', $gear->kode_alat) }}">
            @error('kode_alat') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_alat">Nama Alat</label>
            <input type="text" name="nama_alat" id="nama_alat" value="{{ old('nama_alat', $gear->nama_alat) }}">
            @error('nama_alat') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="merk">Merk</label>
            <input type="text" name="merk" id="merk" value="{{ old('merk', $gear->merk) }}">
            @error('merk') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $gear->category_id) == $category->id)>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="harga_sewa_per_hari">Harga Sewa per Hari (Rp)</label>
            <input type="number" name="harga_sewa_per_hari" id="harga_sewa_per_hari" value="{{ old('harga_sewa_per_hari', $gear->harga_sewa_per_hari) }}">
            @error('harga_sewa_per_hari') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" name="stok" id="stok" value="{{ old('stok', $gear->stok) }}">
            @error('stok') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="kondisi">Kondisi</label>
            <select name="kondisi" id="kondisi">
                <option value="baik" @selected(old('kondisi', $gear->kondisi) == 'baik')>Baik</option>
                <option value="perlu_servis" @selected(old('kondisi', $gear->kondisi) == 'perlu_servis')>Perlu Servis</option>
            </select>
            @error('kondisi') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn" style="margin-top: 16px;">Perbarui</button>
    </form>
@endsection