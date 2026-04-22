@extends('layouts.app')

@section('title', isset($user) ? 'Editar Usuario' : 'Nuevo Usuario')
@section('page-title', isset($user) ? 'Editar Usuario' : 'Nuevo Usuario')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-header-inst">
                <h6>
                    <i class="bi bi-{{ isset($user) ? 'pencil-fill' : 'person-plus-fill' }} me-2"></i>
                    {{ isset($user) ? 'Editar datos del usuario' : 'Registrar nuevo usuario' }}
                </h6>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="p-4">
                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ isset($user) ? route('users.update', $user['id']) : route('users.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($user)) @method('PUT') @endif

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" name="full_name" class="form-control"
                                   placeholder="Ej: Juan Pérez López"
                                   value="{{ old('full_name', $user['full_name'] ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Número de Placa *</label>
                            <input type="text" name="badge_number" class="form-control"
                                   placeholder="POL-00123"
                                   value="{{ old('badge_number', $user['badge_number'] ?? '') }}"
                                   {{ isset($user) ? 'readonly' : 'required' }}>
                            <div class="form-text">Formato: POL-XXXXX</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Correo Institucional *</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="usuario@policia.cl"
                                   value="{{ old('email', $user['email'] ?? '') }}"
                                   {{ isset($user) ? 'readonly' : 'required' }}>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Rol *</label>
                            <select name="role" class="form-select" required>
                                <option value="">Seleccionar rol...</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role['value'] }}"
                                        {{ old('role', $user['role'] ?? '') === $role['value'] ? 'selected' : '' }}>
                                        {{ $role['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if(!isset($user))
                        <div class="col-md-6">
                            <label class="form-label">Contraseña *</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="Mínimo 8 caracteres" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Confirmar Contraseña *</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="Repite la contraseña" required>
                        </div>
                        @endif

                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn-inst btn">
                            <i class="bi bi-{{ isset($user) ? 'save-fill' : 'person-plus-fill' }} me-1"></i>
                            {{ isset($user) ? 'Guardar Cambios' : 'Registrar Usuario' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
