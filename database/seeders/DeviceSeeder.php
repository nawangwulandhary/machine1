<?php

namespace Database\Seeders;
use App\Models\Device;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run()
    {
        Device::create([
            'id' => 1, // Pastikan ID 1 ada
            'is_relay_on' => false,
            'access_until' => null,
        ]);
    }
}
