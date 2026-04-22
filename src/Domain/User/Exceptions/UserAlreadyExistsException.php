<?php

declare(strict_types=1);

namespace Domain\User\Exceptions;

final class UserAlreadyExistsException extends \DomainException
{
    public static function withEmail(string $email): self
    {
        return new self("Ya existe un usuario con el email: {$email}");
    }

    public static function withBadgeNumber(string $badge): self
    {
        return new self("Ya existe un usuario con la placa: {$badge}");
    }
}
