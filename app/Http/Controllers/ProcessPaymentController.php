<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

class ProcessPaymentController extends Controller
{
    public function __invoke(Request $request)
    {
          // Validasi input amount
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        // 2. SIMPAN TRANSAKSI AWAL DI DATABASE
        $transaction = Transaction::create([
            'inv_number' => 'INV-' . time() . rand(100, 999),
            'amount' => $request->amount,
            'status' => 'CREATED'
        ]);

        // 3. KONFIGURASI DAN PANGGIL MIDTRANS CORE API
        
        $serverKey = env('MIDTRANS_SERVER_KEY');
        // Wajib: Base64 encode 'ServerKey:'
       $base64Auth = base64_encode($serverKey . ':');


        
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . $base64Auth
        ])->post('https://api.sandbox.midtrans.com/v2/charge', [
            'payment_type' => 'qris', // Pilih 'qris' untuk QR Code
            'transaction_details' => [
                'order_id' => $transaction->inv_number,
                'gross_amount' => $transaction->amount
            ],
            // Atribut wajib untuk QRIS
            'qris' => [
                'acquirer' => 'gopay' 
            ]
        ]);

 if ($response->successful() && $response->json('status_code') == '201') {
    
    $qrCodeUrl = $response->json('qr_url'); // Gunakan key qr_url yang benar
    
    if (!$qrCodeUrl) {
        // fallback cek actions jika ada
        $actions = $response->json('actions', []);
        foreach ($actions as $action) {
            if (isset($action['name']) && $action['name'] === 'generate-qr-code') {
                $qrCodeUrl = $action['url'];
                break;
            }
        }
    }

    $transaction->update([
        'status' => 'PENDING',
        'midtrans_transaction_id' => $response->json('transaction_id')
    ]);

    return view('pay', [
        'qrUrl' => $qrCodeUrl,
        'amount' => $transaction->amount
    ]);
}

        
        // 5. PENANGANAN KEGAGALAN (FAIL OVER)
        return response()->json([
            'message' => 'Gagal menghubungi Midtrans atau transaksi ditolak.',
            'midtrans_message' => $response->json('status_message') ?? $response->body(),
            'status_code' => $response->status()
        ], $response->status() ?: 500);
    }
}