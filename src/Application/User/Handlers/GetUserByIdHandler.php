<?php

declare(strict_types=1);

namespace Application\User\Handlers;

use Application\User\Queries\GetUserByIdQuery;
use Application\User\Queries\GetAllUsersQuery;
use Application\User\DTOs\UserDTO;
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\User\ValueObjects\UserId;
use Domain\User\Exceptions\UserNotFoundException;

final class GetUserByIdHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function handle(GetUserByIdQuery $query): UserDTO
    {
        $user = $this->userRepository->findById(
            UserId::fromString($query->userId)
        );

        if ($user === null) {
            throw UserNotFoundException::withId($query->userId);
        }

        return UserDTO::fromEntity($user);
    }
}
