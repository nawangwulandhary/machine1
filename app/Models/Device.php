<?php
// app/Models/Device.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// Pastikan fillable diatur
class Device extends Model
{
    protected $fillable = ['is_relay_on', 'name', 'access_until']; 
}