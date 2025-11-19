<?php
// app/Http/Controllers/NotificationController.php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Device; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $grossAmount = number_format($request->gross_amount, 2, '.', ''); // Contoh: 10000.00
        
        // Menghitung signature lokal menggunakan gross_amount yang sudah diformat
        $localSignature = hash('sha512', $request->order_id . $request->status_code . $grossAmount . $serverKey);
        // $localSignature = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($localSignature !== $request->signature_key) { return response('Invalid Signature', 403); }

        $transaction = Transaction::where('inv_number', $request->order_id)->first();
        if (!$transaction) { return response('Transaction Not Found', 404); }

        $deviceIdToControl = 1; // Asumsi kontrol Device ID 1

        try {
            DB::beginTransaction();

            if ($request->transaction_status === 'settlement' && $transaction->status !== 'PAID') {
                
                // 1. Update Status Pembayaran
                $transaction->update(['status' => 'PAID']);
                
                // 2. KONTROL DEVICE: Setel status ON
                $device = Device::find($deviceIdToControl);
                if ($device) {
                    $device->is_relay_on = true; 
                    $device->access_until = now()->addSecond(12); // Akses 10 menit
                    $device->save();
                }
            } elseif ($request->transaction_status === 'expire' || $request->transaction_status === 'cancel') {
                 // Pembayaran Gagal: Pastikan relay mati jika sudah aktif
                $transaction->update(['status' => 'FAILED']);
                $device = Device::find($deviceIdToControl);
                if ($device) {
                    $device->is_relay_on = false; 
                    $device->save();
                }
            }
            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return response('Database Error', 500); 
        }

        return response('OK', 200);
    }
}