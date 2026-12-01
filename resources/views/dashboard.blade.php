@extends('layouts.app')

@section('title', 'Dashboard - Outdoor Gear Rental')

@section('content')
    <h1>Dashboard Sistem Penyewaan Alat Outdoor</h1>
    <p>Ringkasan data operasional diambil secara real-time melalui REST API internal.</p>

    @if ($errorMessage)
        <div class="alert-error">{{ $errorMessage }}</div>
    @endif

    @if ($stats)
        <div class="stats-grid">
            <div class="stat-card">
                <div class="value">{{ $stats['total_alat'] ?? 0 }}</div>
                <div class="label">Total Jenis Alat</div>
            </div>
            <div class="stat-card">
                <div class="value">{{ $stats['total_pelanggan'] ?? 0 }}</div>
                <div class="label">Total Penyewa</div>
            </div>
            <div class="stat-card">
                <div class="value">{{ $stats['penyewaan_aktif'] ?? 0 }}</div>
                <div class="label">Penyewaan Aktif</div>
            </div>
            <div class="stat-card">
                <div class="value">Rp {{ number_format($stats['total_pendapatan'] ?? 0, 0, ',', '.') }}</div>
                <div class="label">Total Pendapatan</div>
            </div>
        </div>
    @endif
@endsection