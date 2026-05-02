<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Sparepart;
use App\Models\Service;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return $this->adminDashboard();
        } elseif ($role === 'owner') {
            return $this->ownerDashboard();
        } elseif ($role === 'mekanik') {
            return $this->mekanikDashboard();
        } elseif ($role === 'kasir') {
            return $this->kasirDashboard();
        }

        // Default for customer or others
        return redirect()->route('booking.index');
    }

    private function adminDashboard()
    {
        $transaksi = Transaction::with(['booking.user', 'booking.vehicle'])->latest()->limit(5)->get();
        $booking = Booking::with(['user', 'vehicle'])->latest()->limit(5)->get();
        $payment = Payment::with('transaction.booking.user')->latest()->limit(5)->get();

        return view('admin', [
            'totalCustomer' => User::where('role', 'customer')->count(),
            'totalTransaksi' => Transaction::count(),
            'totalPendapatan' => Payment::sum('amount_paid'),
            'totalKendaraan' => Vehicle::count(),
            'totalBooking' => Booking::count(),
            'totalSparepart' => Sparepart::count(),
            'totalService'   => Service::count(),

            'transaksi' => $transaksi,
            'booking' => $booking,
            'payment' => $payment,
            'stats' => [
                'transaksi' => Transaction::count(),
                'customer' => User::where('role', 'customer')->count(),
                'booking' => Booking::count(),
                'sparepart' => Sparepart::count(),
                'service' => Service::count(),
                'kendaraan' => Vehicle::count(),
            ]
        ]);
    }

    private function ownerDashboard()
    {
        return view('owner.index', [
            'totalPendapatan' => Payment::sum('amount_paid'),
            'totalCustomer'   => User::where('role', 'customer')->count(),
            'totalBooking'    => Booking::count(),
            'totalTransaksi'  => Transaction::count(),
            'transaksi'       => Transaction::with(['booking.user', 'payments'])->latest()->limit(5)->get(),
        ]);
    }

    private function mekanikDashboard()
    {
        $myBookings = Booking::with(['user', 'vehicle'])
            ->where('mechanic_id', auth()->id())
            ->whereIn('status', ['pending', 'dikerjakan'])
            ->latest()
            ->get();

        return view('mekanik.index', [
            'pendingBookings' => Booking::where('mechanic_id', auth()->id())->where('status', 'pending')->count(),
            'ongoingBookings' => Booking::where('mechanic_id', auth()->id())->where('status', 'dikerjakan')->count(),
            'completedToday'  => Booking::where('mechanic_id', auth()->id())
                                ->where('status', 'selesai')
                                ->whereDate('updated_at', Carbon::today())
                                ->count(),
            'myBookings'      => $myBookings,
        ]);
    }

    private function kasirDashboard()
    {
        return view('kasir.index', [
            'incomeToday' => Payment::whereDate('created_at', Carbon::today())->sum('amount_paid'),
            'unpaidCount' => Transaction::doesntHave('payments')->count(),
            'paidToday'   => Transaction::has('payments')->whereDate('updated_at', Carbon::today())->count(),
            'pendingTransactions' => Transaction::with(['booking.user', 'booking.vehicle'])->doesntHave('payments')->latest()->limit(5)->get(),
            'completedBookings'   => Booking::with(['user', 'vehicle'])->where('status', 'selesai')->latest()->limit(5)->get(),
        ]);
    }
}