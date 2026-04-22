<?php

declare(strict_types=1);

namespace Interfaces\Api\V1\Officers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Interfaces\Api\V1\ApiController;
use Domain\Officer\Repositories\OfficerRepositoryInterface;
use Domain\Officer\ValueObjects\OfficerId;
use Domain\Officer\ValueObjects\Rank;
use Domain\Officer\ValueObjects\Unit;

/**
 * CONTROLLER: OfficerController
 *
 * API REST para gestión de oficiales de la institución policial.
 *
 * Endpoints:
 *   GET  /api/v1/officers              → Listar oficiales (paginado)
 *   GET  /api/v1/officers/{id}         → Ver oficial
 *   GET  /api/v1/officers/units        → Listar unidades disponibles
 *   GET  /api/v1/officers/ranks        → Listar rangos disponibles
 *   GET  /api/v1/officers/by-unit/{u}  → Filtrar por unidad
 *   PUT  /api/v1/officers/{id}/assign  → Asignar a unidad
 *   PUT  /api/v1/officers/{id}/promote → Promover rango
 */
class OfficerController extends ApiController
{
    public function __construct(
        private readonly OfficerRepositoryInterface $officerRepository,
    ) {}

    /**
     * GET /api/v1/officers
     */
    public function index(Request $request): JsonResponse
    {
        $officers = $this->officerRepository->findAll(
            page:    (int) $request->query('page', 1),
            perPage: (int) $request->query('per_page', 15),
        );

        return $this->successResponse(
            array_map(fn($o) => $this->officerToArray($o), $officers)
        );
    }

    /**
     * GET /api/v1/officers/{id}
     */
    public function show(string $id): JsonResponse
    {
        $officer = $this->officerRepository->findById(OfficerId::fromString($id));

        if ($officer === null) {
            return $this->notFoundResponse('Oficial no encontrado.');
        }

        return $this->successResponse($this->officerToArray($officer));
    }

    /**
     * GET /api/v1/officers/by-unit/{unitCode}
     */
    public function byUnit(string $unitCode): JsonResponse
    {
        try {
            $unit     = Unit::fromCode(strtoupper($unitCode));
            $officers = $this->officerRepository->findByUnit($unit);

            return $this->successResponse(
                array_map(fn($o) => $this->officerToArray($o), $officers)
            );
        } catch (\InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * PUT /api/v1/officers/{id}/assign
     * Asignar oficial a una unidad
     */
    public function assignUnit(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'unit' => ['required', 'string', 'in:' . implode(',', array_keys(Unit::allUnits()))],
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $officer = $this->officerRepository->findById(OfficerId::fromString($id));

        if ($officer === null) {
            return $this->notFoundResponse('Oficial no encontrado.');
        }

        try {
            $officer->assignToUnit(Unit::fromCode($request->input('unit')));
            $this->officerRepository->save($officer);

            return $this->successResponse(
                $this->officerToArray($officer),
                'Oficial asignado a la unidad exitosamente.'
            );
        } catch (\DomainException $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/v1/officers/{id}/promote
     * Promover a un nuevo rango
     */
    public function promote(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'rank' => ['required', 'string', 'in:' . implode(',', Rank::allRanks())],
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $officer = $this->officerRepository->findById(OfficerId::fromString($id));

        if ($officer === null) {
            return $this->notFoundResponse('Oficial no encontrado.');
        }

        try {
            $officer->promote(Rank::fromString($request->input('rank')));
            $this->officerRepository->save($officer);

            return $this->successResponse(
                $this->officerToArray($officer),
                'Rango actualizado exitosamente.'
            );
        } catch (\DomainException $e) {
            return $this->errorResponse($e->getMessage(), 409);
        }
    }

    /**
     * GET /api/v1/officers/units
     */
    public function units(): JsonResponse
    {
        $units = array_map(
            fn($code, $name) => ['code' => $code, 'name' => $name],
            array_keys(Unit::allUnits()),
            array_values(Unit::allUnits())
        );

        return $this->successResponse($units);
    }

    /**
     * GET /api/v1/officers/ranks
     */
    public function ranks(): JsonResponse
    {
        $ranks = array_map(
            fn($r) => ['value' => $r, 'label' => Rank::fromString($r)->label(), 'level' => Rank::fromString($r)->level()],
            Rank::allRanks()
        );

        return $this->successResponse($ranks);
    }

    private function officerToArray(\Domain\Officer\Entities\Officer $officer): array
    {
        return [
            'id'        => $officer->id()->value(),
            'user_id'   => $officer->userId(),
            'full_name' => $officer->fullName(),
            'rank'      => $officer->rank()->value(),
            'rank_label'=> $officer->rank()->label(),
            'rank_level'=> $officer->rank()->level(),
            'unit'      => $officer->unit()->code(),
            'unit_name' => $officer->unit()->name(),
            'is_active' => $officer->isActive(),
            'joined_at' => $officer->joinedAt()->format('Y-m-d'),
        ];
    }
}
