<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Intenta autenticar al usuario y devolver un token JWT.
     * * @param array $credentials ['email', 'password']
     * @return array
     * @throws ValidationException
     */
    public function login(array $credentials): array
    {
        // Intentar generar el token con las credenciales
        if (!$token = Auth::attempt($credentials)) {
            // Lanzamos una excepción de validación (muy común en Laravel)
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Estructura la respuesta del token (Diferente a un Mapper, es un helper de formato).
     */
    private function respondWithToken(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::factory()->getTTL() * 60,
            'user' => Auth::user() // Opcional: devolver info básica del usuario
        ];
    }
}