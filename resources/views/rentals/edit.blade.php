@extends('layouts.app')

@section('title', 'Edit Transaksi Penyewaan')

@section('content')
    <h1>Edit Transaksi: {{ $rental->kode_transaksi }}</h1>
    <p><a href="{{ route('rentals.index') }}">← Kembali ke daftar penyewaan</a></p>

    <p><strong>Penyewa:</strong> {{ $rental->customer->nama }}</p>

    <form action="{{ route('rentals.update', $rental->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="tanggal_sewa" value="{{ $rental->tanggal_sewa }}">

        <div class="form-group">
            <label for="tanggal_rencana_kembali">Tanggal Rencana Kembali</label>
            <input type="date" name="tanggal_rencana_kembali" id="tanggal_rencana_kembali" value="{{ old('tanggal_rencana_kembali', $rental->tanggal_rencana_kembali) }}">
            @error('tanggal_rencana_kembali') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="disewa" @selected(old('status', $rental->status) == 'disewa')>Disewa</option>
                <option value="dikembalikan" @selected(old('status', $rental->status) == 'dikembalikan')>Dikembalikan</option>
                <option value="terlambat" @selected(old('status', $rental->status) == 'terlambat')>Terlambat</option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn" style="margin-top: 16px;">Perbarui</button>
    </form>
@endsection