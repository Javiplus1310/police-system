<?php declare(strict_types=1);

namespace Application\User\Queries;

final class GetAllUsersQuery
{
    public function __construct(
        public readonly int $page    = 1,
        public readonly int $perPage = 15,
    ) {}
}
