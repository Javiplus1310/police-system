<?php

declare(strict_types=1);

namespace Interfaces\Api\V1\Auth;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Interfaces\Api\V1\ApiController;
use Application\Auth\Commands\LoginCommand;
use Application\Auth\Handlers\LoginHandler;
use Domain\Auth\Exceptions\InvalidCredentialsException;

/**
 * CONTROLLER: AuthController
 *
 * Maneja autenticación vía API REST con Laravel Sanctum.
 * Los tokens se almacenan en la tabla personal_access_tokens (MySQL).
 *
 * Endpoints:
 *   POST /api/v1/auth/login   → Iniciar sesión
 *   POST /api/v1/auth/logout  → Cerrar sesión
 *   GET  /api/v1/auth/me      → Usuario autenticado
 */
class AuthController extends ApiController
{
    public function __construct(
        private readonly LoginHandler $loginHandler,
    ) {}

    /**
     * POST /api/v1/auth/login
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.required'    => 'El email es obligatorio.',
            'email.email'       => 'El formato del email no es válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min'      => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $result = $this->loginHandler->handle(
                new LoginCommand(
                    email:    $request->input('email'),
                    password: $request->input('password'),
                )
            );

            return $this->successResponse($result->toArray(), 'Sesión iniciada correctamente.');

        } catch (InvalidCredentialsException $e) {
            return $this->unauthorizedResponse($e->getMessage());
        } catch (\DomainException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        }
    }

    /**
     * POST /api/v1/auth/logout
     * Requiere: auth:sanctum
     */
    public function logout(Request $request): JsonResponse
    {
        // Revocar el token actual en MySQL (tabla personal_access_tokens)
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'Sesión cerrada correctamente.');
    }

    /**
     * GET /api/v1/auth/me
     * Requiere: auth:sanctum
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->successResponse([
            'id'           => $user->id,
            'email'        => $user->email,
            'badge_number' => $user->badge_number,
            'full_name'    => $user->full_name,
            'role'         => $user->role,
            'is_active'    => $user->is_active,
        ]);
    }
}
