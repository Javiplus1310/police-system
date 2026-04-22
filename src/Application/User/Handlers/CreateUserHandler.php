<?php

declare(strict_types=1);

namespace Application\User\Handlers;

use Application\User\Commands\CreateUserCommand;
use Application\User\DTOs\UserDTO;
use Domain\User\Entities\User;
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\User\ValueObjects\UserId;
use Domain\User\ValueObjects\Email;
use Domain\User\ValueObjects\BadgeNumber;
use Domain\User\ValueObjects\UserRole;
use Domain\User\Exceptions\UserAlreadyExistsException;

/**
 * HANDLER: CreateUserHandler
 *
 * El Handler orquesta la lógica de un caso de uso específico.
 * Coordina entre el Dominio y la Infraestructura, pero NO contiene
 * reglas de negocio — esas viven en las Entidades y Value Objects.
 *
 * Flujo:
 * Controller → Command → Handler → Domain Entity → Repository → DTO → Controller
 */
final class CreateUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(CreateUserCommand $command): UserDTO
    {
        // 1. Crear Value Objects (validación automática del dominio)
        $email       = Email::fromString($command->email);
        $badgeNumber = BadgeNumber::fromString($command->badgeNumber);
        $role        = UserRole::fromString($command->role);

        // 2. Verificar unicidad (regla de negocio)
        if ($this->userRepository->existsByEmail($email)) {
            throw UserAlreadyExistsException::withEmail($command->email);
        }

        if ($this->userRepository->existsByBadgeNumber($badgeNumber)) {
            throw UserAlreadyExistsException::withBadgeNumber($command->badgeNumber);
        }

        // 3. Crear la entidad de dominio
        $user = User::create(
            id: UserId::generate(),
            email: $email,
            badgeNumber: $badgeNumber,
            fullName: $command->fullName,
            role: $role,
        );

        // 4. Persistir (la infraestructura maneja la contraseña hasheada)
        $this->userRepository->save($user);

        // 5. Retornar DTO (nunca exponer la entidad de dominio directamente)
        return UserDTO::fromEntity($user);
    }
}
