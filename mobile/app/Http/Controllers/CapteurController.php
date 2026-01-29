<?php

namespace App\Http\Controllers;

use App\Models\Capteur;
use App\Models\Station; 
use Illuminate\Http\Request;

class CapteurController extends Controller
{
    public function index()
    {
        $capteurs = Capteur::all();
        return view('capteurs.index', compact('capteurs'));
    }

    public function show(Capteur $capteur)
    {
        $capteur->load(['sousZone', 'stations']);

        $stationsDisponibles = [];
        
        if ($capteur->sousZone) {
            $stationsDisponibles = Station::where('sous_zones_id', $capteur->sousZone->id)->get();
        }

        return view('capteurs.show', compact('capteur', 'stationsDisponibles'));
    }

    public function associerStations(Request $request, Capteur $capteur)
    {
        Station::where('id_capteur', $capteur->id)->update(['id_capteur' => null]);

        if ($request->has('stations')) {
            Station::whereIn('id', $request->stations)->update(['id_capteur' => $capteur->id]);
        }

        return redirect()->back()->with('success', 'Stations associées avec succès !');
    }
}
