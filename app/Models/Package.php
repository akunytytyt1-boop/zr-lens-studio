<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    // Mengizinkan kolom ini diisi
    protected $fillable = ['name', 'price', 'description'];

    // Relasi ke tabel bookings
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}