<?php

declare(strict_types=1);

namespace Application\Report\Handlers;

use Application\Report\Commands\CloseReportCommand;
use Application\Report\DTOs\ReportDTO;
use Domain\Report\Repositories\ReportRepositoryInterface;
use Domain\Report\ValueObjects\ReportId;

final class CloseReportHandler
{
    public function __construct(
        private readonly ReportRepositoryInterface $reportRepository,
    ) {}

    public function handle(CloseReportCommand $command): ReportDTO
    {
        $report = $this->reportRepository->findById(ReportId::fromString($command->reportId));

        if ($report === null) {
            throw new \DomainException("Reporte no encontrado: {$command->reportId}");
        }

        $report->close($command->closingNotes);

        $this->reportRepository->save($report);

        return ReportDTO::fromEntity($report);
    }
}
