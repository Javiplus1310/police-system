<?php declare(strict_types=1);

namespace Application\Report\Commands;

final class CloseReportCommand
{
    public function __construct(
        public readonly string $reportId,
        public readonly string $closingNotes,
    ) {}
}
