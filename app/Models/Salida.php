<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salida extends Model
{
    protected $fillable = ['tour_id', 'guia_id', 'fecha', 'cupos_disponibles'];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    // Composición: cada salida pertenece a exactamente 1 tour
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    // Salida → Guia (0..1), navegable solo desde Salida
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }

    // Reserva → Salida es unidireccional: Salida NO navega hacia Reserva.
}