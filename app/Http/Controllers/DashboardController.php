<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $baseUrl = config('services.internal_api.base_url');
        $stats = null;
        $errorMessage = null;

        try {
            $response = Http::timeout(5)->acceptJson()->get("{$baseUrl}/api/stats");

            if ($response->successful()) {
                $stats = $response->json();
            } else {
                $errorMessage = 'Gagal mengambil statistik dari API (Status: ' . $response->status() . ').';
            }
        } catch (ConnectionException $e) {
            $errorMessage = 'Server API internal tidak dapat dijangkau. Pastikan server port 8011 berjalan.';
        }

        return view('dashboard', compact('stats', 'errorMessage'));
    }
}