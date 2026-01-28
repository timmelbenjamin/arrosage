<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\SousZone;
use Illuminate\Http\Request;
use App\Http\Requests\SousZoneRequest; 
use Illuminate\Support\Facades\Storage;

class SousZoneController extends Controller
{
    public function create(Zone $zone, Request $request)
    {
        return view('sous-zones.create', array_merge(['zone' => $zone], $request->query()));
    }

    public function selectPosition(Zone $zone, Request $request)
    {
        $existingSubZones = $zone->sousZones()
            ->when($request->has('id'), fn($q) => $q->where('id', '!=', $request->id))
            ->get(['id', 'nom', 'position']);

        return view('sous-zones.map-selector', [
            'zone' => $zone,
            'inputs' => $request->all(),
            'existingSubZones' => $existingSubZones
        ]);
    }

    public function store(SousZoneRequest $request, Zone $zone)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('sous_zones', 'public');
        }

        $data['kc_class'] = SousZone::getKcValue($request->type_espace);
        $data['position'] = json_decode($request->position);
        $data['id_zone'] = $zone->id;

        SousZone::create($data);

        return redirect()->route('zones.show', $zone->id)->with('success', 'Sous-zone ajoutée !');
    }

    public function show(SousZone $sousZone)
    {
        return view('sous-zones.show', ['sousZone' => $sousZone->load('zone')]);
    }

    public function edit(SousZone $sousZone, Request $request)
    {
        if ($request->has('position')) {
            $sousZone->position = json_decode($request->query('position'));
        }
        return view('sous-zones.edit', ['sousZone' => $sousZone->load('zone')]);
    }

    public function update(SousZoneRequest $request, SousZone $sousZone)
    {
        $data = $request->validated();

        if ($request->has('position')) {
            $data['position'] = json_decode($request->position);
        }

        if ($request->hasFile('image')) {
            if ($sousZone->image) Storage::disk('public')->delete($sousZone->image);
            $data['image'] = $request->file('image')->store('sous_zones', 'public');
        }

        $data['kc_class'] = SousZone::getKcValue($request->type_espace);

        $sousZone->update($data);

        return redirect('/sous-zones/' . $sousZone->id)->with('success', 'Mise à jour réussie !');
    }

    public function destroy(SousZone $sousZone)
    {
        if ($sousZone->image) Storage::disk('public')->delete($sousZone->image);
        $sousZone->delete();

        return redirect()->route('zones.show', $sousZone->id_zone)->with('success', 'Supprimée');
    }
}