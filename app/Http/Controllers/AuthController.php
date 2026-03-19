<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Services\UserService;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Exception;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly UserService $userService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login($request->validated());

            if (!$result) {
                return $this->errorResponse(
                    'Credenciales inválidas', 
                    Response::HTTP_UNAUTHORIZED
                );
            }

            return $this->successResponse($result, 'Login exitoso');

        } catch (Exception $e) {
            return $this->errorResponse(
                'Error al intentar iniciar sesión', 
                Response::HTTP_INTERNAL_SERVER_ERROR,
                $e->getMessage()
            );
        }
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->userService->registerWorker(
                $request->validated(),
                $request->role
            );

            return $this->successResponse(
                $user, 
                'Usuario registrado exitosamente', 
                Response::HTTP_CREATED
            );

        } catch (Exception $e) {
            return $this->errorResponse(
                'No se pudo registrar el usuario', 
                Response::HTTP_BAD_REQUEST,
                $e->getMessage()
            );
        }
    }
}