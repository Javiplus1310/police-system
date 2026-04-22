<?php

declare(strict_types=1);

namespace Application\User\Handlers;

use Application\User\Queries\GetAllUsersQuery;
use Application\User\DTOs\UserDTO;
use Domain\User\Repositories\UserRepositoryInterface;

final class GetAllUsersHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    /** @return UserDTO[] */
    public function handle(GetAllUsersQuery $query): array
    {
        $users = $this->userRepository->findAll($query->page, $query->perPage);

        return array_map(
            fn($user) => UserDTO::fromEntity($user),
            $users
        );
    }
}
