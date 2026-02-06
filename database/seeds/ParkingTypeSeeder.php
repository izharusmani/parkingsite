<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ParkingType;

class ParkingTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = ['MLCP (multi level car parking)', 'Gated Parking', 'Road Side Parking'];
        
        foreach ($types as $type) {
            ParkingType::create(['name' => $type, 'description' => $type . ' parking area.']);
        }
    }
}
