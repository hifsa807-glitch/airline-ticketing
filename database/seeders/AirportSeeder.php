<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirportSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('airports')->insert([
    [
        'name' => 'Jinnah International Airport',
        'city' => 'Karachi',
        'country' => 'Pakistan'
    ],
    [
        'name' => 'Allama Iqbal International Airport',
        'city' => 'Lahore',
        'country' => 'Pakistan'
    ],
    [
        'name' => 'Islamabad International Airport',
        'city' => 'Islamabad',
        'country' => 'Pakistan'
    ],
]);
    }
}