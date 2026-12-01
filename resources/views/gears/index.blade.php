@extends('layouts.app')

@section('title', 'Daftar Alat Outdoor')

@section('content')
    <h1>Daftar Alat Camping & Outdoor</h1>
    <p><a href="{{ route('gears.create') }}" class="btn">+ Tambah Alat</a></p>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Alat</th>
                <th>Merk</th>
                <th>Kategori</th>
                <th>Harga/Hari</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($gears as $gear)
                <tr>
                    <td>{{ $gear->kode_alat }}</td>
                    <td>{{ $gear->nama_alat }}</td>
                    <td>{{ $gear->merk }}</td>
                    <td>{{ $gear->category->nama_kategori }}</td>
                    <td>Rp {{ number_format($gear->harga_sewa_per_hari, 0, ',', '.') }}</td>
                    <td>{{ $gear->stok }}</td>
                    <td>
                        <span class="badge {{ $gear->kondisi === 'baik' ? 'badge-success' : 'badge-warning' }}">
                            {{ $gear->kondisi === 'baik' ? 'Baik' : 'Perlu Servis' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('gears.show', $gear->id) }}">Detail</a> |
                        <a href="{{ route('gears.edit', $gear->id) }}">Edit</a> |
                        <form class="inline" action="{{ route('gears.destroy', $gear->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8">Belum ada data alat outdoor.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $gears->links() }}
@endsection