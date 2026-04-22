<?php

declare(strict_types=1);

namespace Interfaces\Api\V1\Users;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Interfaces\Api\V1\ApiController;
use Application\User\Commands\CreateUserCommand;
use Application\User\Commands\UpdateUserCommand;
use Application\User\Commands\DeactivateUserCommand;
use Application\User\Queries\GetUserByIdQuery;
use Application\User\Queries\GetAllUsersQuery;
use Application\User\Handlers\CreateUserHandler;
use Application\User\Handlers\UpdateUserHandler;
use Application\User\Handlers\DeactivateUserHandler;
use Application\User\Handlers\GetUserByIdHandler;
use Application\User\Handlers\GetAllUsersHandler;
use Domain\User\Exceptions\UserNotFoundException;
use Domain\User\Exceptions\UserAlreadyExistsException;
use Domain\User\ValueObjects\UserRole;

/**
 * CONTROLLER: UserController
 *
 * API RESTful para gestión de usuarios del sistema policial.
 * Todos los endpoints requieren autenticación (auth:sanctum).
 * Los endpoints de escritura requieren rol 'admin'.
 *
 * Endpoints:
 *   GET    /api/v1/users           → Listar usuarios (paginado)
 *   POST   /api/v1/users           → Crear usuario
 *   GET    /api/v1/users/{id}      → Ver usuario
 *   PUT    /api/v1/users/{id}      → Actualizar usuario
 *   DELETE /api/v1/users/{id}      → Desactivar usuario
 *   GET    /api/v1/users/roles     → Listar roles disponibles
 */
class UserController extends ApiController
{
    public function __construct(
        private readonly CreateUserHandler    $createHandler,
        private readonly UpdateUserHandler    $updateHandler,
        private readonly DeactivateUserHandler $deactivateHandler,
        private readonly GetUserByIdHandler   $getByIdHandler,
        private readonly GetAllUsersHandler   $getAllHandler,
    ) {}

    /**
     * GET /api/v1/users
     */
    public function index(Request $request): JsonResponse
    {
        $users = $this->getAllHandler->handle(
            new GetAllUsersQuery(
                page:    (int) $request->query('page', 1),
                perPage: (int) $request->query('per_page', 15),
            )
        );

        return $this->successResponse(
            array_map(fn($u) => $u->toArray(), $users)
        );
    }

    /**
     * POST /api/v1/users
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email'        => ['required', 'email', 'max:180'],
            'badge_number' => ['required', 'string', 'regex:/^POL-\d{5}$/i'],
            'full_name'    => ['required', 'string', 'min:3', 'max:200'],
            'role'         => ['required', 'string', 'in:' . implode(',', UserRole::allRoles())],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'badge_number.regex' => 'El número de placa debe tener el formato POL-XXXXX (ej: POL-00123).',
            'role.in'            => 'El rol debe ser uno de: ' . implode(', ', UserRole::allRoles()),
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $userDTO = $this->createHandler->handle(
                new CreateUserCommand(
                    email:       $request->input('email'),
                    badgeNumber: strtoupper($request->input('badge_number')),
                    fullName:    $request->input('full_name'),
                    role:        $request->input('role'),
                    password:    $request->input('password'),
                )
            );

            return $this->createdResponse($userDTO->toArray(), 'Usuario creado exitosamente.');

        } catch (UserAlreadyExistsException $e) {
            return $this->errorResponse($e->getMessage(), 409);
        } catch (\InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * GET /api/v1/users/{id}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $userDTO = $this->getByIdHandler->handle(new GetUserByIdQuery($id));
            return $this->successResponse($userDTO->toArray());
        } catch (UserNotFoundException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * PUT /api/v1/users/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'full_name' => ['required', 'string', 'min:3', 'max:200'],
            'role'      => ['required', 'string', 'in:' . implode(',', UserRole::allRoles())],
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $userDTO = $this->updateHandler->handle(
                new UpdateUserCommand(
                    userId:   $id,
                    fullName: $request->input('full_name'),
                    role:     $request->input('role'),
                )
            );

            return $this->successResponse($userDTO->toArray(), 'Usuario actualizado exitosamente.');

        } catch (UserNotFoundException $e) {
            return $this->notFoundResponse($e->getMessage());
        }
    }

    /**
     * DELETE /api/v1/users/{id}
     * Desactivación lógica — no elimina el registro MySQL
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->deactivateHandler->handle(new DeactivateUserCommand($id));
            return $this->successResponse(null, 'Usuario desactivado exitosamente.');
        } catch (UserNotFoundException $e) {
            return $this->notFoundResponse($e->getMessage());
        } catch (\DomainException $e) {
            return $this->errorResponse($e->getMessage(), 409);
        }
    }

    /**
     * GET /api/v1/users/roles
     */
    public function roles(): JsonResponse
    {
        $roles = array_map(
            fn($role) => ['value' => $role, 'label' => \Domain\User\ValueObjects\UserRole::fromString($role)->label()],
            UserRole::allRoles()
        );

        return $this->successResponse($roles);
    }
}
