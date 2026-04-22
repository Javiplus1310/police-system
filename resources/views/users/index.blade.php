@extends('layouts.app')

@section('title', 'Usuarios')
@section('page-title', 'Gestión de Usuarios')

@section('content')

<div class="table-card">
    <div class="card-header-inst">
        <h6><i class="bi bi-people-fill me-2"></i>Listado de Usuarios</h6>
        <a href="{{ route('users.create') }}" class="btn-inst btn">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Usuario
        </a>
    </div>

    {{-- Filtro rápido --}}
    <div class="p-3 border-bottom" style="background:#f8fbff;">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-sm-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Buscar por nombre, email o placa..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-sm-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Todos los roles</option>
                    <option value="admin"      {{ request('role') === 'admin'      ? 'selected' : '' }}>Administrador</option>
                    <option value="supervisor" {{ request('role') === 'supervisor' ? 'selected' : '' }}>Supervisor</option>
                    <option value="officer"    {{ request('role') === 'officer'    ? 'selected' : '' }}>Oficial</option>
                    <option value="analyst"    {{ request('role') === 'analyst'    ? 'selected' : '' }}>Analista</option>
                    <option value="operator"   {{ request('role') === 'operator'   ? 'selected' : '' }}>Operador</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-inst">
                    <i class="bi bi-search me-1"></i>Filtrar
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary ms-1">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Nombre Completo</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <span style="font-family:'Oswald',sans-serif; font-size:14px;
                                         color:#003580; font-weight:600; letter-spacing:.5px;">
                                {{ $user['badge_number'] }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:#e8f0fb;
                                            display:flex;align-items:center;justify-content:center;
                                            font-weight:700;color:#003580;font-size:13px;flex-shrink:0;">
                                    {{ strtoupper(substr($user['full_name'], 0, 1)) }}
                                </div>
                                {{ $user['full_name'] }}
                            </div>
                        </td>
                        <td class="text-muted" style="font-size:13px;">{{ $user['email'] }}</td>
                        <td>
                            <span class="badge"
                                  style="background:#e8f0fb;color:#003580;font-size:12px;font-weight:600;">
                                {{ $user['role_label'] }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($user['is_active'])
                                <span class="badge badge-approved px-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>Activo
                                </span>
                            @else
                                <span class="badge badge-rejected px-2">
                                    <i class="bi bi-x-circle-fill me-1"></i>Inactivo
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($isAdmin)
                                <a href="{{ route('users.edit', $user['id']) }}"
                                class="btn btn-sm btn-outline-primary me-1" title="Editar">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                @if($user['is_active'] && $user['id'] !== session('user.id'))
                                    <form action="{{ route('users.deactivate', $user['id']) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('¿Desactivar a {{ $user['full_name'] }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Desactivar">
                                            <i class="bi bi-person-x-fill"></i>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted" style="font-size:12px;">Sin acceso</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No se encontraron usuarios
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
