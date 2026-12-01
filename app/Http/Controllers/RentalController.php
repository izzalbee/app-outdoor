<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Gear;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['customer', 'user', 'rentalItems.gear'])
            ->latest()
            ->paginate(10);

        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'aktif')->get();
        $gears = Gear::where('kondisi', 'baik')->where('stok', '>', 0)->get();

        return view('rentals.create', compact('customers', 'gears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|integer|exists:customers,id',
            'tanggal_sewa' => 'required|date',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'items' => 'required|array|min:1',
            'items.*.gear_id' => 'required|integer|exists:gears,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            'customer_id.required' => 'Penyewa wajib dipilih.',
            'tanggal_sewa.required' => 'Tanggal sewa wajib diisi.',
            'tanggal_rencana_kembali.required' => 'Tanggal rencana kembali wajib diisi.',
            'tanggal_rencana_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal sewa.',
            'items.required' => 'Minimal harus memilih 1 alat untuk disewa.',
            'items.min' => 'Minimal harus memilih 1 alat untuk disewa.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $lamaSewa = max(1, Carbon::parse($validated['tanggal_sewa'])
                    ->diffInDays(Carbon::parse($validated['tanggal_rencana_kembali'])));

                $rental = Rental::create([
                    'kode_transaksi' => 'RNT-' . now()->format('YmdHis'),
                    'customer_id' => $validated['customer_id'],
                    'user_id' => auth()->id(),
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
                        throw new \Exception("Stok {$gear->nama_alat} tidak mencukupi (tersisa {$gear->stok} unit).");
                    }

                    $subtotal = $gear->harga_sewa_per_hari * $item['jumlah'] * $lamaSewa;
                    $grandTotal += $subtotal;

                    $rental->rentalItems()->create([
                        'gear_id' => $gear->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $gear->harga_sewa_per_hari,
                        'subtotal' => $subtotal,
                    ]);

                    $gear->decrement('stok', $item['jumlah']);
                }

                $rental->update(['total_biaya' => $grandTotal]);
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('rentals.index')
            ->with('success', 'Transaksi penyewaan berhasil dibuat dan stok alat telah diperbarui.');
    }

    public function show(string $id)
    {
        $rental = Rental::with(['customer', 'user', 'rentalItems.gear'])->findOrFail($id);

        return view('rentals.show', compact('rental'));
    }

    public function edit(string $id)
    {
        $rental = Rental::with(['customer', 'user', 'rentalItems.gear'])->findOrFail($id);

        return view('rentals.edit', compact('rental'));
    }

    public function update(Request $request, string $id)
    {
        $rental = Rental::findOrFail($id);

        $validated = $request->validate([
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_sewa',
            'status' => 'required|in:disewa,dikembalikan,terlambat',
        ]);

        $rental->update($validated);

        return redirect()->route('rentals.index')
            ->with('success', 'Data transaksi penyewaan berhasil diperbarui.');
    }

    public function kembalikan(string $id)
    {
        $rental = Rental::with('rentalItems.gear')->findOrFail($id);

        if ($rental->status === 'dikembalikan') {
            return back()->with('error', 'Transaksi ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($rental) {
            $tanggalKembaliAktual = Carbon::today();
            $rencanaKembali = Carbon::parse($rental->tanggal_rencana_kembali);

            // Hitung keterlambatan (denda Rp 15.000 per hari keterlambatan)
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

        return redirect()->route('rentals.index')
            ->with('success', 'Alat telah dikembalikan dan stok berhasil dipulihkan.');
    }

    public function destroy(string $id)
    {
        $rental = Rental::with('rentalItems.gear')->findOrFail($id);

        DB::transaction(function () use ($rental) {
            // Kembalikan stok jika transaksi yang dihapus belum dikembalikan
            if ($rental->status !== 'dikembalikan') {
                foreach ($rental->rentalItems as $item) {
                    $item->gear->increment('stok', $item->jumlah);
                }
            }

            $rental->rentalItems()->delete();
            $rental->delete();
        });

        return redirect()->route('rentals.index')
            ->with('success', 'Transaksi penyewaan berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $baseUrl = config('services.internal_api.base_url');
        $page = $request->query('page', 1);
        $rentals = [];
        $meta = null;
        $errorMessage = null;

        try {
            $response = Http::timeout(5)->acceptJson()->get("{$baseUrl}/api/rentals", [
                'page' => $page,
            ]);

            if ($response->successful()) {
                $json = $response->json();
                $rentals = $json['data'] ?? [];
                $meta = $json['meta'] ?? null;
            } else {
                $errorMessage = 'Gagal mengambil laporan transaksi dari API.';
            }
        } catch (ConnectionException $e) {
            $errorMessage = 'Server API internal tidak dapat dijangkau. Pastikan server port 8011 berjalan.';
        }

        return view('rentals.report', compact('rentals', 'meta', 'errorMessage'));
    }
}