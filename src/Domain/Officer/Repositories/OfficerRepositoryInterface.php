<?php

declare(strict_types=1);

namespace Domain\Officer\Repositories;

use Domain\Officer\Entities\Officer;
use Domain\Officer\ValueObjects\OfficerId;
use Domain\Officer\ValueObjects\Unit;
use Domain\Officer\ValueObjects\Rank;

interface OfficerRepositoryInterface
{
    public function findById(OfficerId $id): ?Officer;
    public function findByUserId(string $userId): ?Officer;

    /** @return Officer[] */
    public function findAll(int $page = 1, int $perPage = 15): array;

    /** @return Officer[] */
    public function findByUnit(Unit $unit): array;

    /** @return Officer[] */
    public function findByRank(Rank $rank): array;

    public function save(Officer $officer): void;
    public function delete(OfficerId $id): void;
    public function count(): int;
    public function countByUnit(): array;
}
