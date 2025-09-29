<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Midtrans\Snap;
use Midtrans\Config;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function createTransaction(Request $request)
    {
        // ✅ Validasi data dari frontend
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'amount'   => 'required|numeric|min:1000',
        ]);

        // ✅ Generate order_id unik
        $orderId = 'ORDER-' . time() . '-' . rand(1000, 9999);

        // ✅ Simpan transaksi ke database
        $payment = Payment::create([
            'siswa_id' => $request->siswa_id,
            'amount'   => $request->amount,
            'status'   => 'pending',
            'order_id' => $orderId, // langsung simpan
        ]);

        // ✅ Konfigurasi Midtrans
        Config::$serverKey    = config('services.midtrans.serverKey');
        Config::$isProduction = config('services.midtrans.isProduction', false); // sandbox dulu
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        // ✅ Siapkan data transaksi
        $params = [
            'transaction_details' => [
                'order_id'     => $payment->order_id, // pakai order_id yang sudah disimpan
                'gross_amount' => $payment->amount,
            ],
            'customer_details' => [
                'first_name'   => $payment->siswa->nama ?? 'Orang Tua',
                'email'        => $request->email ?? 'user@example.com',
                'phone'        => $request->phone ?? '08123456789',
            ],
        ];

        // ✅ Ambil Snap Token dari Midtrans
        $snapToken = Snap::getSnapToken($params);

        return response()->json([
            'snap_token' => $snapToken,
            'order_id'   => $payment->order_id,
        ]);
    }

    public function callback(Request $request)
    {
        Log::info('Midtrans Callback:', $request->all());

        $orderId = $request->order_id ?? null;
        if ($orderId) {
            $payment = Payment::where('order_id', $orderId)->first();
            if ($payment) {
                $payment->update([
                    'status' => $request->transaction_status ?? 'unknown',
                ]);
            }
        }

        return response()->json(['message' => 'Callback received']);
    }
}
