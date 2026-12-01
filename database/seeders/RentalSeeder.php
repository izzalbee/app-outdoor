<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Gear;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::where('status', 'aktif')->pluck('id');
        $users = User::pluck('id');
        $gears = Gear::where('kondisi', 'baik')->where('stok', '>=', 2)->get();

        if ($customers->isEmpty() || $users->isEmpty() || $gears->count() < 2) {
            return;
        }

        for ($i = 1; $i <= 12; $i++) {
            $tanggalSewa = Carbon::today()->subDays(rand(1, 10));
            $lamaSewa = rand(2, 4);
            $rencanaKembali = $tanggalSewa->copy()->addDays($lamaSewa);
            $isDikembalikan = $i <= 7;

            $rental = Rental::create([
                'kode_transaksi' => 'RNT-' . now()->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'customer_id' => $customers->random(),
                'user_id' => $users->random(),
                'tanggal_sewa' => $tanggalSewa->toDateString(),
                'tanggal_rencana_kembali' => $rencanaKembali->toDateString(),
                'tanggal_dikembalikan' => $isDikembalikan ? $rencanaKembali->toDateString() : null,
                'total_biaya' => 0,
                'denda' => 0,
                'status' => $isDikembalikan ? 'dikembalikan' : 'disewa',
            ]);

            $selectedGears = $gears->random(rand(1, 2));
            $grandTotal = 0;

            foreach ($selectedGears as $gear) {
                if ($gear->stok < 1) {
                    continue;
                }

                $qty = 1;
                $subtotal = $gear->harga_sewa_per_hari * $qty * $lamaSewa;
                $grandTotal += $subtotal;

                $rental->rentalItems()->create([
                    'gear_id' => $gear->id,
                    'jumlah' => $qty,
                    'harga_satuan' => $gear->harga_sewa_per_hari,
                    'subtotal' => $subtotal,
                ]);

                if (! $isDikembalikan) {
                    $gear->decrement('stok', $qty);
                }
            }

            $rental->update(['total_biaya' => $grandTotal]);
        }
    }
}