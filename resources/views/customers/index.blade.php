@extends('layouts.app')

@section('title', 'Daftar Penyewa')

@section('content')
    <h1>Daftar Penyewa</h1>
    <p><a href="{{ route('customers.create') }}" class="btn">+ Tambah Penyewa</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIK/NIM</th>
                <th>Email</th>
                <th>No. Telepon</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->nama }}</td>
                    <td>{{ $customer->nik_atau_nim }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->nomor_telepon }}</td>
                    <td>
                        <span class="badge {{ $customer->status === 'aktif' ? 'badge-success' : 'badge-danger' }}">
                            {{ ucfirst($customer->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('customers.show', $customer->id) }}">Detail</a> |
                        <a href="{{ route('customers.edit', $customer->id) }}">Edit</a> |
                        <form class="inline" action="{{ route('customers.destroy', $customer->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data penyewa.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $customers->links() }}
@endsection