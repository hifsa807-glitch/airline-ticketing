<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bookings')->insert([
            [
                'user_id' => 1,
                'flight_id' => 1,
                'booking_date' => now(),
            ],
            [
                'user_id' => 2,
                'flight_id' => 2,
                'booking_date' => now(),
            ],
        ]);
    }
}