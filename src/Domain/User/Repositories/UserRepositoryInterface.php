<?php

declare(strict_types=1);

namespace Domain\User\Repositories;

use Domain\User\Entities\User;
use Domain\User\ValueObjects\UserId;
use Domain\User\ValueObjects\Email;
use Domain\User\ValueObjects\BadgeNumber;

/**
 * REPOSITORIO (Interfaz de Dominio)
 *
 * En DDD, el Dominio define QUÉ necesita (la interfaz),
 * pero NO SABE cómo se implementa (Eloquent, API, etc.).
 *
 * La implementación concreta vive en Infrastructure/Persistence.
 */
interface UserRepositoryInterface
{
    public function findById(UserId $id): ?User;

    public function findByEmail(Email $email): ?User;

    public function findByBadgeNumber(BadgeNumber $badgeNumber): ?User;

    /**
     * @return User[]
     */
    public function findAll(int $page = 1, int $perPage = 15): array;

    public function findAllActive(): array;

    public function save(User $user): void;

    public function delete(UserId $id): void;

    public function existsByEmail(Email $email): bool;

    public function existsByBadgeNumber(BadgeNumber $badgeNumber): bool;

    public function count(): int;
}
