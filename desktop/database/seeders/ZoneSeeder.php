<?php

namespace Database\Seeders;

use App\Models\Zone;
use App\Models\SousZone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Zone::factory(3)->create();
    }
}
