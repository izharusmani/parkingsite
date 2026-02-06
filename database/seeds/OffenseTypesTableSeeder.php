<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OffenseType;

class OffenseTypesTableSeeder extends Seeder
{
    public function run()
    {
        $offenseTypes = [
            ['name' => 'No Parking', 'description' => 'Vehicle parked in a no-parking zone'],
            ['name' => 'Double Parking', 'description' => 'Vehicle parked beside another parked vehicle'],
            ['name' => 'Blocking Driveway', 'description' => 'Vehicle obstructing driveway access'],
            ['name' => 'Fire Lane Violation', 'description' => 'Vehicle parked in a fire lane'],
            ['name' => 'Expired Meter', 'description' => 'Vehicle parked at a meter that has expired'],
        ];

        foreach ($offenseTypes as $type) {
            OffenseType::create($type);
        }
    }
}


