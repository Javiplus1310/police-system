<?php declare(strict_types=1);

namespace Domain\Report\Events;

use Domain\Report\ValueObjects\ReportId;

final class ReportClosed
{
    public function __construct(
        public readonly ReportId          $reportId,
        public readonly \DateTimeImmutable $closedAt,
    ) {}
}
