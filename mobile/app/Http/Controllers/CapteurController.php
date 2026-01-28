<?php

namespace App\Http\Controllers;

use App\Models\Capteur;
use Illuminate\Http\Request;

class CapteurController extends Controller
{
    public function index()
    {
        // On récupère tous les capteurs, éventuellement avec leur sous-zone
        $capteurs = Capteur::all();
        return view('capteurs.index', compact('capteurs'));
    }

    public function show(Capteur $capteur)
    {
        // On charge la relation pour le fil d'ariane
        return view('capteurs.show', compact('capteur'));
    }
}
