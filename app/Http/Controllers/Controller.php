<?php

namespace App\Http\Controllers;

use App\Shared\Traits\ApiResponse; // <--- Importación actualizada

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API Documentation",
 *     description="Swagger API Documentation for the project."
 * )
 */
abstract class Controller
{
    use ApiResponse; // Aplicamos el trait horizontalmente
}