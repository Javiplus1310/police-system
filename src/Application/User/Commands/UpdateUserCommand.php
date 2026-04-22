<?php declare(strict_types=1);

namespace Application\User\Commands;

final class UpdateUserCommand
{
    public function __construct(
        public readonly string  $userId,
        public readonly string  $fullName,
        public readonly string  $role,
    ) {}
}
