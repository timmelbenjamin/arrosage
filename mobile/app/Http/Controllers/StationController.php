<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\SousZone;
use Illuminate\Http\Request;
use App\Http\Requests\StationRequest; 

class StationController extends Controller
{
    public function index()
    {
        return view('stations.index', ['stations' => Station::with('sousZone')->get()]);
    }

    public function create()
    {
        return view('stations.create', ['sousZones' => SousZone::all()]);
    }

    public function selectPosition($sousZoneId)
    {
        return view('stations.map-selector', ['sousZone' => SousZone::findOrFail($sousZoneId)]);
    }

    public function show(Station $station)
    {
        return view('stations.show', ['station' => $station->load('sousZone')]);
    }

    public function store(StationRequest $request)
    {
        $data = $request->validated();
        
        $specs = Station::getSpecsByType($request->type);
        
        Station::create(array_merge($data, $specs));

        return redirect()->route('stations.index')->with('success', 'Station créée !');
    }

    public function edit(Station $station)
    {
        return view('stations.edit', [
            'station' => $station,
            'sousZones' => SousZone::all()
        ]);
    }

    public function update(StationRequest $request, Station $station)
    {
        $data = $request->validated();
        $specs = Station::getSpecsByType($request->type);

        $station->update(array_merge($data, $specs));

        return redirect()->route('stations.show', $station->id)->with('success', 'Station mise à jour !');
    }

    public function destroy(Station $station)
    {
        $station->delete();
        return redirect()->route('stations.index')->with('success', 'Station supprimée');
    }
}