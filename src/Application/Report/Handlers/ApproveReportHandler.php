<?php

declare(strict_types=1);

namespace Application\Report\Handlers;

use Application\Report\Commands\ApproveReportCommand;
use Application\Report\Commands\CloseReportCommand;
use Application\Report\DTOs\ReportDTO;
use Domain\Report\Repositories\ReportRepositoryInterface;
use Domain\Report\ValueObjects\ReportId;

final class ApproveReportHandler
{
    public function __construct(
        private readonly ReportRepositoryInterface $reportRepository,
    ) {}

    public function handle(ApproveReportCommand $command): ReportDTO
    {
        $report = $this->reportRepository->findById(ReportId::fromString($command->reportId));

        if ($report === null) {
            throw new \DomainException("Reporte no encontrado: {$command->reportId}");
        }

        $report->approve(); // La entidad valida el estado internamente

        $this->reportRepository->save($report);

        return ReportDTO::fromEntity($report);
    }
}
