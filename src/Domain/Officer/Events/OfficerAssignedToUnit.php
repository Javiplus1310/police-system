<?php

declare(strict_types=1);

namespace Domain\Officer\Events;

use Domain\Officer\ValueObjects\OfficerId;
use Domain\Officer\ValueObjects\Unit;

final class OfficerAssignedToUnit
{
    public readonly \DateTimeImmutable $occurredAt;

    public function __construct(
        public readonly OfficerId $officerId,
        public readonly Unit      $previousUnit,
        public readonly Unit      $newUnit,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }
}
