@extends('layouts.app')

@section('title', 'Daftar Penyewaan')

@section('content')
    <h1>Daftar Transaksi Penyewaan</h1>
    <p><a href="{{ route('rentals.create') }}" class="btn">+ Buat Transaksi Penyewaan</a></p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Penyewa</th>
                <th>Alat Disewa</th>
                <th>Tgl Sewa</th>
                <th>Rencana Kembali</th>
                <th>Total Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rentals as $rental)
                <tr>
                    <td>{{ $rental->kode_transaksi }}</td>
                    <td>{{ $rental->customer->nama }}</td>
                    <td>
                        @foreach ($rental->rentalItems as $item)
                            {{ $item->gear->nama_alat }} ({{ $item->jumlah }}x)@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ $rental->tanggal_sewa }}</td>
                    <td>{{ $rental->tanggal_rencana_kembali }}</td>
                    <td>
                        Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}
                        @if ($rental->denda > 0)
                            <br><small style="color:#b91c1c;">+ Denda: Rp {{ number_format($rental->denda, 0, ',', '.') }}</small>
                        @endif
                    </td>
                    <td>
                        @if ($rental->status === 'dikembalikan')
                            <span class="badge badge-success">Dikembalikan</span>
                        @elseif ($rental->status === 'terlambat')
                            <span class="badge badge-danger">Terlambat</span>
                        @else
                            <span class="badge badge-warning">Disewa</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('rentals.show', $rental->id) }}">Detail</a> |
                        <a href="{{ route('rentals.edit', $rental->id) }}">Edit</a>
                        @if ($rental->status !== 'dikembalikan')
                            |
                            <form class="inline" action="{{ route('rentals.kembalikan', $rental->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" onclick="return confirm('Proses pengembalian alat untuk transaksi ini?')">Kembalikan</button>
                            </form>
                        @endif
                        |
                        <form class="inline" action="{{ route('rentals.destroy', $rental->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus transaksi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Belum ada data transaksi penyewaan.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $rentals->links() }}
@endsection