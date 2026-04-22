<?php

declare(strict_types=1);

namespace Domain\User\Events;

use Domain\User\ValueObjects\UserId;

final class UserDeactivated
{
    public readonly \DateTimeImmutable $occurredAt;

    public function __construct(
        public readonly UserId $userId,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }
}
