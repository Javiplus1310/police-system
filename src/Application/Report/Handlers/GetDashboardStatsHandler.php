<?php

declare(strict_types=1);

namespace Application\Report\Handlers;

use Application\Report\DTOs\DashboardStatsDTO;
use Domain\User\Repositories\UserRepositoryInterface;
use Domain\Officer\Repositories\OfficerRepositoryInterface;
use Domain\Report\Repositories\ReportRepositoryInterface;

final class GetDashboardStatsHandler
{
    public function __construct(
        private readonly UserRepositoryInterface    $userRepository,
        private readonly OfficerRepositoryInterface $officerRepository,
        private readonly ReportRepositoryInterface  $reportRepository,
    ) {}

    public function handle(): DashboardStatsDTO
    {
        return new DashboardStatsDTO(
            totalUsers:      $this->userRepository->count(),
            activeUsers:     count($this->userRepository->findAllActive()),
            totalOfficers:   $this->officerRepository->count(),
            totalReports:    $this->reportRepository->count(),
            reportsByStatus: $this->reportRepository->countByStatus(),
            reportsByType:   $this->reportRepository->countByType(),
            officersByUnit:  $this->officerRepository->countByUnit(),
        );
    }
}
