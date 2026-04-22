<?php declare(strict_types=1);

namespace Domain\Auth\Exceptions;

final class InvalidCredentialsException extends \DomainException
{
    public static function create(): self
    {
        // Mensaje genérico por seguridad — nunca revelar si el email existe o no
        return new self('Credenciales inválidas.');
    }
}
