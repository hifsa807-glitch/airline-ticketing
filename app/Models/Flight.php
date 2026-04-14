<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

        use App\Models\Airport;   

class Flight extends Model
{
    protected $fillable = [
    'flight_number',
    'source_airport_id',
    'destination_airport_id',
    'departure_time',
    'arrival_time',
    'price',
    'total_seats',
    'available_seats'
];

public function bookings()
    {
        return $this->hasMany(Booking::class);
        }

public function fromAirport()
{
    return $this->belongsTo(Airport::class, 'source_airport_id');
}

public function toAirport()
{
    return $this->belongsTo(Airport::class, 'destination_airport_id');
}
}