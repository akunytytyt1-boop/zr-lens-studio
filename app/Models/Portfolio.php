<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    // Mengizinkan kolom ini diisi
    protected $fillable = ['title', 'category', 'image_path', 'description'];
}