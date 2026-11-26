<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guia extends Model
{
    protected $fillable = ['nombre', 'telefono'];

    // Salida → Guia es unidireccional: Guia NO navega hacia Salida,
    // por eso aquí no se define ninguna relación.
}