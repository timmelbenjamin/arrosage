<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;
use App\Http\Requests\ZoneRequest; 
use Illuminate\Support\Facades\Storage;

class ZoneController extends Controller
{
    public function index()
    {
        return view('zones.index', ['zones' => Zone::all()]);
    }

    public function create(Request $request)
    {
        return view('zones.create', [
            'name' => $request->query('name'),
            'position' => $request->query('position')
        ]);
    }

    public function selectPosition(Request $request)
    {
        return view('zones.map-selector', [
            'name' => $request->query('name'),
            'zoneId' => $request->query('zone_id')
        ]);
    }

    public function store(ZoneRequest $request)
    {
        $data = [
            'nom' => $request->name,
            'position' => $request->position,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('zones', 'public');
        }

        Zone::create($data);

        return redirect()->route('zones.index')->with('success', 'Zone créée !');
    }

    public function show(Zone $zone)
    {
        return view('zones.show', compact('zone'));
    }

    public function edit(Zone $zone)
    {
        return view('zones.edit', [
            'zone' => $zone,
            'name' => request('name', $zone->nom),
            'position' => request('position', json_encode($zone->position))
        ]);
    }

    public function update(ZoneRequest $request, Zone $zone)
    {
        $data = [
            'nom' => $request->name,
            'position' => json_decode($request->position),
        ];

        if ($request->hasFile('image')) {
            if ($zone->image) Storage::disk('public')->delete($zone->image);
            $data['image'] = $request->file('image')->store('zones', 'public');
        }

        $zone->update($data);

        return redirect()->route('zones.show', $zone);
    }

    public function destroy(Zone $zone)
    {
        $zone->sousZones()->each(function($sousZone) {
            if($sousZone->image) Storage::disk('public')->delete($sousZone->image);
            $sousZone->delete();
        });

        if ($zone->image) Storage::disk('public')->delete($zone->image);
        
        $zone->delete();

        return redirect()->route('zones.index')->with('success', 'Zone supprimée.');
    }
}