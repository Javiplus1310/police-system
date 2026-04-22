<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: create_officers_table
 *
 * Motor: MySQL 8.x / InnoDB
 *
 * Decisiones de diseño:
 *  - FK officers.user_id → users.id con CASCADE DELETE
 *    (si se elimina el usuario del sistema, se elimina su perfil de oficial)
 *  - rank ENUM con jerarquía policial chilena
 *  - unit ENUM con unidades de la institución
 *  - joined_at DATE para reportería de antigüedad
 *  - Índices en unit y rank para consultas del dashboard
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officers', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            // Referencia al usuario del sistema
            $table->char('user_id', 36);
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->string('full_name', 200);

            // Rango policial
            $table->enum('rank', [
                'carabinero', 'cabo_segundo', 'cabo_primero',
                'sargento_segundo', 'sargento_primero',
                'suboficial', 'suboficial_mayor',
                'subteniente', 'teniente', 'capitan',
                'mayor', 'teniente_coronel', 'coronel',
                'general_brigada', 'general_division', 'general_director',
            ])->default('carabinero');

            // Unidad asignada
            $table->enum('unit', [
                'CENTRAL', 'NORTE', 'SUR', 'ORIENTE', 'PONIENTE',
                'TRANSITO', 'INVESTIGAC', 'ESPECIAL', 'K9', 'CIBER',
            ])->default('CENTRAL');

            $table->boolean('is_active')->default(true);
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();

            // Índices para queries frecuentes del dashboard
            $table->index('unit',      'idx_officers_unit');
            $table->index('rank',      'idx_officers_rank');
            $table->index('is_active', 'idx_officers_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};
