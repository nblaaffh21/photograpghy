<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'package_name', 'price', 'booking_date', 'status', 'proof_image',
    ];
}
