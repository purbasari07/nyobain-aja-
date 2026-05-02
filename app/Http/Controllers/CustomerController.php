<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    // TAMPILKAN DATA
    public function index()
    {
        $data = Customer::all();
        return view('customer.index', compact('data'));
    }

    // FORM TAMBAH (optional, biar tombol "Tambah" gak error)
    public function create()
    {
        return view('customer.create');
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        Customer::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('customer.index');
    }

    // FORM EDIT
    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);
        return view('customer.edit', compact('customer'));
    }

    // UPDATE DATA
    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $customer->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('customer.index');
    }

    // DELETE DATA
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customer.index');
    }
}