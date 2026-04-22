<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * SEEDER: DatabaseSeeder
 *
 * Crea datos de prueba en MySQL para desarrollo.
 * Ejecutar con: php artisan db:seed
 *
 * Incluye:
 *  - 1 administrador del sistema
 *  - 2 supervisores
 *  - 5 oficiales de distintas unidades
 *  - Oficiales asociados a cada usuario
 *  - Reportes de ejemplo en distintos estados
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            OfficerSeeder::class,
            ReportSeeder::class,
        ]);
    }
}
