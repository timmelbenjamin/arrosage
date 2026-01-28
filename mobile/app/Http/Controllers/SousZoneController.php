<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\SousZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // N'oublie pas d'ajouter l'import en haut du fichier


class SousZoneController extends Controller
{
    public function create(Zone $zone, Request $request)
    {
        // On récupère les données pré-remplies si on revient de la carte
        $nom = $request->query('nom');
        $position = $request->query('position');
        $type_espace = $request->query('type_espace');
        $surface = $request->query('surface');
        $seuil_bas = $request->query('seuil_bas');
        $seuil_haut = $request->query('seuil_haut');

        return view('sous-zones.create', compact('zone', 'nom', 'position', 'type_espace', 'surface', 'seuil_bas', 'seuil_haut'));
    }

    public function selectPosition(Zone $zone, Request $request)
    {
        $inputs = $request->all();

        // On récupère les autres sous-zones de CETTE zone uniquement
        // Si on est en mode EDIT, on exclut la sous-zone actuelle pour ne pas l'afficher en double
        $existingSubZones = $zone->sousZones()
            ->when($request->has('id'), function ($query) use ($request) {
                return $query->where('id', '!=', $request->id);
            })
            ->get(['id', 'nom', 'position']);

        return view('sous-zones.map-selector', compact('zone', 'inputs', 'existingSubZones'));
    }

    public function store(Request $request, Zone $zone)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type_espace' => 'required|string',
            'surface_m2' => 'required|numeric',
            'seuil_bas' => 'required|integer|min:0|max:100',
            'seuil_haut' => 'required|integer|min:0|max:100',
            'position' => 'required|json',
            'image' => 'nullable|image|max:5000',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('sous_zones', 'public');
        }

        SousZone::create([
            'id_zone' => $zone->id,
            'nom' => $request->nom,
            'type_espace' => $request->type_espace,
            'surface_m2' => $request->surface_m2,
            'seuil_bas' => $request->seuil_bas,
            'seuil_haut' => $request->seuil_haut,
            'position' => json_decode($request->position), // Conversion JSON -> Array auto via Model mais on décode ici pour être sûr
            'image' => $imagePath,
            'kc_class' => null, // Par défaut
        ]);

        return redirect()->route('zones.show', $zone->id)->with('success', 'Sous-zone ajoutée !');
    }

    public function show(SousZone $sousZone)
    {
        // On charge la relation avec la zone parente pour le fil d'Ariane
        $sousZone->load('zone');
        return view('sous-zones.show', compact('sousZone'));
    }

    public function edit(SousZone $sousZone, Request $request)
    {
        $sousZone->load('zone');

        if ($request->has('position')) {
            $sousZone->position = json_decode($request->query('position'));
        }

        return view('sous-zones.edit', compact('sousZone'));
    }

    public function update(Request $request, SousZone $sousZone)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type_espace' => 'required',
            'surface_m2' => 'required|numeric',
            'seuil_bas' => 'required|numeric|between:0,100',
            'seuil_haut' => 'required|numeric|between:0,100',
            'position' => 'required',
        ]);

        $data = $request->all();

        // ✅ FORCE LE DÉCODAGE DE LA POSITION
        if ($request->has('position')) {
            $data['position'] = json_decode($request->position);
        }

        if ($request->hasFile('image')) {
            // Optionnel : Supprimer l'ancienne image si tu veux nettoyer le stockage
            if ($sousZone->image) {
                Storage::disk('public')->delete($sousZone->image);
            }
            $data['image'] = $request->file('image')->store('sous_zones', 'public');
        }

        $sousZone->update($data);

        return redirect('/sous-zones/' . $sousZone->id);
    }

    public function destroy(SousZone $sousZone)
    {

        // 1. On supprime l'image du stockage si elle existe
        if ($sousZone->image) {
            Storage::disk('public')->delete($sousZone->image);
        }

        // 2. On supprime la ligne en base de données
        $sousZone->delete();

        // 3. Retour à la liste avec un message
        return redirect()->route('zones.show', $sousZone->id_zone)->with('success', 'Sous-zone supprimée');
    }
}
