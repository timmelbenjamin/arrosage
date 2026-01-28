<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capteur extends Model
{
    protected $table = 'capteurs';

    public $timestamps = false;

    protected $fillable = ['deviceName', 'bat', 'temp', 'hum', 'conduct', 'latitude', 'longitude', 'time'];
}
