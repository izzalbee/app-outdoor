<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGearRequest;
use App\Models\Category;
use App\Models\Gear;
use Illuminate\Http\Request;

class GearController extends Controller
{
    public function index()
    {
        $gears = Gear::with('category')->paginate(10);

        return view('gears.index', compact('gears'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('gears.create', compact('categories'));
    }

    public function store(StoreGearRequest $request)
    {
        $validated = $request->validated();
        Gear::create($validated);

        return redirect()->route('gears.index')
            ->with('success', "Alat \"{$validated['nama_alat']}\" berhasil ditambahkan.");
    }

    public function show(string $id)
    {
        $gear = Gear::with('category')->findOrFail($id);

        return view('gears.show', compact('gear'));
    }

    public function edit(string $id)
    {
        $gear = Gear::findOrFail($id);
        $categories = Category::all();

        return view('gears.edit', compact('gear', 'categories'));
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

        return redirect()->route('gears.index')
            ->with('success', "Alat \"{$validated['nama_alat']}\" berhasil diperbarui.");
    }

    public function destroy(string $id)
    {
        $gear = Gear::findOrFail($id);
        $gear->delete();

        return redirect()->route('gears.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }
}