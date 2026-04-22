<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * MODELO ELOQUENT: UserModel
 *
 * Este modelo pertenece a la Infraestructura — es el detalle técnico
 * de cómo Laravel persiste los datos. NO contiene lógica de negocio.
 * Solo sabe hablar con la base de datos.
 *
 * Nótese que es DIFERENTE a la Entidad Domain\User\Entities\User.
 */
class UserModel extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'users';

    // Usamos UUID como PK
    public $incrementing = false;
    protected $keyType   = 'string';

    protected $fillable = [
        'id',
        'email',
        'badge_number',
        'full_name',
        'role',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
