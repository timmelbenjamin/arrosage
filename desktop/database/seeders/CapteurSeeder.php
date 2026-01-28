<?php

namespace Database\Seeders;

use App\Models\Capteur;
use Illuminate\Database\Seeder;

class CapteurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 capteurs
        Capteur::factory(20)->create();
    }
}
