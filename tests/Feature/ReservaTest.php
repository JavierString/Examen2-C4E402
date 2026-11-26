<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaTest extends TestCase
{
    use RefreshDatabase;

    public function test_reserva_valida_con_dos_salidas_se_registra_y_descuenta_cupos(): void
    {
        $cliente = Cliente::create(['nombre' => 'Ana', 'correo' => 'ana@example.com']);

        $tour1 = Tour::create(['nombre' => 'Canopy', 'precio_por_persona' => 50, 'duracion_horas' => 3]);
        $tour2 = Tour::create(['nombre' => 'Aguas termales', 'precio_por_persona' => 80, 'duracion_horas' => 4]);

        $salida1 = $tour1->salidas()->create(['fecha' => now()->addDays(5), 'cupos_disponibles' => 10]);
        $salida2 = $tour2->salidas()->create(['fecha' => now()->addDays(6), 'cupos_disponibles' => 5]);

        $respuesta = $this->postJson('/reservas', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['salida_id' => $salida1->id, 'cantidad_personas' => 2],
                ['salida_id' => $salida2->id, 'cantidad_personas' => 3],
            ],
        ]);

        $respuesta->assertCreated();

        $this->assertDatabaseCount('reservas', 1);
        $this->assertDatabaseCount('item_reservas', 2);

        $this->assertDatabaseHas('item_reservas', [
            'salida_id' => $salida1->id,
            'cantidad_personas' => 2,
            'precio_unitario' => 50,
        ]);
        $this->assertDatabaseHas('item_reservas', [
            'salida_id' => $salida2->id,
            'cantidad_personas' => 3,
            'precio_unitario' => 80,
        ]);

        // Cupos descontados
        $this->assertSame(8, $salida1->fresh()->cupos_disponibles);
        $this->assertSame(2, $salida2->fresh()->cupos_disponibles);

        // Total = 2*50 + 3*80 = 340
        $this->assertEquals(340.00, (float) $respuesta->json('total'));
    }

    public function test_si_la_segunda_salida_no_tiene_cupos_no_se_registra_nada(): void
    {
        $cliente = Cliente::create(['nombre' => 'Luis', 'correo' => 'luis@example.com']);

        $tour = Tour::create(['nombre' => 'Canopy', 'precio_por_persona' => 50, 'duracion_horas' => 3]);

        $salida1 = $tour->salidas()->create(['fecha' => now()->addDays(5), 'cupos_disponibles' => 10]);
        $salida2 = $tour->salidas()->create(['fecha' => now()->addDays(6), 'cupos_disponibles' => 1]);

        $respuesta = $this->postJson('/reservas', [
            'cliente_id' => $cliente->id,
            'items' => [
                ['salida_id' => $salida1->id, 'cantidad_personas' => 2],
                ['salida_id' => $salida2->id, 'cantidad_personas' => 3], // pide 3, solo hay 1
            ],
        ]);

        $respuesta->assertStatus(422);

        // No queda ningún registro
        $this->assertDatabaseCount('reservas', 0);
        $this->assertDatabaseCount('item_reservas', 0);

        // Los cupos de la primera salida no cambiaron
        $this->assertSame(10, $salida1->fresh()->cupos_disponibles);
        $this->assertSame(1, $salida2->fresh()->cupos_disponibles);
    }
}