<?php

declare(strict_types=1);

namespace Application\Report\Handlers;

use Application\Report\Commands\CreateReportCommand;
use Application\Report\Commands\ApproveReportCommand;
use Application\Report\Commands\CloseReportCommand;
use Application\Report\DTOs\ReportDTO;
use Domain\Report\Entities\Report;
use Domain\Report\Repositories\ReportRepositoryInterface;
use Domain\Report\ValueObjects\ReportId;
use Domain\Report\ValueObjects\ReportType;

final class CreateReportHandler
{
    public function __construct(
        private readonly ReportRepositoryInterface $reportRepository,
    ) {}

    public function handle(CreateReportCommand $command): ReportDTO
    {
        $report = Report::create(
            id:          ReportId::generate(),
            officerId:   $command->officerId,
            title:       $command->title,
            description: $command->description,
            type:        ReportType::fromString($command->type),
        );

        $this->reportRepository->save($report);

        return ReportDTO::fromEntity($report);
    }
}
