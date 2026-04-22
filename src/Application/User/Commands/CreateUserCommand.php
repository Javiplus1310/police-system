<?php

declare(strict_types=1);

namespace Application\User\Commands;

/**
 * COMMAND: CreateUserCommand
 *
 * Un Command es un objeto inmutable que representa la intención de hacer algo.
 * Viaja desde la Interfaz (Controller) hacia el Handler que lo procesa.
 * No retorna nada — solo transporta datos validados.
 */
final class CreateUserCommand
{
    public function __construct(
        public readonly string $email,
        public readonly string $badgeNumber,
        public readonly string $fullName,
        public readonly string $role,
        public readonly string $password,
    ) {}
}
