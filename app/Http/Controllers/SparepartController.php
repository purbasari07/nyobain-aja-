<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sparepart;

class SparepartController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
        $data = Sparepart::all();
        return view('sparepart.index', compact('data'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('sparepart.create');
    }

    /**
     * Store data
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'stock' => 'required|integer',
            'price' => 'required|integer',
        ]);

        Sparepart::create([
            'name' => $request->name,
            'brand' => $request->brand,
            'stock' => $request->stock,
            'price' => $request->price,
        ]);

        return redirect()->route('sparepart.index')
            ->with('success', 'Sparepart berhasil ditambahkan');
    }

    /**
     * Show edit form
     */
    public function edit(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        return view('sparepart.edit', compact('sparepart'));
    }

    /**
     * Update data
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'stock' => 'required|integer',
            'price' => 'required|integer',
        ]);

        $sparepart = Sparepart::findOrFail($id);

        $sparepart->update([
            'name' => $request->name,
            'brand' => $request->brand,
            'stock' => $request->stock,
            'price' => $request->price,
        ]);

        return redirect()->route('sparepart.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Delete data
     */
    public function destroy(string $id)
    {
        $sparepart = Sparepart::findOrFail($id);
        $sparepart->delete();

        return redirect()->route('sparepart.index')
            ->with('success', 'Data berhasil dihapus');
    }
}