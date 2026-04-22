<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Infrastructure\Persistence\Eloquent\Models\OfficerModel;

class OfficerSeeder extends Seeder
{
    public function run(): void
    {
        $officers = [
            [
                'id'        => 'b1c2d3e4-0001-4000-8000-000000000001',
                'user_id'   => 'a1b2c3d4-0002-4000-8000-000000000002', // supervisor norte
                'full_name' => 'María Torres Contreras',
                'rank'      => 'teniente_coronel',
                'unit'      => 'NORTE',
                'is_active' => true,
                'joined_at' => '2010-03-15 08:00:00',
            ],
            [
                'id'        => 'b1c2d3e4-0002-4000-8000-000000000002',
                'user_id'   => 'a1b2c3d4-0003-4000-8000-000000000003', // supervisor sur
                'full_name' => 'Roberto Fuentes Mora',
                'rank'      => 'mayor',
                'unit'      => 'SUR',
                'is_active' => true,
                'joined_at' => '2012-07-20 08:00:00',
            ],
            [
                'id'        => 'b1c2d3e4-0003-4000-8000-000000000003',
                'user_id'   => 'a1b2c3d4-0004-4000-8000-000000000004', // oficial gonzález
                'full_name' => 'Pedro González Rojas',
                'rank'      => 'sargento_primero',
                'unit'      => 'CENTRAL',
                'is_active' => true,
                'joined_at' => '2018-01-10 08:00:00',
            ],
            [
                'id'        => 'b1c2d3e4-0004-4000-8000-000000000004',
                'user_id'   => 'a1b2c3d4-0005-4000-8000-000000000005', // oficial pérez
                'full_name' => 'Ana Pérez Silva',
                'rank'      => 'cabo_primero',
                'unit'      => 'TRANSITO',
                'is_active' => true,
                'joined_at' => '2020-05-22 08:00:00',
            ],
        ];

        foreach ($officers as $officer) {
            OfficerModel::updateOrCreate(['id' => $officer['id']], $officer);
        }

        $this->command->info('✅ Oficiales sembrados: ' . count($officers));
    }
}
