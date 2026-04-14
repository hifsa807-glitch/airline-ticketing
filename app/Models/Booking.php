<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
 protected $fillable = [
    'user_id',
    'flight_id',
    'passenger_name',
    'passenger_email',
    'passenger_phone',
    'seats_booked',
    'total_price',
    'status',
    
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }
}