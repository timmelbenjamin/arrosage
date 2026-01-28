<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $zones = Zone::all();
        return response()->json($zones);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Return a view or JSON for creating a zone
        return response()->json(['message' => 'Create zone form']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'image' => 'nullable|string',
            'position' => 'nullable|json',
        ]);

        $zone = Zone::create($request->all());
        return response()->json($zone, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Zone $zone)
    {
        return response()->json($zone);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Zone $zone)
    {
        // Return a view or JSON for editing the zone
        return response()->json(['message' => 'Edit zone form', 'zone' => $zone]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Zone $zone)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'image' => 'nullable|string',
            'position' => 'nullable|json',
        ]);

        $zone->update($request->all());
        return response()->json($zone);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Zone $zone)
    {
        $zone->delete();
        return response()->json(['message' => 'Zone deleted']);
    }
}
