<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent\Repositories;

use Domain\Officer\Entities\Officer;
use Domain\Officer\Repositories\OfficerRepositoryInterface;
use Domain\Officer\ValueObjects\OfficerId;
use Domain\Officer\ValueObjects\Rank;
use Domain\Officer\ValueObjects\Unit;
use Infrastructure\Persistence\Eloquent\Models\OfficerModel;

/**
 * REPOSITORIO ELOQUENT: EloquentOfficerRepository
 *
 * Base de datos: MySQL 8.x
 * Tabla: officers (InnoDB)
 * FK: officer.user_id → users.id (CASCADE DELETE)
 */
final class EloquentOfficerRepository implements OfficerRepositoryInterface
{
    public function findById(OfficerId $id): ?Officer
    {
        $model = OfficerModel::find($id->value());
        return $model ? $this->toDomain($model) : null;
    }

    public function findByUserId(string $userId): ?Officer
    {
        $model = OfficerModel::where('user_id', $userId)->first();
        return $model ? $this->toDomain($model) : null;
    }

    public function findAll(int $page = 1, int $perPage = 15): array
    {
        return OfficerModel::orderBy('full_name')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get()
            ->map(fn(OfficerModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function findByUnit(Unit $unit): array
    {
        return OfficerModel::where('unit', $unit->code())
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get()
            ->map(fn(OfficerModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function findByRank(Rank $rank): array
    {
        return OfficerModel::where('rank', $rank->value())
            ->where('is_active', true)
            ->get()
            ->map(fn(OfficerModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function save(Officer $officer): void
    {
        OfficerModel::updateOrCreate(
            ['id' => $officer->id()->value()],
            [
                'user_id'   => $officer->userId(),
                'full_name' => $officer->fullName(),
                'rank'      => $officer->rank()->value(),
                'unit'      => $officer->unit()->code(),
                'is_active' => $officer->isActive(),
                'joined_at' => $officer->joinedAt()->format('Y-m-d H:i:s'),
            ]
        );
    }

    public function delete(OfficerId $id): void
    {
        OfficerModel::destroy($id->value());
    }

    public function count(): int
    {
        return OfficerModel::where('is_active', true)->count();
    }

    /**
     * Retorna conteo agrupado por unidad.
     * Usa GROUP BY de MySQL para eficiencia.
     * Ejemplo: ['CENTRAL' => 25, 'NORTE' => 12, ...]
     */
    public function countByUnit(): array
    {
        return OfficerModel::where('is_active', true)
            ->selectRaw('unit, COUNT(*) as total')
            ->groupBy('unit')
            ->pluck('total', 'unit')
            ->toArray();
    }

    // =========================================================
    // MAPEO: MySQL Record → Domain Entity
    // =========================================================

    private function toDomain(OfficerModel $model): Officer
    {
        return Officer::reconstitute(
            id:       OfficerId::fromString($model->id),
            userId:   $model->user_id,
            fullName: $model->full_name,
            rank:     Rank::fromString($model->rank),
            unit:     Unit::fromCode($model->unit),
            isActive: (bool) $model->is_active,
            joinedAt: new \DateTimeImmutable($model->joined_at->toDateTimeString()),
        );
    }
}
