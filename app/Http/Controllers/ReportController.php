<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $day = $request->get('day');
        $month = $request->get('month');
        $limit = $request->get('limit', 5);

        // Filter helper
        $applyFilters = function($query, $dateColumn = 'created_at') use ($day, $month) {
            if ($day) {
                $query->whereDay($dateColumn, $day);
            }
            if ($month) {
                $query->whereMonth($dateColumn, $month);
            }
            return $query;
        };

        // 1. Service Terpopuler
        $popularServicesQuery = DB::table('booking_services')
            ->join('services', 'booking_services.service_id', '=', 'services.id')
            ->select('services.nama', DB::raw('count(*) as total'))
            ->groupBy('services.nama')
            ->orderBy('total', 'desc');
        
        $popularServices = $applyFilters($popularServicesQuery, 'booking_services.created_at')->limit($limit)->get();

        // 2. Sparepart Terlaris
        $popularSparepartsQuery = DB::table('transaction_spareparts')
            ->join('spareparts', 'transaction_spareparts.sparepart_id', '=', 'spareparts.id')
            ->select('spareparts.name', DB::raw('sum(qty) as total_qty'))
            ->groupBy('spareparts.name')
            ->orderBy('total_qty', 'desc');

        $popularSpareparts = $applyFilters($popularSparepartsQuery, 'transaction_spareparts.created_at')->limit($limit)->get();

        // 3. Pendapatan Bulanan/Harian
        $revenueDataQuery = Payment::select(
            DB::raw('DATE_FORMAT(payment_date, "%d %M %Y") as date_label'),
            DB::raw('sum(amount_paid) as total')
        )
        ->groupBy('date_label')
        ->orderBy('payment_date', 'desc');

        $revenueData = $applyFilters($revenueDataQuery, 'payment_date')->limit(10)->get()->reverse();

        // 4. Performa Mekanik
        $mechanicPerformanceQuery = Booking::join('users', 'bookings.mechanic_id', '=', 'users.id')
            ->select('users.name', DB::raw('count(*) as total_jobs'))
            ->where('bookings.status', 'selesai')
            ->groupBy('users.name')
            ->orderBy('total_jobs', 'desc');

        $mechanicPerformance = $applyFilters($mechanicPerformanceQuery, 'bookings.booking_date')->get();

        return view('owner.reports', compact('popularServices', 'popularSpareparts', 'revenueData', 'mechanicPerformance', 'day', 'month', 'limit'));
    }

    public function exportPdf(Request $request)
    {
        // Re-fetch data with same filters for PDF
        // (Similar to index but returns PDF)
        $day = $request->get('day');
        $month = $request->get('month');
        
        $applyFilters = function($query, $dateColumn = 'created_at') use ($day, $month) {
            if ($day) $query->whereDay($dateColumn, $day);
            if ($month) $query->whereMonth($dateColumn, $month);
            return $query;
        };

        $revenueData = $applyFilters(Payment::query(), 'payment_date')->sum('amount_paid');
        $totalBookings = $applyFilters(Booking::query(), 'booking_date')->count();
        $popularServices = $applyFilters(DB::table('booking_services')->join('services', 'booking_services.service_id', '=', 'services.id')->select('services.nama', DB::raw('count(*) as total'))->groupBy('services.nama'), 'booking_services.created_at')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('owner.report_pdf', [
            'revenue' => $revenueData,
            'totalBookings' => $totalBookings,
            'popularServices' => $popularServices,
            'day' => $day,
            'month' => $month
        ]);

        return $pdf->stream('Laporan_BengkelKu.pdf');
    }
}
