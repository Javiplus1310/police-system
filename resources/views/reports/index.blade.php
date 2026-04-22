@extends('layouts.app')

@section('title', 'Reportes')
@section('page-title', 'Gestión de Reportes')

@section('content')

<div class="table-card">
    <div class="card-header-inst">
        <h6><i class="bi bi-file-earmark-text-fill me-2"></i>Listado de Partes e Informes</h6>
        <a href="{{ route('reports.create') }}" class="btn-inst btn">
            <i class="bi bi-plus-lg me-1"></i> Nuevo Parte
        </a>
    </div>

    {{-- Filtros --}}
    <div class="p-3 border-bottom" style="background:#f8fbff;">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-sm-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos los estados</option>
                    <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Pendientes</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Aprobados</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rechazados</option>
                    <option value="closed"   {{ request('status') === 'closed'   ? 'selected' : '' }}>Cerrados</option>
                </select>
            </div>
            <div class="col-sm-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="">Todos los tipos</option>
                    @foreach($types as $type)
                        <option value="{{ $type['value'] }}"
                            {{ request('type') === $type['value'] ? 'selected' : '' }}>
                            {{ $type['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-inst">
                    <i class="bi bi-funnel-fill me-1"></i>Filtrar
                </button>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary ms-1">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th class="text-center">Estado</th>
                    <th>Fecha</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:14px;max-width:280px;
                                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $report['title'] }}
                            </div>
                            <div class="text-muted" style="font-size:12px;">
                                {{ Str::limit($report['description'], 60) }}
                            </div>
                        </td>
                        <td>
                            <span class="badge" style="background:#e8f0fb;color:#003580;font-size:12px;">
                                {{ $report['type_label'] }}
                            </span>
                        </td>
                        <td class="text-center">
                            @php
                                $badgeMap = [
                                    'pending'  => 'badge-pending',
                                    'approved' => 'badge-approved',
                                    'rejected' => 'badge-rejected',
                                    'closed'   => 'badge-closed',
                                ];
                                $labelMap = [
                                    'pending'  => 'Pendiente',
                                    'approved' => 'Aprobado',
                                    'rejected' => 'Rechazado',
                                    'closed'   => 'Cerrado',
                                ];
                            @endphp
                            <span class="badge {{ $badgeMap[$report['status']] ?? '' }} px-2">
                                {{ $labelMap[$report['status']] ?? $report['status'] }}
                            </span>
                        </td>
                        <td class="text-muted" style="font-size:13px;">
                            {{ \Carbon\Carbon::parse($report['created_at'])->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('reports.show', $report['id']) }}"
                               class="btn btn-sm btn-outline-secondary me-1" title="Ver detalle">
                                <i class="bi bi-eye-fill"></i>
                            </a>

                            @if($report['status'] === 'pending' && in_array(session('user.role'), ['admin','supervisor']))
                                <form action="{{ route('reports.approve', $report['id']) }}"
                                      method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-outline-success me-1" title="Aprobar">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                            @endif

                            @if(!in_array($report['status'], ['closed']) && in_array(session('user.role'), ['admin','supervisor']))
                                <button type="button" class="btn btn-sm btn-outline-dark"
                                        data-bs-toggle="modal" data-bs-target="#modalCerrar"
                                        data-id="{{ $report['id'] }}"
                                        data-titulo="{{ $report['title'] }}"
                                        title="Cerrar reporte">
                                    <i class="bi bi-archive-fill"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No se encontraron reportes
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Cerrar Reporte --}}
<div class="modal fade" id="modalCerrar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px;border:none;">
            <div class="modal-header" style="background:#003580;color:#fff;border-radius:12px 12px 0 0;">
                <h5 class="modal-title" style="font-family:'Oswald',sans-serif;">
                    <i class="bi bi-archive-fill me-2"></i>Cerrar Reporte
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formCerrar" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <p class="text-muted mb-3" id="textoCerrar"></p>
                    <label class="form-label">Notas de Cierre *</label>
                    <textarea name="closing_notes" class="form-control" rows="4"
                              placeholder="Describe el resultado o resolución del caso..." required
                              minlength="10"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-inst btn">
                        <i class="bi bi-archive me-1"></i>Cerrar Reporte
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('modalCerrar').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('textoCerrar').textContent = 'Cerrar: ' + btn.dataset.titulo;
        document.getElementById('formCerrar').action = '/web/reports/' + btn.dataset.id + '/close';
    });
</script>
@endpush
