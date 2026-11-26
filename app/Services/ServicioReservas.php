<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;

class ServicioReservas
{
    /**
     * @param  int  $clienteId
     * @param  array<int, array{salida_id:int, cantidad_personas:int}>  $items
     */
    public function reservar(int $clienteId, array $items): Reserva
    {
        // Transacción: si cualquier salida falla, se revierte TODO (reserva, ítems y cupos).
        return DB::transaction(function () use ($clienteId, $items) {
            $reserva = Reserva::create([
                'cliente_id' => $clienteId,
                'fecha'      => now(),
                'total'      => 0,
            ]);

            $total = 0;

            foreach ($items as $item) {
                $cantidad = (int) $item['cantidad_personas'];
                $salida = Salida::with('tour')->findOrFail($item['salida_id']);

                // Descuento atómico: solo descuenta si todavía hay cupos suficientes.
                // Si dos clientes piden los últimos cupos a la vez, solo uno logra
                // actualizar la fila; al otro le devuelve 0 filas afectadas.
                $descontadas = Salida::whereKey($salida->id)
                    ->where('cupos_disponibles', '>=', $cantidad)
                    ->decrement('cupos_disponibles', $cantidad);

                if ($descontadas === 0) {
                    throw new CuposInsuficientesException($salida->id);
                }

                // Se guarda el precio vigente del tour en este momento
                $precio = $salida->tour->precio_por_persona;

                $reserva->salidas()->attach($salida->id, [
                    'cantidad_personas' => $cantidad,
                    'precio_unitario'   => $precio,
                ]);

                $total += $precio * $cantidad;
            }

            $reserva->update(['total' => round($total, 2)]);

            return $reserva->load('salidas');
        });
    }
}