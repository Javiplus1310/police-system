<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: create_reports_table
 *
 * Motor: MySQL 8.x / InnoDB
 *
 * Decisiones de diseño:
 *  - description: TEXT (hasta 65,535 chars) — suficiente para partes detallados
 *  - status ENUM con índice para filtrado rápido en dashboard
 *  - closed_at NULLABLE — solo se completa cuando el reporte se cierra
 *  - Índice compuesto (officer_id, created_at) para listar partes por oficial
 *  - Índice compuesto (status, created_at) para reportería cronológica
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            // FK al oficial que emite el parte
            $table->char('officer_id', 36);
            $table->foreign('officer_id')
                  ->references('id')
                  ->on('officers')
                  ->onDelete('restrict'); // No eliminar oficial si tiene partes

            $table->string('title', 300);
            $table->text('description');

            // Tipo de parte policial
            $table->enum('type', [
                'incidente', 'patrullaje', 'detencion',
                'accidente', 'denuncia', 'operativo',
                'estadistica', 'interno',
            ]);

            // Estado del flujo de aprobación
            $table->enum('status', ['pending', 'approved', 'rejected', 'closed'])
                  ->default('pending');

            // Datos de cierre (nullable hasta que se cierre)
            $table->text('closing_notes')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();

            // Índices para performance en MySQL
            $table->index(['officer_id', 'created_at'], 'idx_reports_officer_date');
            $table->index(['status', 'created_at'],     'idx_reports_status_date');
            $table->index(['type', 'created_at'],       'idx_reports_type_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
