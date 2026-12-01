@extends('layouts.app')

@section('title', 'Laporan Transaksi Penyewaan (API)')

@section('content')
    <h1>Laporan Transaksi Penyewaan</h1>
    <p>Data laporan ini dikonsumsi langsung dari endpoint <code>GET /api/rentals</code>.</p>

    @if ($errorMessage)
        <div class="alert-error">{{ $errorMessage }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Kode Transaksi</th>
                <th>Penyewa</th>
                <th>Petugas</th>
                <th>Alat Disewa</th>
                <th>Tgl Sewa</th>
                <th>Total Biaya</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rentals as $rental)
                <tr>
                    <td>{{ $rental['kode_transaksi'] }}</td>
                    <td>{{ $rental['customer']['nama'] ?? '-' }}</td>
                    <td>{{ $rental['petugas']['name'] ?? '-' }}</td>
                    <td>
                        @foreach ($rental['items'] ?? [] as $item)
                            {{ $item['nama_alat'] }} ({{ $item['jumlah'] }}x)@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $rental['tanggal_sewa'] }}</td>
                    <td>Rp {{ number_format($rental['total_biaya'], 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($rental['denda'], 0, ',', '.') }}</td>
                    <td>{{ ucfirst($rental['status']) }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data transaksi untuk ditampilkan.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($meta && ($meta['last_page'] ?? 1) > 1)
        <div class="pagination">
            @if (($meta['current_page'] ?? 1) > 1)
                <a href="{{ route('rentals.report', ['page' => $meta['current_page'] - 1]) }}">« Sebelumnya</a>
            @else
                <span class="pagination-disabled">« Sebelumnya</span>
            @endif

            <span class="pagination-current">
                Halaman {{ $meta['current_page'] }} dari {{ $meta['last_page'] }}
            </span>

            @if (($meta['current_page'] ?? 1) < ($meta['last_page'] ?? 1))
                <a href="{{ route('rentals.report', ['page' => $meta['current_page'] + 1]) }}">Berikutnya »</a>
            @else
                <span class="pagination-disabled">Berikutnya »</span>
            @endif
        </div>
    @endif
@endsection