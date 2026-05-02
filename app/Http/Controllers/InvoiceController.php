<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class InvoiceController extends Controller
{
    public function print($id)
    {
        $transaction = Transaction::with(['booking.user', 'booking.vehicle', 'user', 'payments', 'booking.services', 'spareparts'])->findOrFail($id);
        
        // Authorization check
        if (auth()->user()->role === 'customer' && $transaction->booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('transaksi.invoice', compact('transaction'));
    }
}
