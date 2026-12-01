@extends('layouts.app')

@section('title', 'Buat Transaksi Penyewaan')

@section('content')
    <h1>Buat Transaksi Penyewaan</h1>
    <p><a href="{{ route('rentals.index') }}">← Kembali ke daftar penyewaan</a></p>

    <form action="{{ route('rentals.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="customer_id">Penyewa</label>
            <select name="customer_id" id="customer_id">
                <option value="">-- Pilih Penyewa --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                        {{ $customer->nama }} ({{ $customer->nik_atau_nim }})
                    </option>
                @endforeach
            </select>
            @error('customer_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <p style="margin-top: 10px; color: #4b5563;">
            <em>Petugas pencatat: <strong>{{ auth()->user()->name ?? 'Petugas' }}</strong> (otomatis dari akun login).</em>
        </p>

        <div class="form-group">
            <label for="tanggal_sewa">Tanggal Sewa</label>
            <input type="date" name="tanggal_sewa" id="tanggal_sewa" value="{{ old('tanggal_sewa', date('Y-m-d')) }}">
            @error('tanggal_sewa') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_rencana_kembali">Tanggal Rencana Kembali</label>
            <input type="date" name="tanggal_rencana_kembali" id="tanggal_rencana_kembali" value="{{ old('tanggal_rencana_kembali', date('Y-m-d', strtotime('+2 days'))) }}">
            @error('tanggal_rencana_kembali') <div class="error">{{ $message }}</div> @enderror
        </div>

        <h3 style="margin-top: 24px;">Daftar Alat yang Disewa</h3>
        @error('items') <div class="error">{{ $message }}</div> @enderror

        <table id="items-table">
            <thead>
                <tr>
                    <th>Pilih Alat</th>
                    <th style="width: 140px;">Jumlah Unit</th>
                    <th style="width: 90px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="items-body">
                <tr>
                    <td>
                        <select name="items[0][gear_id]" style="width: 100%; padding: 6px;">
                            <option value="">-- Pilih Alat Outdoor --</option>
                            @foreach ($gears as $gear)
                                <option value="{{ $gear->id }}">
                                    {{ $gear->nama_alat }} - Rp {{ number_format($gear->harga_sewa_per_hari, 0, ',', '.') }}/hari (Stok: {{ $gear->stok }})
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" name="items[0][jumlah]" value="1" min="1" style="width: 100%; padding: 6px;">
                    </td>
                    <td>
                        <button type="button" onclick="removeRow(this)">Hapus</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <p>
            <button type="button" class="btn" style="background: #0284c7;" onclick="addRow()">+ Tambah Baris Alat</button>
        </p>

        <button type="submit" class="btn" style="margin-top: 16px;">Simpan Transaksi</button>
    </form>

    <script>
        let rowIndex = 1;
        const gearOptions = `
            <option value="">-- Pilih Alat Outdoor --</option>
            @foreach ($gears as $gear)
                <option value="{{ $gear->id }}">
                    {{ $gear->nama_alat }} - Rp {{ number_format($gear->harga_sewa_per_hari, 0, ',', '.') }}/hari (Stok: {{ $gear->stok }})
                </option>
            @endforeach
        `;

        function addRow() {
            const tbody = document.getElementById('items-body');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <select name="items[${rowIndex}][gear_id]" style="width: 100%; padding: 6px;">
                        ${gearOptions}
                    </select>
                </td>
                <td>
                    <input type="number" name="items[${rowIndex}][jumlah]" value="1" min="1" style="width: 100%; padding: 6px;">
                </td>
                <td>
                    <button type="button" onclick="removeRow(this)">Hapus</button>
                </td>
            `;
            tbody.appendChild(tr);
            rowIndex++;
        }

        function removeRow(btn) {
            const tbody = document.getElementById('items-body');
            if (tbody.rows.length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 baris alat yang disewa.');
            }
        }
    </script>
@endsection