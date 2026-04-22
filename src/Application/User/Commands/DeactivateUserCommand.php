<?php declare(strict_types=1);

namespace Application\User\Commands;

final class DeactivateUserCommand
{
    public function __construct(public readonly string $userId) {}
}
