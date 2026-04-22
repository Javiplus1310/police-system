<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Infrastructure\Persistence\Eloquent\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'id'           => 'a1b2c3d4-0001-4000-8000-000000000001',
                'email'        => 'admin@policia.cl',
                'badge_number' => 'POL-00001',
                'full_name'    => 'Carlos Ramírez Vega',
                'role'         => 'admin',
                'password'     => Hash::make('Admin@12345'),
                'is_active'    => true,
            ],
            [
                'id'           => 'a1b2c3d4-0002-4000-8000-000000000002',
                'email'        => 'supervisor.norte@policia.cl',
                'badge_number' => 'POL-00050',
                'full_name'    => 'María Torres Contreras',
                'role'         => 'supervisor',
                'password'     => Hash::make('Super@12345'),
                'is_active'    => true,
            ],
            [
                'id'           => 'a1b2c3d4-0003-4000-8000-000000000003',
                'email'        => 'supervisor.sur@policia.cl',
                'badge_number' => 'POL-00051',
                'full_name'    => 'Roberto Fuentes Mora',
                'role'         => 'supervisor',
                'password'     => Hash::make('Super@12345'),
                'is_active'    => true,
            ],
            [
                'id'           => 'a1b2c3d4-0004-4000-8000-000000000004',
                'email'        => 'oficial.gonzalez@policia.cl',
                'badge_number' => 'POL-00100',
                'full_name'    => 'Pedro González Rojas',
                'role'         => 'officer',
                'password'     => Hash::make('Oficial@12345'),
                'is_active'    => true,
            ],
            [
                'id'           => 'a1b2c3d4-0005-4000-8000-000000000005',
                'email'        => 'oficial.perez@policia.cl',
                'badge_number' => 'POL-00101',
                'full_name'    => 'Ana Pérez Silva',
                'role'         => 'officer',
                'password'     => Hash::make('Oficial@12345'),
                'is_active'    => true,
            ],
            [
                'id'           => 'a1b2c3d4-0006-4000-8000-000000000006',
                'email'        => 'analista@policia.cl',
                'badge_number' => 'POL-00200',
                'full_name'    => 'Luis Herrera Campos',
                'role'         => 'analyst',
                'password'     => Hash::make('Analista@12345'),
                'is_active'    => true,
            ],
        ];

        foreach ($users as $user) {
            UserModel::updateOrCreate(['id' => $user['id']], $user);
        }

        $this->command->info('✅ Usuarios sembrados: ' . count($users));
    }
}
