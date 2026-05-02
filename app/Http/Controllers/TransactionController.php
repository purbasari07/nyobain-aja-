<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Booking;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\MidtransService;

class TransactionController extends Controller
{
    public function index()
    {
        $query = Transaction::with(['booking.user', 'booking.vehicle', 'user', 'payments']);

        if (Auth::user()->role === 'customer') {
            $query->whereHas('booking', function ($q) {
                $q->where('user_id', Auth::id());
            });
        }

        $data = $query->latest()->get();

        return view('transaksi.index', compact('data'));
    }

    public function create()
    {
        $bookings = Booking::with(['user', 'vehicle', 'services']) // 🔥 WAJIB
            ->where('status', 'selesai')
            ->whereDoesntHave('transaction')
            ->get();

        $spareparts = Sparepart::all();

        return view('transaksi.create', compact('bookings', 'spareparts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        // 🔥 total service
        $totalService = $request->booking_id
            ? ($request->total_service ?? 0)
            : ($request->total_service_manual ?? 0);

        // 🔥 total sparepart
        $totalSpare = collect($request->subtotal)->sum();

        // 🔥 simpan transaksi
        $transaction = Transaction::create([
            'booking_id'      => $request->booking_id,
            'user_id'         => Auth::id(),
            'total_service'   => $totalService,
            'total_sparepart' => $totalSpare,
            'grand_total'     => $totalService + $totalSpare,
        ]);

        // 🔥 simpan pivot sparepart
        if ($request->sparepart_id) {
            foreach ($request->sparepart_id as $i => $id) {

                if (!$id) continue;

                $transaction->spareparts()->attach($id, [
                    'qty'      => $request->qty[$i] ?? 0,
                    'price'    => $request->price[$i] ?? 0,
                    'subtotal' => $request->subtotal[$i] ?? 0,
                ]);
            }
        }

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dibuat');
    }

    public function show(int $id)
    {
        $transaction = Transaction::with([
            'booking.user',
            'booking.vehicle',
            'user',
            'payments',
            'spareparts'
        ])->findOrFail($id);

        return view('transaksi.show', compact('transaction'));
    }

    public function pay(int $id, MidtransService $midtransService)
    {
        $transaction = Transaction::with('booking')->findOrFail($id);

        if ($transaction->booking && Auth::user()->role === 'customer') {
            if ($transaction->booking->user_id !== Auth::id()) {
                abort(403);
            }
        }

        $snapToken = $midtransService->getSnapToken($transaction);

        return view('transaksi.pay', compact('transaction', 'snapToken'));
    }

    public function destroy(int $id)
    {
        Transaction::findOrFail($id)->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}