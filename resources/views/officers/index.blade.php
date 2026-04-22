@extends('layouts.app')

@section('title', 'Oficiales')
@section('page-title', 'Gestión de Oficiales')

@section('content')

<div class="table-card">
    <div class="card-header-inst">
        <h6><i class="bi bi-shield-fill-check me-2"></i>Listado de Oficiales</h6>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <select name="unit" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Todas las unidades</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit['code'] }}"
                            {{ request('unit') === $unit['code'] ? 'selected' : '' }}>
                            {{ $unit['name'] }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Rango</th>
                    <th>Unidad</th>
                    <th>Ingreso</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($officers as $officer)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;
                                            background:linear-gradient(135deg,#003580,#1a56a0);
                                            display:flex;align-items:center;justify-content:center;
                                            font-weight:700;color:#fff;font-size:13px;flex-shrink:0;">
                                    {{ strtoupper(substr($officer['full_name'], 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:14px;">{{ $officer['full_name'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge"
                                  style="background:#e8f0fb;color:#003580;font-size:11.5px;font-weight:600;">
                                <i class="bi bi-star-fill me-1" style="font-size:9px;"></i>
                                {{ $officer['rank_label'] }}
                            </span>
                        </td>
                        <td>
                            <i class="bi bi-building me-1" style="color:#6b7c99;"></i>
                            {{ $officer['unit_name'] }}
                        </td>
                        <td class="text-muted" style="font-size:13px;">
                            {{ \Carbon\Carbon::parse($officer['joined_at'])->format('d/m/Y') }}
                        </td>
                        <td class="text-center">
                            @if($officer['is_active'])
                                <span class="badge badge-approved px-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>Activo
                                </span>
                            @else
                                <span class="badge badge-rejected px-2">Inactivo</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalAsignar"
                                    data-id="{{ $officer['id'] }}"
                                    data-nombre="{{ $officer['full_name'] }}"
                                    title="Asignar Unidad">
                                <i class="bi bi-geo-alt-fill"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalPromover"
                                    data-id="{{ $officer['id'] }}"
                                    data-nombre="{{ $officer['full_name'] }}"
                                    data-rango="{{ $officer['rank'] }}"
                                    title="Promover Rango">
                                <i class="bi bi-arrow-up-circle-fill"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No se encontraron oficiales
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Asignar Unidad --}}
<div class="modal fade" id="modalAsignar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px; border:none;">
            <div class="modal-header" style="background:#003580; color:#fff; border-radius:12px 12px 0 0;">
                <h5 class="modal-title" style="font-family:'Oswald',sans-serif;">
                    <i class="bi bi-geo-alt-fill me-2"></i>Asignar Unidad
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAsignar" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <p class="text-muted mb-3" id="textoAsignar"></p>
                    <label class="form-label">Nueva Unidad</label>
                    <select name="unit" class="form-select" required>
                        @foreach($units as $unit)
                            <option value="{{ $unit['code'] }}">{{ $unit['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-inst btn">
                        <i class="bi bi-check-lg me-1"></i>Asignar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Promover Rango --}}
<div class="modal fade" id="modalPromover" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px; border:none;">
            <div class="modal-header" style="background:#c9a84c; color:#002060; border-radius:12px 12px 0 0;">
                <h5 class="modal-title" style="font-family:'Oswald',sans-serif;">
                    <i class="bi bi-arrow-up-circle-fill me-2"></i>Promover Rango
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formPromover" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <p class="text-muted mb-3" id="textoPromover"></p>
                    <label class="form-label">Nuevo Rango</label>
                    <select name="rank" class="form-select" required>
                        @foreach($ranks as $rank)
                            <option value="{{ $rank['value'] }}">
                                {{ $rank['label'] }} (Nivel {{ $rank['level'] }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-gold btn">
                        <i class="bi bi-star-fill me-1"></i>Promover
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Cargar datos en modal Asignar
    document.getElementById('modalAsignar').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('textoAsignar').textContent =
            'Asignar nueva unidad a: ' + btn.dataset.nombre;
        document.getElementById('formAsignar').action =
            '/web/officers/' + btn.dataset.id + '/assign';
    });

    // Cargar datos en modal Promover
    document.getElementById('modalPromover').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('textoPromover').textContent =
            'Promover rango de: ' + btn.dataset.nombre;
        document.getElementById('formPromover').action =
            '/web/officers/' + btn.dataset.id + '/promote';
    });
</script>
@endpush
