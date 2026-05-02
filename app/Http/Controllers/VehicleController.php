<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $query = Vehicle::with('customer');
        
        if (auth()->user()->role === 'customer') {
            $query->whereHas('customer', function($q) {
                $q->where('user_id', auth()->id());
            });
        }

        $data = $query->get();
        return view('vehicle.index', compact('data'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('vehicle.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'year'          => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|max:20|unique:vehicles,license_plate',
            'color'         => 'nullable|string|max:50',
        ]);

        $data = $request->all();

        // Jika customer input sendiri
        if (auth()->user()->role === 'customer') {
            $customer = Customer::where('user_id', auth()->id())->first();
            if (!$customer) {
                // Buat profil customer jika belum ada
                $customer = Customer::create([
                    'user_id' => auth()->id(),
                    'nama' => auth()->user()->name,
                ]);
            }
            $data['customer_id'] = $customer->id;
        }

        Vehicle::create($data);

        return redirect()->route('vehicle.index')->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function show($id)
    {
        $vehicle = Vehicle::with(['user', 'customer', 'bookings'])->findOrFail($id);

        if (auth()->user()->role === 'customer' && $vehicle->user_id !== auth()->id()) {
            abort(403);
        }

        return view('vehicle.show', compact('vehicle'));
    }

    public function edit($id)
    {
        $vehicle = Vehicle::with('customer')->findOrFail($id);

        // Ownership check for customer
        if (auth()->user()->role === 'customer' && ($vehicle->customer->user_id ?? null) !== auth()->id()) {
            abort(403, 'Anda tidak diizinkan mengakses kendaraan ini.');
        }

        $customers = Customer::all();
        return view('vehicle.edit', compact('vehicle', 'customers'));
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::with('customer')->findOrFail($id);

        // Ownership check for customer
        if (auth()->user()->role === 'customer' && ($vehicle->customer->user_id ?? null) !== auth()->id()) {
            abort(403, 'Anda tidak diizinkan mengubah kendaraan ini.');
        }
        
        $request->validate([
            'brand'         => 'required|string|max:255',
            'model'         => 'required|string|max:255',
            'year'          => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|max:20|unique:vehicles,license_plate,' . $id,
            'color'         => 'nullable|string|max:50',
        ]);

        $vehicle->update($request->all());

        return redirect()->route('vehicle.index')->with('success', 'Kendaraan berhasil diupdate');
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::with('customer')->findOrFail($id);

        // Ownership check for customer
        if (auth()->user()->role === 'customer' && ($vehicle->customer->user_id ?? null) !== auth()->id()) {
            abort(403, 'Anda tidak diizinkan menghapus kendaraan ini.');
        }

        $vehicle->delete();
        return redirect()->route('vehicle.index')->with('success', 'Kendaraan berhasil dihapus');
    }
}