<?php

declare(strict_types=1);

namespace Application\Report\DTOs;

final class DashboardStatsDTO
{
    public function __construct(
        public readonly int   $totalUsers,
        public readonly int   $activeUsers,
        public readonly int   $totalOfficers,
        public readonly int   $totalReports,
        public readonly array $reportsByStatus,   // ['pending' => 12, 'approved' => 45, ...]
        public readonly array $reportsByType,     // ['incidente' => 8, ...]
        public readonly array $officersByUnit,    // ['CENTRAL' => 25, ...]
    ) {}

    public function toArray(): array
    {
        return [
            'total_users'      => $this->totalUsers,
            'active_users'     => $this->activeUsers,
            'total_officers'   => $this->totalOfficers,
            'total_reports'    => $this->totalReports,
            'reports_by_status' => $this->reportsByStatus,
            'reports_by_type'  => $this->reportsByType,
            'officers_by_unit' => $this->officersByUnit,
        ];
    }
}
