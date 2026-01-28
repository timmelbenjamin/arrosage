<?php

namespace Database\Seeders;

use App\Models\SousZone;
use Illuminate\Database\Seeder;

class SousZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 10 sous-zones
        SousZone::factory(10)->create();
    }
}
