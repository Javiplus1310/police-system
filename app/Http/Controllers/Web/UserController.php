<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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

class UserController extends Controller
{
    public function __construct(
        private readonly CreateUserHandler     $createHandler,
        private readonly UpdateUserHandler     $updateHandler,
        private readonly DeactivateUserHandler $deactivateHandler,
        private readonly GetUserByIdHandler    $getByIdHandler,
        private readonly GetAllUsersHandler    $getAllHandler,
    ) {}

    private function getRoles(): array
    {
        return array_map(
            fn($r) => ['value' => $r, 'label' => UserRole::fromString($r)->label()],
            UserRole::allRoles()
        );
    }

    public function index(Request $request)
    {
        // Traer todos los usuarios (sin paginación limitada para poder filtrar)
        $allUsers = $this->getAllHandler->handle(
            new GetAllUsersQuery(page: 1, perPage: 200)
        );

        $users = array_map(fn($u) => $u->toArray(), $allUsers);

        // ── Filtro por búsqueda de texto ──
        if ($search = trim($request->query('search', ''))) {
            $search = strtolower($search);
            $users  = array_filter($users, function ($u) use ($search) {
                return str_contains(strtolower($u['full_name']),    $search)
                    || str_contains(strtolower($u['email']),        $search)
                    || str_contains(strtolower($u['badge_number']), $search);
            });
        }

        // ── Filtro por rol ──
        if ($role = $request->query('role', '')) {
            $users = array_filter($users, fn($u) => $u['role'] === $role);
        }

        $users = array_values($users); // Re-indexar

        $roles     = $this->getRoles();
        $isAdmin   = session('user.role') === 'admin';

        return view('users.index', compact('users', 'roles', 'isAdmin'));
    }

    public function create()
    {
        // Solo admin puede crear usuarios
        if (session('user.role') !== 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'No tienes permisos para crear usuarios.');
        }
        return view('users.form', ['roles' => $this->getRoles()]);
    }

    public function store(Request $request)
    {
        if (session('user.role') !== 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Acción no permitida.');
        }

        try {
            $this->createHandler->handle(new CreateUserCommand(
                email:       $request->input('email'),
                badgeNumber: strtoupper($request->input('badge_number')),
                fullName:    $request->input('full_name'),
                role:        $request->input('role'),
                password:    $request->input('password'),
            ));
            return redirect()->route('users.index')
                ->with('success', 'Usuario creado exitosamente.');
        } catch (UserAlreadyExistsException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit(string $id)
    {
        if (session('user.role') !== 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Solo el administrador puede editar usuarios.');
        }

        try {
            $user = $this->getByIdHandler->handle(new GetUserByIdQuery($id))->toArray();
        } catch (UserNotFoundException $e) {
            return redirect()->route('users.index')->with('error', 'Usuario no encontrado.');
        }

        return view('users.form', ['user' => $user, 'roles' => $this->getRoles()]);
    }

    public function update(Request $request, string $id)
    {
        if (session('user.role') !== 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Acción no permitida.');
        }

        try {
            $this->updateHandler->handle(new UpdateUserCommand(
                userId:   $id,
                fullName: $request->input('full_name'),
                role:     $request->input('role'),
            ));
            return redirect()->route('users.index')
                ->with('success', 'Usuario actualizado correctamente.');
        } catch (UserNotFoundException $e) {
            return redirect()->route('users.index')->with('error', $e->getMessage());
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function deactivate(string $id)
    {
        if (session('user.role') !== 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Solo el administrador puede desactivar usuarios.');
        }

        // Evitar que el admin se desactive a sí mismo
        if ($id === session('user.id')) {
            return redirect()->route('users.index')
                ->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        try {
            $this->deactivateHandler->handle(new DeactivateUserCommand($id));
            return redirect()->route('users.index')
                ->with('success', 'Usuario desactivado correctamente.');
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', $e->getMessage());
        }
    }

    public function profile()
    {
        try {
            $user = $this->getByIdHandler->handle(
                new GetUserByIdQuery(session('user.id'))
            )->toArray();
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'No se pudo cargar el perfil.');
        }

        return view('users.profile', compact('user'));
    }
}