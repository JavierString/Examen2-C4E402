<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = ['nombre', 'correo'];

    // Cliente 1 ——— 0..* Reserva (bidireccional)
    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
}