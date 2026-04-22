<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRACIÓN: create_users_table
 *
 * Motor: MySQL 8.x / InnoDB
 *
 * Decisiones de diseño:
 *  - UUID como PK (char(36)) → portabilidad y seguridad frente a IDs secuenciales
 *  - badge_number UNIQUE → unicidad garantizada a nivel de base de datos
 *  - email UNIQUE + INDEX → búsquedas frecuentes optimizadas
 *  - is_active TINYINT(1) → estándar MySQL para booleanos
 *  - charset utf8mb4 → soporte completo Unicode (emojis, tildes, etc.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // PRIMARY KEY: UUID (char 36) — no auto-increment
            $table->char('id', 36)->primary();

            // Datos de autenticación
            $table->string('email', 180)->unique();
            $table->string('password');

            // Datos institucionales
            $table->string('badge_number', 20)->unique()->comment('Número de placa ej: POL-00123');
            $table->string('full_name', 200);
            $table->enum('role', ['admin', 'supervisor', 'officer', 'analyst', 'operator'])
                  ->default('officer');

            // Estado
            $table->boolean('is_active')->default(true)->index();

            // Token de "recordarme" (Laravel standard)
            $table->rememberToken();

            // Auditoría — MySQL guarda en UTC
            $table->timestamps();

            // Índice compuesto para búsquedas frecuentes en reportería
            $table->index(['role', 'is_active'], 'idx_role_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
