<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request)
    {
        $validated = $request->validated();
        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', "Penyewa \"{$validated['nama']}\" berhasil ditambahkan.");
    }

    public function show(string $id)
    {
        $customer = Customer::with(['rentals.rentalItems.gear', 'rentals.user'])->findOrFail($id);

        return view('customers.show', compact('customer'));
    }

    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nik_atau_nim' => 'required|string|max:25|unique:customers,nik_atau_nim,' . $customer->id,
            'email' => 'required|email|max:100|unique:customers,email,' . $customer->id,
            'nomor_telepon' => 'required|string|max:15',
            'alamat' => 'required|string',
            'status' => 'required|in:aktif,blacklist',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', "Data penyewa \"{$validated['nama']}\" berhasil diperbarui.");
    }

    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Data penyewa berhasil dihapus.');
    }
}