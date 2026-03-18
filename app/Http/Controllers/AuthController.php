<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Services\UserService;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    // Inyectamos el servicio en el constructor
    public function __construct(
        private readonly AuthService $authService,
        private readonly UserService $userService
    ) {}

    // Antes: Request $request
    // Ahora: LoginRequest $request
    public function login(LoginRequest $request): JsonResponse
    {
        // Si el código llega aquí, los datos ya están VALIDADOS.
        $result = $this->authService->login($request->validated());
        return response()->json($result);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        // El UserService ya tiene la lógica de crear user + asignar rol
        $user = $this->userService->registerWorker(
            $request->validated(),
            $request->role
        );

        return response()->json([
            'message' => 'Usuario registrado exitosamente',
            'user' => $user
        ], 201);
    }
}
