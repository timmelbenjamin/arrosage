<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nom' => 'required|string|max:255',
            'sous_zones_id' => 'required|exists:sous_zones,id',
            'id_capteur' => 'nullable|exists:capteurs,id',
            'type' => 'required|string',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
        ];
    }
}