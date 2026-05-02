<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $data = Payment::with('transaction')->get();
        return view('payment.index', compact('data'));
    }

    public function create()
    {
        $transaksi = Transaction::all();
        return view('payment.create', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required',
            'amount_paid' => 'required|numeric'
        ]);

        Payment::create($request->all());

        return redirect()->route('payment.index')
            ->with('success', 'Payment berhasil ditambahkan');
    }

    public function show($id)
    {
        $payment = Payment::with('transaction')->findOrFail($id);
        return view('payment.show', compact('payment'));
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $transaksi = Transaction::all();

        return view('payment.edit', compact('payment', 'transaksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'transaction_id' => 'required',
            'amount_paid' => 'required|numeric'
        ]);

        Payment::findOrFail($id)->update($request->all());

        return redirect()->route('payment.index')
            ->with('success', 'Payment berhasil diupdate');
    }

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();

        return redirect()->route('payment.index')
            ->with('success', 'Payment berhasil dihapus');
    }
}