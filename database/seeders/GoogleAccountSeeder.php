<?php

namespace Database\Seeders;

use App\Models\GoogleAccount;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class GoogleAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $googleAccounts = [
            [
                'google_id' => '100000000000000000001',
                'email' => 'usuario1@gmail.com',
                'nombre' => 'Juan',
                'apellido' => 'Pérez',
                'avatar_url' => null,
                'estado' => 'activo',
                'dias_licencia' => 30,
                'fecha_inicio_licencia' => Carbon::now()->subDays(5),
                'fecha_fin_licencia' => Carbon::now()->addDays(25),
            ],
            [
                'google_id' => '100000000000000000002',
                'email' => 'maria.silva@gmail.com',
                'nombre' => 'María',
                'apellido' => 'Silva',
                'avatar_url' => null,
                'estado' => 'activo',
                'dias_licencia' => 15,
                'fecha_inicio_licencia' => Carbon::now()->subDays(2),
                'fecha_fin_licencia' => Carbon::now()->addDays(13),
            ],
            [
                'google_id' => '100000000000000000003',
                'email' => 'carlos.rodriguez@gmail.com',
                'nombre' => 'Carlos',
                'apellido' => 'Rodríguez',
                'avatar_url' => null,
                'estado' => 'inactivo',
                'dias_licencia' => 0,
                'fecha_inicio_licencia' => null,
                'fecha_fin_licencia' => null,
            ],
            [
                'google_id' => '100000000000000000004',
                'email' => 'ana.martinez@gmail.com',
                'nombre' => 'Ana',
                'apellido' => 'Martínez',
                'avatar_url' => null,
                'estado' => 'activo',
                'dias_licencia' => 60,
                'fecha_inicio_licencia' => Carbon::now()->subDays(10),
                'fecha_fin_licencia' => Carbon::now()->addDays(50),
            ],
            [
                'google_id' => '100000000000000000005',
                'email' => 'luis.garcia@gmail.com',
                'nombre' => 'Luis',
                'apellido' => 'García',
                'avatar_url' => null,
                'estado' => 'activo',
                'dias_licencia' => 7,
                'fecha_inicio_licencia' => Carbon::now()->subDays(1),
                'fecha_fin_licencia' => Carbon::now()->addDays(6),
            ],
            [
                'google_id' => '100000000000000000006',
                'email' => 'carmen.lopez@gmail.com',
                'nombre' => 'Carmen',
                'apellido' => 'López',
                'avatar_url' => null,
                'estado' => 'inactivo',
                'dias_licencia' => 0,
                'fecha_inicio_licencia' => null,
                'fecha_fin_licencia' => null,
            ],
            [
                'google_id' => '100000000000000000007',
                'email' => 'roberto.hernandez@gmail.com',
                'nombre' => 'Roberto',
                'apellido' => 'Hernández',
                'avatar_url' => null,
                'estado' => 'activo',
                'dias_licencia' => 90,
                'fecha_inicio_licencia' => Carbon::now()->subDays(20),
                'fecha_fin_licencia' => Carbon::now()->addDays(70),
            ],
            [
                'google_id' => '100000000000000000008',
                'email' => 'isabel.gonzalez@gmail.com',
                'nombre' => 'Isabel',
                'apellido' => 'González',
                'avatar_url' => null,
                'estado' => 'activo',
                'dias_licencia' => 14,
                'fecha_inicio_licencia' => Carbon::now()->subDays(3),
                'fecha_fin_licencia' => Carbon::now()->addDays(11),
            ],
            [
                'google_id' => '100000000000000000009',
                'email' => 'fernando.sanchez@gmail.com',
                'nombre' => 'Fernando',
                'apellido' => 'Sánchez',
                'avatar_url' => null,
                'estado' => 'inactivo',
                'dias_licencia' => 0,
                'fecha_inicio_licencia' => null,
                'fecha_fin_licencia' => null,
            ],
            [
                'google_id' => '100000000000000000010',
                'email' => 'patricia.ramirez@gmail.com',
                'nombre' => 'Patricia',
                'apellido' => 'Ramírez',
                'avatar_url' => null,
                'estado' => 'activo',
                'dias_licencia' => 45,
                'fecha_inicio_licencia' => Carbon::now()->subDays(8),
                'fecha_fin_licencia' => Carbon::now()->addDays(37),
            ],
        ];

        foreach ($googleAccounts as $accountData) {
            GoogleAccount::create($accountData);
        }
    }
}
