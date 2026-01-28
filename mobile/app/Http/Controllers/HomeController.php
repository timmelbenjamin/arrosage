<?php

namespace App\Http\Controllers;

use App\Models\Capteur;
use App\Models\Zone;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $zones = Zone::with('sousZones.stations')->get();
        $capteurs = Capteur::all(); // Récupère tous les capteurs en base
        return view('accueil', compact('zones', 'capteurs'));
    }
}
