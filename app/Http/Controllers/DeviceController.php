<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;

class DeviceController extends Controller
{
    // app/Http/Controllers/DeviceController.php (Tambahkan method ini)

public function getControlStatus($device_id)
{
    $device = Device::find($device_id);

    if (!$device) { return response()->json(['status' => 'ERROR', 'relay' => 0], 404); }

    // Jika waktu akses habis, setel ke OFF
    if ($device->access_until && now()->isAfter($device->access_until)) {
        $device->is_relay_on = false;
        $device->save();
    }

    // Mengembalikan status relay (1 atau 0)
    return response()->json([
        'status' => 'OK',
        'is_relay_on' => (int) $device->is_relay_on, 
        'message' => $device->is_relay_on ? 'ON' : 'OFF'
    ]);
}
}
