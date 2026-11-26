<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    protected $fillable = ['cliente_id', 'fecha', 'total'];

    protected $casts = [
        'fecha' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Reserva 0..* ——> 1..* Salida, a través de la clase asociación ItemReserva
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'item_reservas')
            ->using(ItemReserva::class)
            ->withPivot(['cantidad_personas', 'precio_unitario']);
    }

    // Acceso directo a los ítems (la clase asociación)
    public function items(): HasMany
    {
        return $this->hasMany(ItemReserva::class);
    }
}