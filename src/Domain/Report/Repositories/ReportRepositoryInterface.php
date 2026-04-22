<?php

declare(strict_types=1);

namespace Domain\Report\Repositories;

use Domain\Report\Entities\Report;
use Domain\Report\ValueObjects\ReportId;
use Domain\Report\ValueObjects\ReportStatus;
use Domain\Report\ValueObjects\ReportType;

interface ReportRepositoryInterface
{
    public function findById(ReportId $id): ?Report;

    /** @return Report[] */
    public function findAll(int $page = 1, int $perPage = 15): array;

    /** @return Report[] */
    public function findByOfficer(string $officerId): array;

    /** @return Report[] */
    public function findByStatus(ReportStatus $status): array;

    /** @return Report[] */
    public function findByType(ReportType $type): array;

    /** @return Report[] */
    public function findByDateRange(\DateTimeImmutable $from, \DateTimeImmutable $to): array;

    public function save(Report $report): void;
    public function delete(ReportId $id): void;
    public function count(): int;
    public function countByStatus(): array;
    public function countByType(): array;
}
