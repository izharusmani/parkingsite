<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role; // ✅ Add this to import the Role model

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::insert([
            ['name' => 'Admin'],
            ['name' => 'Parking Manager'],
            ['name' => 'Parking Owner'],
            ['name' => 'Parking User'],
            ['name' => 'Cash Collector'],
        ]);
    }
}
