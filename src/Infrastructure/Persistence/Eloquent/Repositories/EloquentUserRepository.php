<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent\Repositories;

use Domain\User\Entities\User;
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\User\ValueObjects\UserId;
use Domain\User\ValueObjects\Email;
use Domain\User\ValueObjects\BadgeNumber;
use Domain\User\ValueObjects\UserRole;
use Infrastructure\Persistence\Eloquent\Models\UserModel;

/**
 * REPOSITORIO ELOQUENT: EloquentUserRepository
 *
 * Implementación concreta del contrato definido en el Dominio.
 * Usa Eloquent (ORM de Laravel) para hablar con MySQL.
 *
 * Su única responsabilidad es:
 *   → Convertir Entidades de Dominio en registros MySQL (persistir)
 *   → Convertir registros MySQL en Entidades de Dominio (reconstituir)
 *
 * Base de datos: MySQL 8.x
 * Motor: InnoDB con soporte a transacciones y constraints
 */
final class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(UserId $id): ?User
    {
        $model = UserModel::find($id->value());
        return $model ? $this->toDomain($model) : null;
    }

    public function findByEmail(Email $email): ?User
    {
        $model = UserModel::where('email', $email->value())->first();
        return $model ? $this->toDomain($model) : null;
    }

    public function findByBadgeNumber(BadgeNumber $badgeNumber): ?User
    {
        $model = UserModel::where('badge_number', $badgeNumber->value())->first();
        return $model ? $this->toDomain($model) : null;
    }

    public function findAll(int $page = 1, int $perPage = 15): array
    {
        return UserModel::orderBy('full_name')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get()
            ->map(fn(UserModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function findAllActive(): array
    {
        return UserModel::where('is_active', true)
            ->orderBy('full_name')
            ->get()
            ->map(fn(UserModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function save(User $user): void
    {
        // upsert: crea o actualiza según si el ID ya existe en MySQL
        UserModel::updateOrCreate(
            ['id' => $user->id()->value()],
            [
                'email'        => $user->email()->value(),
                'badge_number' => $user->badgeNumber()->value(),
                'full_name'    => $user->fullName(),
                'role'         => $user->role()->value(),
                'is_active'    => $user->isActive(),
            ]
        );
    }

    public function delete(UserId $id): void
    {
        UserModel::destroy($id->value());
    }

    public function existsByEmail(Email $email): bool
    {
        return UserModel::where('email', $email->value())->exists();
    }

    public function existsByBadgeNumber(BadgeNumber $badgeNumber): bool
    {
        return UserModel::where('badge_number', $badgeNumber->value())->exists();
    }

    public function count(): int
    {
        return UserModel::count();
    }

    // =========================================================
    // MAPEO: MySQL Record → Domain Entity
    // =========================================================

    private function toDomain(UserModel $model): User
    {
        return User::reconstitute(
            id:          UserId::fromString($model->id),
            email:       Email::fromString($model->email),
            badgeNumber: BadgeNumber::fromString($model->badge_number),
            fullName:    $model->full_name,
            role:        UserRole::fromString($model->role),
            isActive:    (bool) $model->is_active,
            createdAt:   new \DateTimeImmutable($model->created_at->toDateTimeString()),
        );
    }
}
