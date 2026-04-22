<?php

declare(strict_types=1);

namespace Infrastructure\Services;

use Illuminate\Support\Facades\Hash;
use Infrastructure\Persistence\Eloquent\Models\UserModel;

/**
 * SERVICIO: SanctumAuthService
 *
 * Implementación concreta del servicio de autenticación usando:
 *  - Laravel Sanctum para tokens API (almacenados en MySQL)
 *  - Bcrypt para hashing de contraseñas
 *
 * Los tokens generados se guardan en la tabla `personal_access_tokens`
 * de MySQL, gestionada automáticamente por Sanctum.
 */
final class SanctumAuthService implements AuthServiceInterface
{
    public function verifyPassword(string $plainPassword, string $userId): bool
    {
        $model = UserModel::find($userId);

        if ($model === null) {
            return false;
        }

        return Hash::check($plainPassword, $model->password);
    }

    /**
     * Genera un token Sanctum y lo persiste en MySQL.
     * El token se almacena hasheado en personal_access_tokens.
     */
    public function generateToken(string $userId): string
    {
        $model = UserModel::findOrFail($userId);

        // Revocar tokens anteriores (sesión única por usuario)
        $model->tokens()->delete();

        return $model->createToken('api-token')->plainTextToken;
    }

    public function hashPassword(string $plainPassword): string
    {
        return Hash::make($plainPassword);
    }
}
