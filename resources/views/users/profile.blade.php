@extends('layouts.app')

@section('title', 'Mi Perfil')
@section('page-title', 'Mi Perfil')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header-inst">
                <h6><i class="bi bi-person-circle me-2"></i>Información de mi cuenta</h6>
            </div>

            <div class="p-4">

                {{-- Avatar --}}
                <div class="text-center mb-4">
                    <div style="width:80px;height:80px;border-radius:50%;
                                background:linear-gradient(135deg,#003580,#1a56a0);
                                display:flex;align-items:center;justify-content:center;
                                font-size:32px;font-weight:700;color:#fff;
                                margin:0 auto 12px;">
                        {{ strtoupper(substr($user['full_name'], 0, 1)) }}
                    </div>
                    <h5 style="font-family:'Oswald',sans-serif;color:#003580;margin:0;">
                        {{ $user['full_name'] }}
                    </h5>
                    <span class="badge mt-1" style="background:#e8f0fb;color:#003580;font-size:13px;">
                        {{ $user['role_label'] }}
                    </span>
                </div>

                <hr>

                {{-- Datos --}}
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3" style="background:#f8fbff;border-radius:8px;border:1px solid #dce8f7;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;
                                        color:#6b7c99;font-weight:700;margin-bottom:4px;">
                                Número de Placa
                            </div>
                            <div style="font-family:'Oswald',sans-serif;font-size:20px;
                                        font-weight:700;color:#003580;">
                                {{ $user['badge_number'] }}
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3" style="background:#f8fbff;border-radius:8px;border:1px solid #dce8f7;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;
                                        color:#6b7c99;font-weight:700;margin-bottom:4px;">
                                Estado
                            </div>
                            <span class="badge {{ $user['is_active'] ? 'badge-approved' : 'badge-rejected' }} px-2 py-1"
                                  style="font-size:13px;">
                                {{ $user['is_active'] ? '✔ Activo' : '✘ Inactivo' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3" style="background:#f8fbff;border-radius:8px;border:1px solid #dce8f7;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;
                                        color:#6b7c99;font-weight:700;margin-bottom:4px;">
                                Correo Institucional
                            </div>
                            <div style="font-size:15px;color:#1a2535;">
                                <i class="bi bi-envelope-fill me-2" style="color:#003580;"></i>
                                {{ $user['email'] }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3" style="background:#f8fbff;border-radius:8px;border:1px solid #dce8f7;">
                            <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;
                                        color:#6b7c99;font-weight:700;margin-bottom:4px;">
                                Miembro desde
                            </div>
                            <div style="font-size:15px;color:#1a2535;">
                                <i class="bi bi-calendar3 me-2" style="color:#003580;"></i>
                                {{ \Carbon\Carbon::parse($user['created_at'])->format('d \d\e F \d\e Y') }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection