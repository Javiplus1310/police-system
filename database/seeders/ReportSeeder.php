<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Infrastructure\Persistence\Eloquent\Models\ReportModel;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $officerCentral  = 'b1c2d3e4-0003-4000-8000-000000000003';
        $officerTransito = 'b1c2d3e4-0004-4000-8000-000000000004';

        $reports = [
            [
                'id'          => 'c1d2e3f4-0001-4000-8000-000000000001',
                'officer_id'  => $officerCentral,
                'title'       => 'Parte por riña en vía pública',
                'description' => 'Se registra riña entre dos personas en calle Libertad con Avenida Central. Intervinieron 2 oficiales.',
                'type'        => 'incidente',
                'status'      => 'approved',
                'created_at'  => now()->subDays(5),
            ],
            [
                'id'          => 'c1d2e3f4-0002-4000-8000-000000000002',
                'officer_id'  => $officerCentral,
                'title'       => 'Patrullaje nocturno sector A',
                'description' => 'Patrullaje de rutina en el sector norte de la ciudad. Sin novedades relevantes.',
                'type'        => 'patrullaje',
                'status'      => 'pending',
                'created_at'  => now()->subDays(1),
            ],
            [
                'id'          => 'c1d2e3f4-0003-4000-8000-000000000003',
                'officer_id'  => $officerTransito,
                'title'       => 'Accidente de tránsito Av. Principal',
                'description' => 'Colisión entre dos vehículos particulares. Sin heridos graves. Se realizaron peritajes correspondientes.',
                'type'        => 'accidente',
                'status'      => 'closed',
                'closing_notes' => 'Caso cerrado. Peritaje enviado al tribunal.',
                'closed_at'   => now()->subDays(2),
                'created_at'  => now()->subDays(4),
            ],
            [
                'id'          => 'c1d2e3f4-0004-4000-8000-000000000004',
                'officer_id'  => $officerCentral,
                'title'       => 'Detención por orden judicial vigente',
                'description' => 'Se procede a la detención del individuo conforme a la orden judicial N° 2024-1234.',
                'type'        => 'detencion',
                'status'      => 'approved',
                'created_at'  => now()->subDays(3),
            ],
            [
                'id'          => 'c1d2e3f4-0005-4000-8000-000000000005',
                'officer_id'  => $officerTransito,
                'title'       => 'Recepción de denuncia por hurto',
                'description' => 'Ciudadana denuncia hurto de cartera en el supermercado de la zona oriente.',
                'type'        => 'denuncia',
                'status'      => 'pending',
                'created_at'  => now()->subHours(3),
            ],
            [
                'id'          => 'c1d2e3f4-0006-4000-8000-000000000006',
                'officer_id'  => $officerCentral,
                'title'       => 'Informe estadístico mensual - Abril',
                'description' => 'Resumen estadístico de incidentes, detenciones y operativos del mes de abril.',
                'type'        => 'estadistica',
                'status'      => 'rejected',
                'closing_notes' => 'Faltan datos de la unidad sur. Reenviar completo.',
                'created_at'  => now()->subDays(7),
            ],
        ];

        foreach ($reports as $report) {
            ReportModel::updateOrCreate(['id' => $report['id']], $report);
        }

        $this->command->info('✅ Reportes sembrados: ' . count($reports));
    }
}
