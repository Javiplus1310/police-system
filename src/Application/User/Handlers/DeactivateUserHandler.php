<?php

declare(strict_types=1);

namespace Application\User\Handlers;

use Application\User\Commands\DeactivateUserCommand;
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\User\ValueObjects\UserId;
use Domain\User\Exceptions\UserNotFoundException;

final class DeactivateUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(DeactivateUserCommand $command): void
    {
        $user = $this->userRepository->findById(UserId::fromString($command->userId));

        if ($user === null) {
            throw UserNotFoundException::withId($command->userId);
        }

        $user->deactivate(); // Regla de negocio encapsulada en la Entidad

        $this->userRepository->save($user);
    }
}
