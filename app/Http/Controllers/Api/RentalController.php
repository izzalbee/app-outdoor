<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RentalResource;
use App\Models\Gear;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['customer', 'user', 'rentalItems.gear'])
            ->latest()
            ->paginate(10);

        return RentalResource::collection($rentals);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'user_id' => 'required|integer|exists:users,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'items' => 'required|array|min:1',
            'items.*.gear_id' => 'required|integer|exists:gears,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            $rental = DB::transaction(function () use ($validated) {
                $lamaSewa = max(1, Carbon::parse($validated['tanggal_sewa'])
                    ->diffInDays(Carbon::parse($validated['tanggal_rencana_kembali'])));

                $newRental = Rental::create([
                    'kode_transaksi' => 'RNT-' . now()->format('YmdHis'),
                    'customer_id' => $validated['customer_id'],
                    'user_id' => $validated['user_id'],
                    'tanggal_sewa' => $validated['tanggal_sewa'],
                    'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                    'total_biaya' => 0,
                    'denda' => 0,
                    'status' => 'disewa',
                ]);

                $grandTotal = 0;

                foreach ($validated['items'] as $item) {
                    $gear = Gear::lockForUpdate()->findOrFail($item['gear_id']);

                    if ($gear->stok < $item['jumlah']) {
                        throw new \Exception("Stok {$gear->nama_alat} tidak mencukupi.");
                    }

                    $subtotal = $gear->harga_sewa_per_hari * $item['jumlah'] * $lamaSewa;
                    $grandTotal += $subtotal;

                    $newRental->rentalItems()->create([
                        'gear_id' => $gear->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $gear->harga_sewa_per_hari,
                        'subtotal' => $subtotal,
                    ]);

                    $gear->decrement('stok', $item['jumlah']);
                }

                $newRental->update(['total_biaya' => $grandTotal]);

                return $newRental;
            });
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $rental->refresh()->load(['customer', 'user', 'rentalItems.gear']);

        return (new RentalResource($rental))->response()->setStatusCode(201);
    }

    public function kembalikan(string $id)
    {
        $rental = Rental::with(['customer', 'user', 'rentalItems.gear'])->findOrFail($id);

        if ($rental->status === 'dikembalikan') {
            return response()->json(['message' => 'Transaksi ini sudah dikembalikan.'], 422);
        }

        DB::transaction(function () use ($rental) {
            $tanggalKembaliAktual = Carbon::today();
            $rencanaKembali = Carbon::parse($rental->tanggal_rencana_kembali);

            $hariTerlambat = $tanggalKembaliAktual->greaterThan($rencanaKembali)
                ? $rencanaKembali->diffInDays($tanggalKembaliAktual)
                : 0;
            $denda = $hariTerlambat * 15000;

            $rental->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => $tanggalKembaliAktual->toDateString(),
                'denda' => $denda,
            ]);

            foreach ($rental->rentalItems as $item) {
                $item->gear->increment('stok', $item->jumlah);
            }
        });

        $rental->refresh()->load(['customer', 'user', 'rentalItems.gear']);

        return new RentalResource($rental);
    }
}