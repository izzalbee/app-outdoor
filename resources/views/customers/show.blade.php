@extends('layouts.app')

@section('title', 'Detail Penyewa')

@section('content')
    <h1>Detail Penyewa</h1>
    <p><a href="{{ route('customers.index') }}">← Kembali ke daftar penyewa</a></p>

    <table style="max-width: 600px;">
        <tr><th style="width: 180px;">Nama</th><td>{{ $customer->nama }}</td></tr>
        <tr><th>NIK / NIM</th><td>{{ $customer->nik_atau_nim }}</td></tr>
        <tr><th>Email</th><td>{{ $customer->email }}</td></tr>
        <tr><th>Nomor Telepon</th><td>{{ $customer->nomor_telepon }}</td></tr>
        <tr><th>Alamat</th><td>{{ $customer->alamat }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst($customer->status) }}</td></tr>
    </table>

    <h2 style="margin-top: 28px;">Riwayat Penyewaan</h2>
    <table>
        <thead>
            <tr>
                <th>Kode Transaksi</th>
                <th>Tgl Sewa</th>
                <th>Rencana Kembali</th>
                <th>Petugas</th>
                <th>Alat Disewa</th>
                <th>Total Biaya</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customer->rentals as $rental)
                <tr>
                    <td>{{ $rental->kode_transaksi }}</td>
                    <td>{{ $rental->tanggal_sewa }}</td>
                    <td>{{ $rental->tanggal_rencana_kembali }}</td>
                    <td>{{ $rental->user->name }}</td>
                    <td>
                        @foreach ($rental->rentalItems as $item)
                            {{ $item->gear->nama_alat }} ({{ $item->jumlah }}x)@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($rental->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Penyewa ini belum memiliki riwayat transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection