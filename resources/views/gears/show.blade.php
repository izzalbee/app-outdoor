@extends('layouts.app')

@section('title', 'Detail Alat Outdoor')

@section('content')
    <h1>Detail Alat Outdoor</h1>
    <p><a href="{{ route('gears.index') }}">← Kembali ke daftar alat</a></p>

    <table style="max-width: 600px;">
        <tr><th style="width: 180px;">Kode Alat</th><td>{{ $gear->kode_alat }}</td></tr>
        <tr><th>Nama Alat</th><td>{{ $gear->nama_alat }}</td></tr>
        <tr><th>Merk</th><td>{{ $gear->merk }}</td></tr>
        <tr><th>Kategori</th><td>{{ $gear->category->nama_kategori }}</td></tr>
        <tr><th>Harga Sewa/Hari</th><td>Rp {{ number_format($gear->harga_sewa_per_hari, 0, ',', '.') }}</td></tr>
        <tr><th>Stok Tersedia</th><td>{{ $gear->stok }} unit</td></tr>
        <tr><th>Kondisi</th><td>{{ $gear->kondisi === 'baik' ? 'Baik' : 'Perlu Servis' }}</td></tr>
    </table>
@endsection