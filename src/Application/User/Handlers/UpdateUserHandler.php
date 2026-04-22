<?php

declare(strict_types=1);

namespace Application\User\Handlers;

use Application\User\Commands\UpdateUserCommand;
use Application\User\DTOs\UserDTO;
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\User\ValueObjects\UserId;
use Domain\User\ValueObjects\UserRole;
use Domain\User\Exceptions\UserNotFoundException;

final class UpdateUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(UpdateUserCommand $command): UserDTO
    {
        $user = $this->userRepository->findById(UserId::fromString($command->userId));

        if ($user === null) {
            throw UserNotFoundException::withId($command->userId);
        }

        $user->updateFullName($command->fullName);
        $user->changeRole(UserRole::fromString($command->role));

        $this->userRepository->save($user);

        return UserDTO::fromEntity($user);
    }
}
