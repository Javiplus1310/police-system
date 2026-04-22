<?php

declare(strict_types=1);

namespace Domain\User\Events;

use Domain\User\ValueObjects\UserId;
use Domain\User\ValueObjects\Email;
use Domain\User\ValueObjects\BadgeNumber;
use Domain\User\ValueObjects\UserRole;

/**
 * EVENTO DE DOMINIO: UserCreated
 *
 * Los eventos de dominio registran "algo que ocurrió" en el negocio.
 * Son inmutables y describen un hecho pasado.
 * Permiten desacoplar efectos secundarios (emails, logs, notificaciones).
 */
final class UserCreated
{
    public readonly \DateTimeImmutable $occurredAt;

    public function __construct(
        public readonly UserId      $userId,
        public readonly Email       $email,
        public readonly BadgeNumber $badgeNumber,
        public readonly string      $fullName,
        public readonly UserRole    $role,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }
}
