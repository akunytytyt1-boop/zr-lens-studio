<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Mengizinkan kolom ini diisi
    protected $fillable = [
    'client_name', 'client_phone', 'event_date', 
    'event_location', 'package_id', 'status',
    'snap_token', 'payment_status', 'total_price'
];

    // Relasi ke tabel packages
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}