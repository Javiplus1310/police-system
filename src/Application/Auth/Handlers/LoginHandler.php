<?php

declare(strict_types=1);

namespace Application\Auth\Handlers;

use Application\Auth\Commands\LoginCommand;
use Application\Auth\DTOs\AuthTokenDTO;
use Application\User\DTOs\UserDTO;
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\User\ValueObjects\Email;
use Domain\User\Exceptions\UserNotFoundException;
use Domain\Auth\Exceptions\InvalidCredentialsException;
use Infrastructure\Services\AuthServiceInterface;

final class LoginHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly AuthServiceInterface    $authService,
    ) {}

    public function handle(LoginCommand $command): AuthTokenDTO
    {
        // 1. Buscar usuario por email
        $email = Email::fromString($command->email);
        $user  = $this->userRepository->findByEmail($email);

        if ($user === null) {
            throw InvalidCredentialsException::create();
        }

        // 2. Verificar que esté activo
        if (!$user->isActive()) {
            throw new \DomainException('Tu cuenta está desactivada. Contacta al administrador.');
        }

        // 3. Verificar credenciales (delegar a servicio de infraestructura)
        if (!$this->authService->verifyPassword($command->password, $user->id()->value())) {
            throw InvalidCredentialsException::create();
        }

        // 4. Generar token
        $token = $this->authService->generateToken($user->id()->value());

        return new AuthTokenDTO(
            accessToken: $token,
            tokenType: 'Bearer',
            user: UserDTO::fromEntity($user),
        );
    }
}
