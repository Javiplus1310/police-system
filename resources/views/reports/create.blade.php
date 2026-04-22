@extends('layouts.app')

@section('title', 'Nuevo Parte')
@section('page-title', 'Crear Nuevo Parte')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header-inst">
                <h6><i class="bi bi-file-earmark-plus-fill me-2"></i>Registrar nuevo parte policial</h6>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="p-4">
                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reports.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Título del Parte *</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="Ej: Parte por incidente en sector norte"
                                   value="{{ old('title') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de Parte *</label>
                            <select name="type" class="form-select" required>
                                <option value="">Seleccionar tipo...</option>
                                @foreach($types as $type)
                                    <option value="{{ $type['value'] }}"
                                        {{ old('type') === $type['value'] ? 'selected' : '' }}>
                                        {{ $type['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Oficial Responsable *</label>
                            <select name="officer_id" class="form-select" required>
                                <option value="">Seleccionar oficial...</option>
                                @foreach($officers as $officer)
                                    <option value="{{ $officer['id'] }}"
                                        {{ old('officer_id') === $officer['id'] ? 'selected' : '' }}>
                                        {{ $officer['full_name'] }} — {{ $officer['rank_label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Descripción *</label>
                            <textarea name="description" class="form-control" rows="6"
                                      placeholder="Describe detalladamente los hechos ocurridos..."
                                      required minlength="10">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn-inst btn">
                            <i class="bi bi-file-earmark-check-fill me-1"></i>Registrar Parte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
