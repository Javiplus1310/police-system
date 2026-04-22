<?php

declare(strict_types=1);

namespace Infrastructure\Http\Middleware;

use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Domain\User\Exceptions\UserNotFoundException;
use Domain\User\Exceptions\UserAlreadyExistsException;
use Domain\Auth\Exceptions\InvalidCredentialsException;

/**
 * EXCEPTION HANDLER — Configuración para Laravel 11
 *
 * Mapea las excepciones de Dominio a respuestas HTTP apropiadas.
 * Se registra en bootstrap/app.php de Laravel 11.
 *
 * Uso en bootstrap/app.php:
 *
 *   ->withExceptions(function (Exceptions $exceptions) {
 *       \Infrastructure\Http\Middleware\ExceptionHandler::register($exceptions);
 *   })
 */
class ExceptionHandler
{
    public static function register(Exceptions $exceptions): void
    {
        // Usuario no encontrado → 404
        $exceptions->render(function (UserNotFoundException $e): JsonResponse {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => null,
            ], 404);
        });

        // Usuario ya existe → 409 Conflict
        $exceptions->render(function (UserAlreadyExistsException $e): JsonResponse {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => null,
            ], 409);
        });

        // Credenciales inválidas → 401
        $exceptions->render(function (InvalidCredentialsException $e): JsonResponse {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => null,
            ], 401);
        });

        // Reglas de negocio violadas → 422
        $exceptions->render(function (\DomainException $e): JsonResponse {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => null,
            ], 422);
        });

        // Argumentos inválidos (Value Objects) → 400
        $exceptions->render(function (\InvalidArgumentException $e): JsonResponse {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data'    => null,
            ], 400);
        });

        // Validación Laravel → 422
        $exceptions->render(function (ValidationException $e): JsonResponse {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación.',
                'errors'  => $e->errors(),
            ], 422);
        });
    }
}
