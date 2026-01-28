<?php

namespace App\Http\Controllers;

use App\Models\Capteur;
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
        return view('capteurs.show', compact('capteur'));
    }
}
