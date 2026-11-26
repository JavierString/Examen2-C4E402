<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class CuposInsuficientesException extends RuntimeException
{
    public function __construct(public readonly int $salidaId)
    {
        parent::__construct("La salida {$salidaId} no tiene cupos suficientes.");
    }

    // Laravel usa este método para convertir la excepción en respuesta HTTP
    public function render(): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], 422);
    }
}