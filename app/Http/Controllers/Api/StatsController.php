<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Gear;
use App\Models\Rental;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_alat' => Gear::count(),
            'total_pelanggan' => Customer::count(),
            'penyewaan_aktif' => Rental::where('status', 'disewa')->count(),
            'total_pendapatan' => Rental::sum('total_biaya') + Rental::sum('denda'),
        ]);
    }
}