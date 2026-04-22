<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent\Repositories;

use Domain\Report\Entities\Report;
use Domain\Report\Repositories\ReportRepositoryInterface;
use Domain\Report\ValueObjects\ReportId;
use Domain\Report\ValueObjects\ReportStatus;
use Domain\Report\ValueObjects\ReportType;
use Infrastructure\Persistence\Eloquent\Models\ReportModel;

/**
 * REPOSITORIO ELOQUENT: EloquentReportRepository
 *
 * Base de datos: MySQL 8.x
 * Tabla: reports (InnoDB)
 * FK: reports.officer_id → officers.id
 *
 * Aprovecha funciones nativas de MySQL:
 *   - GROUP BY para estadísticas de dashboard
 *   - BETWEEN para rangos de fecha
 *   - INDEX en columnas status, type, officer_id
 */
final class EloquentReportRepository implements ReportRepositoryInterface
{
    public function findById(ReportId $id): ?Report
    {
        $model = ReportModel::find($id->value());
        return $model ? $this->toDomain($model) : null;
    }

    public function findAll(int $page = 1, int $perPage = 15): array
    {
        return ReportModel::orderByDesc('created_at')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get()
            ->map(fn(ReportModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function findByOfficer(string $officerId): array
    {
        return ReportModel::where('officer_id', $officerId)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(ReportModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function findByStatus(ReportStatus $status): array
    {
        return ReportModel::where('status', $status->value())
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(ReportModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function findByType(ReportType $type): array
    {
        return ReportModel::where('type', $type->value())
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(ReportModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function findByDateRange(\DateTimeImmutable $from, \DateTimeImmutable $to): array
    {
        // MySQL: BETWEEN es inclusivo en ambos extremos
        return ReportModel::whereBetween('created_at', [
                $from->format('Y-m-d H:i:s'),
                $to->format('Y-m-d H:i:s'),
            ])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(ReportModel $m) => $this->toDomain($m))
            ->toArray();
    }

    public function save(Report $report): void
    {
        ReportModel::updateOrCreate(
            ['id' => $report->id()->value()],
            [
                'officer_id'    => $report->officerId(),
                'title'         => $report->title(),
                'description'   => $report->description(),
                'type'          => $report->type()->value(),
                'status'        => $report->status()->value(),
                'closing_notes' => $report->closingNotes(),
                'closed_at'     => $report->closedAt()?->format('Y-m-d H:i:s'),
            ]
        );
    }

    public function delete(ReportId $id): void
    {
        ReportModel::destroy($id->value());
    }

    public function count(): int
    {
        return ReportModel::count();
    }

    /**
     * Estadísticas agrupadas por estado para el dashboard.
     * MySQL GROUP BY con COUNT — una sola query eficiente.
     * Ejemplo: ['pending' => 12, 'approved' => 45, 'closed' => 30]
     */
    public function countByStatus(): array
    {
        return ReportModel::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Estadísticas agrupadas por tipo para el dashboard.
     * Ejemplo: ['incidente' => 8, 'patrullaje' => 20, ...]
     */
    public function countByType(): array
    {
        return ReportModel::selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();
    }

    // =========================================================
    // MAPEO: MySQL Record → Domain Entity
    // =========================================================

    private function toDomain(ReportModel $model): Report
    {
        return Report::reconstitute(
            id:           ReportId::fromString($model->id),
            officerId:    $model->officer_id,
            title:        $model->title,
            description:  $model->description,
            type:         ReportType::fromString($model->type),
            status:       ReportStatus::fromString($model->status),
            createdAt:    new \DateTimeImmutable($model->created_at->toDateTimeString()),
            closedAt:     $model->closed_at
                            ? new \DateTimeImmutable($model->closed_at->toDateTimeString())
                            : null,
            closingNotes: $model->closing_notes,
        );
    }
}
