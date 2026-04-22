<?php declare(strict_types=1);

namespace Application\Report\Commands;

final class ApproveReportCommand
{
    public function __construct(public readonly string $reportId) {}
}
