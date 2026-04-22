<?php

declare(strict_types=1);

namespace Domain\User\Exceptions;

final class UserNotFoundException extends \DomainException
{
    public static function withId(string $id): self
    {
        return new self("Usuario no encontrado con ID: {$id}");
    }

    public static function withEmail(string $email): self
    {
        return new self("Usuario no encontrado con email: {$email}");
    }
}
