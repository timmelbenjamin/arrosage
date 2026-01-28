<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SousZoneRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'type_espace' => 'required|string',
            'surface_m2' => 'required|numeric',
            'seuil_bas' => 'required|integer|min:0|max:100',
            'seuil_haut' => 'required|integer|min:0|max:100',
            'position' => 'required', 
            'image' => 'nullable|image|max:5000',
        ];
    }
}