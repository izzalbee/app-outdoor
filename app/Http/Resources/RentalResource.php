<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_transaksi' => $this->kode_transaksi,
            'customer' => [
                'id' => $this->customer?->id,
                'nama' => $this->customer?->nama,
            ],
            'petugas' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'tanggal_sewa' => $this->tanggal_sewa,
            'tanggal_rencana_kembali' => $this->tanggal_rencana_kembali,
            'tanggal_dikembalikan' => $this->tanggal_dikembalikan,
            'total_biaya' => $this->total_biaya,
            'denda' => $this->denda,
            'status' => $this->status,
            'items' => $this->rentalItems->map(fn ($item) => [
                'id' => $item->gear?->id,
                'nama_alat' => $item->gear?->nama_alat,
                'jumlah' => $item->jumlah,
                'harga_satuan' => $item->harga_satuan,
                'subtotal' => $item->subtotal,
            ]),
        ];
    }
}