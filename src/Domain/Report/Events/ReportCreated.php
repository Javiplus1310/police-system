<?php declare(strict_types=1);

namespace Domain\Report\Events;

use Domain\Report\ValueObjects\ReportId;
use Domain\Report\ValueObjects\ReportType;

final class ReportCreated
{
    public readonly \DateTimeImmutable $occurredAt;

    public function __construct(
        public readonly ReportId   $reportId,
        public readonly string     $officerId,
        public readonly string     $title,
        public readonly ReportType $type,
    ) {
        $this->occurredAt = new \DateTimeImmutable();
    }
}
