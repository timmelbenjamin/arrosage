<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\SousZone;
use Illuminate\Http\Request;

class StationController extends Controller
{
    /**
     * Affiche la liste des stations.
     */
    public function index()
    {
        // On récupère les stations avec leur sous-zone liée
        $stations = Station::with('sousZone')->get();

        return view('stations.index', compact('stations'));
    }

    public function create(Request $request)
    {
        $sousZones = SousZone::all();
        return view('stations.create', compact('sousZones'));
    }

    // Nouvelle méthode pour afficher le sélecteur de position
    public function selectPosition($sousZoneId)
    {
        $sousZone = SousZone::findOrFail($sousZoneId);
        return view('stations.map-selector', compact('sousZone'));
    }

    public function show(Station $station)
    {
        // On charge la sous-zone pour avoir accès à son nom
        $station->load('sousZone');
        return view('stations.show', compact('station'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'sous-zone_id' => 'required',
            'type' => 'required',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
        ]);

        // Attention aux noms de colonnes dans ta table (tirets vs underscores)
        Station::create([
            'nom' => $request->nom,
            'sous-zone_id' => $request->input('sous-zone_id'),
            'type' => $request->type,
            'lat' => $request->lat,
            'long' => $request->long,
            // Valeurs par défaut pour les autres champs si non fournis
            'debit' => 0,
            'uniformite' => 0,
            'RU_mm' => 0
        ]);

        return redirect()->route('stations.index');
    }

    public function edit(Request $request, Station $station)
    {
        $sousZones = SousZone::all();
        return view('stations.edit', compact('station', 'sousZones'));
    }

    public function update(Request $request, Station $station)
    {
        $validated = $request->validate([
            'nom' => 'required',
            'sous-zone_id' => 'required',
            'type' => 'required',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
        ]);

        // Update en gérant le nom de la colonne avec tiret
        $station->update([
            'nom' => $request->nom,
            'sous-zone_id' => $request->input('sous-zone_id'),
            'type' => $request->type,
            'lat' => $request->lat,
            'long' => $request->long,
        ]);

        return redirect()->route('stations.show', $station->id)
            ->with('success', 'Station mise à jour !');
    }

    public function destroy(Station $station)
    {

        $station->delete();

        // 3. Retour à la liste avec un message
        return redirect()->route('stations.index')->with('success', 'Station supprimée');
    }
}
