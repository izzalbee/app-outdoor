<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGearRequest;
use App\Http\Resources\GearResource;
use App\Models\Gear;
use Illuminate\Http\Request;

class GearController extends Controller
{
    public function index(Request $request)
    {
        $query = Gear::with('category');

        if ($request->filled('nama_alat')) {
            $query->where('nama_alat', 'like', '%' . $request->query('nama_alat') . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        $gears = $query->paginate(10);

        return GearResource::collection($gears);
    }

    public function store(StoreGearRequest $request)
    {
        $gear = Gear::create($request->validated());

        return (new GearResource($gear->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $gear = Gear::with('category')->findOrFail($id);

        return new GearResource($gear);
    }

    public function update(Request $request, string $id)
    {
        $gear = Gear::findOrFail($id);

        $validated = $request->validate([
            'kode_alat' => 'required|string|max:30|unique:gears,kode_alat,' . $gear->id,
            'nama_alat' => 'required|string|max:150',
            'merk' => 'required|string|max:100',
            'harga_sewa_per_hari' => 'required|integer|min:1000',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,perlu_servis',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

        $gear->update($validated);

        return new GearResource($gear->load('category'));
    }

    public function destroy(string $id)
    {
        $gear = Gear::findOrFail($id);
        $gear->delete();

        return response()->json(['message' => 'Data alat berhasil dihapus.']);
    }
}