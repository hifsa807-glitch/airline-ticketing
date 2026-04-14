<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlightSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('flights')->insert([
            [
                'flight_no' => 'PK101',
                'from' => 'Karachi',
                'to' => 'Lahore',
                'departure_time' => now(),
                'arrival_time' => now(),
            ],
            [
                'flight_no' => 'PK202',
                'from' => 'Lahore',
                'to' => 'Islamabad',
                'departure_time' => now(),
                'arrival_time' => now(),
            ],
            [
                'flight_no' => 'PK303',
                'from' => 'Islamabad',
                'to' => 'Dubai',
                'departure_time' => now(),
                'arrival_time' => now(),
            ],
        ]);
    }
}