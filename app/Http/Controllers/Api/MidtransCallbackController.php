<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransCallbackController extends Controller
{
    public function handleCallback(Request $request)
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');

        try {
            $notif = new Notification();
            
            $transactionStatus = $notif->transaction_status;
            $orderId           = $notif->order_id; // Contoh format: ZR-15-1733300000
            $fraudStatus       = $notif->fraud_status;

            // Extract ID Booking dari Order ID Midtrans
            $orderParts = explode('-', $orderId);
            $bookingId  = $orderParts[1] ?? null;

            $booking = Booking::find($bookingId);
            if (!$booking) {
                return response()->json(['message' => 'Booking not found'], 404);
            }

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $booking->update(['payment_status' => 'challenge']);
                } else if ($fraudStatus == 'accept') {
                    $booking->update(['payment_status' => 'paid', 'status' => 'contacted']);
                }
            } else if ($transactionStatus == 'settlement') {
                $booking->update(['payment_status' => 'paid', 'status' => 'contacted']);
            } else if ($transactionStatus == 'pending') {
                $booking->update(['payment_status' => 'pending']);
            } else if (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $booking->update(['payment_status' => 'failed']);
            }

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}