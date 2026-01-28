<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // N'oublie pas d'ajouter l'import en haut du fichier

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::all();
        return view('zones.index', compact('zones'));
    }

    public function create(Request $request)
    {
        // Récupérer les données du formulaire (nom et position venant de la carte)
        $name = $request->query('name');
        $position = $request->query('position');

        return view('zones.create', compact('name', 'position'));
    }

    public function selectPosition(Request $request)
    {
        $name = $request->query('name');
        $zoneId = $request->query('zone_id'); // On récupère l'ID s'il existe
        return view('zones.map-selector', compact('name', 'zoneId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|json',
            'image' => 'nullable|image|max:5120', // 5MB max
        ]);

        $imagePath = null;

        // Gestion de l'upload d'image (plus tard)
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('zones', 'public');
        }

        Zone::create([
            'nom' => $request->name,
            'position' => $request->position,
            'image' => $imagePath,
        ]);

        return redirect()->route('zones.index')->with('success', 'Zone créée avec succès !');
    }

    public function show(Zone $zone)
    {
        return view('zones.show', compact('zone'));
    }

    public function edit(Zone $zone)
    {
        // On récupère le nom et la position (si on revient de la map selector)
        $name = request('name', $zone->nom);
        $position = request('position', json_encode($zone->position));

        return view('zones.edit', compact('zone', 'name', 'position'));
    }

    public function update(Request $request, Zone $zone)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|json',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'nom' => $request->name,
            'position' => json_decode($request->position),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('zones', 'public');
        }

        $zone->update($data);

        return redirect()->route('zones.show', $zone);
    }

    public function destroy(Zone $zone)
    {
        $zone->sousZones()->delete();
        // 1. On supprime l'image du stockage si elle existe
        if ($zone->image) {
            Storage::disk('public')->delete($zone->image);
        }

        // 2. On supprime la ligne en base de données
        $zone->delete();

        // 3. Retour à la liste avec un message
        return redirect()->route('zones.index')->with('success', 'Zone supprimée avec succès.');
    }
}
