<?php

namespace App\Http\Controllers;

use App\Shared\Traits\ApiResponse; // <--- Importación actualizada

abstract class Controller
{
    use ApiResponse; // Aplicamos el trait horizontalmente
}