@extends('layouts.app')

@section('title', 'Detalle del Reporte')
@section('page-title', 'Detalle del Parte')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="table-card">
            <div class="card-header-inst">
                <h6><i class="bi bi-file-earmark-text-fill me-2"></i>{{ $report['title'] }}</h6>
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Volver
                </a>
            </div>

            <div class="p-4">
                {{-- Badges de estado y tipo --}}
                <div class="d-flex gap-2 mb-4 flex-wrap">
                    @php
                        $badgeMap = ['pending'=>'badge-pending','approved'=>'badge-approved','rejected'=>'badge-rejected','closed'=>'badge-closed'];
                        $labelMap = ['pending'=>'Pendiente','approved'=>'Aprobado','rejected'=>'Rechazado','closed'=>'Cerrado'];
                    @endphp
                    <span class="badge {{ $badgeMap[$report['status']] ?? '' }} px-3 py-2" style="font-size:13px;">
                        {{ $labelMap[$report['status']] ?? $report['status'] }}
                    </span>
                    <span class="badge px-3 py-2" style="background:#e8f0fb;color:#003580;font-size:13px;">
                        {{ $report['type_label'] }}
                    </span>
                    <span class="badge px-3 py-2" style="background:#f0f4f9;color:#6b7c99;font-size:13px;">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ \Carbon\Carbon::parse($report['created_at'])->format('d/m/Y H:i') }}
                    </span>
                </div>

                {{-- Descripción --}}
                <div class="mb-4">
                    <label class="form-label" style="color:#003580;">Descripción del Parte</label>
                    <div class="p-3" style="background:#f8fbff;border-radius:8px;border:1px solid #dce8f7;
                                            font-size:14px;line-height:1.7;white-space:pre-line;">
                        {{ $report['description'] }}
                    </div>
                </div>

                {{-- Notas de cierre --}}
                @if($report['closing_notes'])
                    <div class="mb-4">
                        <label class="form-label" style="color:#003580;">Notas de Cierre</label>
                        <div class="p-3" style="background:#f8f9fa;border-radius:8px;border-left:4px solid #003580;
                                                font-size:14px;line-height:1.7;">
                            {{ $report['closing_notes'] }}
                        </div>
                    </div>
                @endif

                {{-- Acciones --}}
                @if(in_array(session('user.role'), ['admin','supervisor']))
                    <hr>
                    <div class="d-flex gap-2 flex-wrap">
                        @if($report['status'] === 'pending')
                            <form action="{{ route('reports.approve', $report['id']) }}" method="POST">
                                @csrf @method('PUT')
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>Aprobar
                                </button>
                            </form>
                            <button class="btn btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#modalRechazar">
                                <i class="bi bi-x-circle-fill me-1"></i>Rechazar
                            </button>
                        @endif

                        @if($report['status'] !== 'closed')
                            <button class="btn btn-secondary"
                                    data-bs-toggle="modal" data-bs-target="#modalCerrar">
                                <i class="bi bi-archive-fill me-1"></i>Cerrar Reporte
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Cerrar --}}
<div class="modal fade" id="modalCerrar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px;border:none;">
            <div class="modal-header" style="background:#003580;color:#fff;border-radius:12px 12px 0 0;">
                <h5 class="modal-title" style="font-family:'Oswald',sans-serif;">
                    <i class="bi bi-archive-fill me-2"></i>Cerrar Reporte
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('reports.close', $report['id']) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <label class="form-label">Notas de Cierre *</label>
                    <textarea name="closing_notes" class="form-control" rows="4"
                              placeholder="Describe la resolución del caso..." required minlength="10"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn-inst btn">Cerrar Reporte</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Rechazar --}}
<div class="modal fade" id="modalRechazar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:12px;border:none;">
            <div class="modal-header" style="background:#842029;color:#fff;border-radius:12px 12px 0 0;">
                <h5 class="modal-title" style="font-family:'Oswald',sans-serif;">
                    <i class="bi bi-x-circle-fill me-2"></i>Rechazar Reporte
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('reports.reject', $report['id']) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <label class="form-label">Motivo del Rechazo *</label>
                    <textarea name="reason" class="form-control" rows="4"
                              placeholder="Explica el motivo del rechazo..." required minlength="10"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle me-1"></i>Rechazar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
