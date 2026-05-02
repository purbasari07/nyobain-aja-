<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function getSnapToken(Transaction $transaction)
    {
        // Load relationships to get the necessary data
        $transaction->loadMissing(['booking.user', 'booking.vehicle']);

        $params = [
            'transaction_details' => [
                'order_id' => 'TRX-' . $transaction->id . '-' . time(), // Unique order ID
                'gross_amount' => $transaction->grand_total,
            ],
            'customer_details' => [
                'first_name' => $transaction->booking->user->name ?? 'Customer',
                'email' => $transaction->booking->user->email ?? 'customer@example.com',
                'phone' => $transaction->booking->user->customer->no_hp ?? '081234567890',
            ],
        ];

        try {
            return Snap::getSnapToken($params);
        } catch (\Exception $e) {
            // Log the error or handle it as needed
            \Log::error('Midtrans Error: ' . $e->getMessage());
            return null;
        }
    }
}
