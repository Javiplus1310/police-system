<?php

declare(strict_types=1);

namespace Interfaces\Api\V1\Reports;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Interfaces\Api\V1\ApiController;
use Application\Report\Commands\CreateReportCommand;
use Application\Report\Commands\ApproveReportCommand;
use Application\Report\Commands\CloseReportCommand;
use Application\Report\Handlers\CreateReportHandler;
use Application\Report\Handlers\ApproveReportHandler;
use Application\Report\Handlers\CloseReportHandler;
use Application\Report\Handlers\GetDashboardStatsHandler;
use Domain\Report\Repositories\ReportRepositoryInterface;
use Domain\Report\ValueObjects\ReportId;
use Domain\Report\ValueObjects\ReportType;
use Domain\Report\ValueObjects\ReportStatus;

/**
 * CONTROLLER: ReportController
 *
 * API REST para gestión de partes/reportes policiales.
 *
 * Endpoints:
 *   GET  /api/v1/reports                    → Listar reportes (paginado + filtros)
 *   POST /api/v1/reports                    → Crear reporte
 *   GET  /api/v1/reports/{id}               → Ver reporte
 *   PUT  /api/v1/reports/{id}/approve       → Aprobar reporte
 *   PUT  /api/v1/reports/{id}/close         → Cerrar reporte
 *   GET  /api/v1/reports/dashboard          → Estadísticas del dashboard
 *   GET  /api/v1/reports/types              → Tipos de reporte disponibles
 */
class ReportController extends ApiController
{
    public function __construct(
        private readonly CreateReportHandler      $createHandler,
        private readonly ApproveReportHandler     $approveHandler,
        private readonly CloseReportHandler       $closeHandler,
        private readonly GetDashboardStatsHandler $dashboardHandler,
        private readonly ReportRepositoryInterface $reportRepository,
    ) {}

    /**
     * GET /api/v1/reports
     * Soporta filtros: ?status=pending&type=incidente&page=1
     */
    public function index(Request $request): JsonResponse
    {
        // Filtro por estado
        if ($status = $request->query('status')) {
            try {
                $reports = $this->reportRepository->findByStatus(ReportStatus::fromString($status));
                return $this->successResponse(array_map(fn($r) => $this->reportToArray($r), $reports));
            } catch (\InvalidArgumentException $e) {
                return $this->errorResponse($e->getMessage(), 422);
            }
        }

        // Filtro por tipo
        if ($type = $request->query('type')) {
            try {
                $reports = $this->reportRepository->findByType(ReportType::fromString($type));
                return $this->successResponse(array_map(fn($r) => $this->reportToArray($r), $reports));
            } catch (\InvalidArgumentException $e) {
                return $this->errorResponse($e->getMessage(), 422);
            }
        }

        // Sin filtro — paginado
        $reports = $this->reportRepository->findAll(
            page:    (int) $request->query('page', 1),
            perPage: (int) $request->query('per_page', 15),
        );

        return $this->successResponse(
            array_map(fn($r) => $this->reportToArray($r), $reports)
        );
    }

    /**
     * POST /api/v1/reports
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'officer_id'  => ['required', 'string', 'uuid'],
            'title'       => ['required', 'string', 'min:5', 'max:300'],
            'description' => ['required', 'string', 'min:10'],
            'type'        => ['required', 'string', 'in:' . implode(',', array_keys(ReportType::allTypes()))],
        ], [
            'type.in' => 'El tipo debe ser uno de: ' . implode(', ', array_keys(ReportType::allTypes())),
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $reportDTO = $this->createHandler->handle(
                new CreateReportCommand(
                    officerId:   $request->input('officer_id'),
                    title:       $request->input('title'),
                    description: $request->input('description'),
                    type:        $request->input('type'),
                )
            );

            return $this->createdResponse($reportDTO->toArray(), 'Reporte creado exitosamente.');

        } catch (\InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * GET /api/v1/reports/{id}
     */
    public function show(string $id): JsonResponse
    {
        $report = $this->reportRepository->findById(ReportId::fromString($id));

        if ($report === null) {
            return $this->notFoundResponse('Reporte no encontrado.');
        }

        return $this->successResponse($this->reportToArray($report));
    }

    /**
     * PUT /api/v1/reports/{id}/approve
     * Solo supervisores/admins
     */
    public function approve(string $id): JsonResponse
    {
        try {
            $reportDTO = $this->approveHandler->handle(new ApproveReportCommand($id));
            return $this->successResponse($reportDTO->toArray(), 'Reporte aprobado exitosamente.');
        } catch (\DomainException $e) {
            return $this->errorResponse($e->getMessage(), 409);
        }
    }

    /**
     * PUT /api/v1/reports/{id}/close
     */
    public function close(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'closing_notes' => ['required', 'string', 'min:10'],
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $reportDTO = $this->closeHandler->handle(
                new CloseReportCommand(
                    reportId:     $id,
                    closingNotes: $request->input('closing_notes'),
                )
            );
            return $this->successResponse($reportDTO->toArray(), 'Reporte cerrado exitosamente.');
        } catch (\DomainException $e) {
            return $this->errorResponse($e->getMessage(), 409);
        }
    }

    /**
     * GET /api/v1/reports/dashboard
     * Estadísticas consolidadas para el panel de control
     */
    public function dashboard(): JsonResponse
    {
        $stats = $this->dashboardHandler->handle();
        return $this->successResponse($stats->toArray(), 'Estadísticas del dashboard.');
    }

    /**
     * GET /api/v1/reports/types
     */
    public function types(): JsonResponse
    {
        $types = array_map(
            fn($value, $label) => ['value' => $value, 'label' => $label],
            array_keys(ReportType::allTypes()),
            array_values(ReportType::allTypes())
        );

        return $this->successResponse($types);
    }

    private function reportToArray(\Domain\Report\Entities\Report $report): array
    {
        return [
            'id'            => $report->id()->value(),
            'officer_id'    => $report->officerId(),
            'title'         => $report->title(),
            'description'   => $report->description(),
            'type'          => $report->type()->value(),
            'type_label'    => $report->type()->label(),
            'status'        => $report->status()->value(),
            'created_at'    => $report->createdAt()->format('Y-m-d H:i:s'),
            'closed_at'     => $report->closedAt()?->format('Y-m-d H:i:s'),
            'closing_notes' => $report->closingNotes(),
        ];
    }
}
