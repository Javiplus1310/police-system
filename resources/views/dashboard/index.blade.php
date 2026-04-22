@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Fila de estadísticas --}}
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#e8f0fb;">
                <i class="bi bi-people-fill" style="color:#003580;"></i>
            </div>
            <div>
                <div class="stat-num">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Usuarios</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1e7dd;">
                <i class="bi bi-shield-fill-check" style="color:#0a5230;"></i>
            </div>
            <div>
                <div class="stat-num">{{ $stats['total_officers'] }}</div>
                <div class="stat-label">Oficiales Activos</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff3cd;">
                <i class="bi bi-file-earmark-text-fill" style="color:#856404;"></i>
            </div>
            <div>
                <div class="stat-num">{{ $stats['total_reports'] }}</div>
                <div class="stat-label">Total Reportes</div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f8d7da;">
                <i class="bi bi-hourglass-split" style="color:#842029;"></i>
            </div>
            <div>
                <div class="stat-num">{{ $stats['reports_by_status']['pending'] ?? 0 }}</div>
                <div class="stat-label">Pendientes</div>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    {{-- Reportes por estado --}}
    <div class="col-lg-6">
        <div class="table-card h-100">
            <div class="card-header-inst">
                <h6><i class="bi bi-bar-chart-fill me-2"></i>Reportes por Estado</h6>
            </div>
            <div class="p-3">
                @php
                    $statusLabels = [
                        'pending'  => ['Pendientes',  'badge-pending',  'bi-hourglass-split'],
                        'approved' => ['Aprobados',   'badge-approved', 'bi-check-circle-fill'],
                        'rejected' => ['Rechazados',  'badge-rejected', 'bi-x-circle-fill'],
                        'closed'   => ['Cerrados',    'badge-closed',   'bi-archive-fill'],
                    ];
                    $totalReports = array_sum($stats['reports_by_status'] ?? [1]);
                @endphp
                @foreach($statusLabels as $key => [$label, $badgeClass, $icon])
                    @php $count = $stats['reports_by_status'][$key] ?? 0; @endphp
                    @php $pct = $totalReports > 0 ? round(($count / $totalReports) * 100) : 0; @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge {{ $badgeClass }} px-2 py-1" style="font-size:12px;">
                                <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                            </span>
                            <span style="font-family:'Oswald',sans-serif; font-size:16px; font-weight:600; color:#003580;">
                                {{ $count }}
                            </span>
                        </div>
                        <div class="progress" style="height:6px; border-radius:4px;">
                            <div class="progress-bar" style="width:{{ $pct }}%; background:#003580; border-radius:4px;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Oficiales por unidad --}}
    <div class="col-lg-6">
        <div class="table-card h-100">
            <div class="card-header-inst">
                <h6><i class="bi bi-building-fill me-2"></i>Oficiales por Unidad</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Unidad</th>
                            <th class="text-center">Efectivos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['officers_by_unit'] ?? [] as $unit => $count)
                            <tr>
                                <td>
                                    <i class="bi bi-geo-alt-fill me-2" style="color:#003580;"></i>
                                    {{ $unit }}
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="background:#e8f0fb; color:#003580; font-size:13px; font-weight:700;">
                                        {{ $count }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">Sin datos</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Reportes por tipo --}}
    <div class="col-12">
        <div class="table-card">
            <div class="card-header-inst">
                <h6><i class="bi bi-pie-chart-fill me-2"></i>Reportes por Tipo</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Tipo de Parte</th>
                            <th class="text-center">Cantidad</th>
                            <th>Distribución</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $typeLabels = [
                                'incidente'   => 'Parte de Incidente',
                                'patrullaje'  => 'Informe de Patrullaje',
                                'detencion'   => 'Parte de Detención',
                                'accidente'   => 'Parte de Accidente',
                                'denuncia'    => 'Recepción de Denuncia',
                                'operativo'   => 'Informe de Operativo',
                                'estadistica' => 'Reporte Estadístico',
                                'interno'     => 'Memorando Interno',
                            ];
                        @endphp
                        @forelse($stats['reports_by_type'] ?? [] as $type => $count)
                            @php $pct = $totalReports > 0 ? round(($count / $totalReports) * 100) : 0; @endphp
                            <tr>
                                <td>{{ $typeLabels[$type] ?? $type }}</td>
                                <td class="text-center fw-bold" style="color:#003580;">{{ $count }}</td>
                                <td style="min-width:140px;">
                                    <div class="progress" style="height:8px; border-radius:4px;">
                                        <div class="progress-bar" style="width:{{ $pct }}%; background:#1a56a0;"></div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Sin reportes</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
