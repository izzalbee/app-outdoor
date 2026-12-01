@extends('layouts.app')

@section('title', 'Detail Transaksi Penyewaan')

@section('content')
    <h1>Detail Transaksi: {{ $rental->kode_transaksi }}</h1>
    <p><a href="{{ route('rentals.index') }}">← Kembali ke daftar penyewaan</a></p>

    <table style="max-width: 650px;">
        <tr><th style="width: 200px;">Kode Transaksi</th><td>{{ $rental->kode_transaksi }}</td></tr>
        <tr><th>Penyewa</th><td>{{ $rental->customer->nama }} ({{ $rental->customer->nik_atau_nim }})</td></tr>
        <tr><th>Petugas Pencatat</th><td>{{ $rental->user->name }}</td></tr>
        <tr><th>Tanggal Sewa</th><td>{{ $rental->tanggal_sewa }}</td></tr>
        <tr><th>Rencana Kembali</th><td>{{ $rental->tanggal_rencana_kembali }}</td></tr>
        <tr><th>Tanggal Dikembalikan</th><td>{{ $rental->tanggal_dikembalikan ?? '-' }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst($rental->status) }}</td></tr>
        <tr><th>Total Biaya Sewa</th><td><strong>Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</strong></td></tr>
        <tr><th>Denda Keterlambatan</th><td>Rp {{ number_format($rental->denda, 0, ',', '.') }}</td></tr>
    </table>

    <h2 style="margin-top: 28px;">Rincian Alat yang Disewa</h2>
    <table>
        <thead>
            <tr>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Harga/Hari</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rental->rentalItems as $item)
                <tr>
                    <td>{{ $item->gear->kode_alat }}</td>
                    <td>{{ $item->gear->nama_alat }}</td>
                    <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td>{{ $item->jumlah }} unit</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection