<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\GoogleAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener los roles existentes
        $superUsuarioRole = Role::where('nombre', 'super-usuario')->first();
        $adminRole = Role::where('nombre', 'administrador')->first();
        $empleadoRole = Role::where('nombre', 'empleado')->first();

        // Obtener algunas cuentas de Google existentes para relacionarlas
        $googleAccounts = GoogleAccount::take(5)->get();

        // Crear 10 usuarios del sistema (algunos relacionados con Google)
        $users = [
            [
                'google_id' => $googleAccounts->count() > 0 ? $googleAccounts[0]->google_id : null,
                'nombre' => 'Carlos',
                'apellido' => 'Mendoza',
                'email' => 'carlos.mendoza@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $superUsuarioRole->id,
                'activo' => true,
            ],
            [
                'google_id' => $googleAccounts->count() > 1 ? $googleAccounts[1]->google_id : null,
                'nombre' => 'Ana',
                'apellido' => 'García',
                'email' => 'ana.garcia@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'activo' => true,
            ],
            [
                'google_id' => $googleAccounts->count() > 2 ? $googleAccounts[2]->google_id : null,
                'nombre' => 'Luis',
                'apellido' => 'Rodríguez',
                'email' => 'luis.rodriguez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'activo' => true,
            ],
            [
                'google_id' => $googleAccounts->count() > 3 ? $googleAccounts[3]->google_id : null,
                'nombre' => 'María',
                'apellido' => 'López',
                'email' => 'maria.lopez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $empleadoRole->id,
                'activo' => true,
            ],
            [
                'google_id' => $googleAccounts->count() > 4 ? $googleAccounts[4]->google_id : null,
                'nombre' => 'José',
                'apellido' => 'Martínez',
                'email' => 'jose.martinez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $empleadoRole->id,
                'activo' => true,
            ],
            [
                'google_id' => null, // Usuario sin cuenta Google
                'nombre' => 'Carmen',
                'apellido' => 'Hernández',
                'email' => 'carmen.hernandez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $empleadoRole->id,
                'activo' => true,
            ],
            [
                'google_id' => null, // Usuario sin cuenta Google
                'nombre' => 'Roberto',
                'apellido' => 'González',
                'email' => 'roberto.gonzalez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $empleadoRole->id,
                'activo' => true,
            ],
            [
                'google_id' => null, // Usuario sin cuenta Google
                'nombre' => 'Isabel',
                'apellido' => 'Pérez',
                'email' => 'isabel.perez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $empleadoRole->id,
                'activo' => true,
            ],
            [
                'google_id' => null, // Usuario sin cuenta Google
                'nombre' => 'Fernando',
                'apellido' => 'Sánchez',
                'email' => 'fernando.sanchez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $empleadoRole->id,
                'activo' => true,
            ],
            [
                'google_id' => null, // Usuario sin cuenta Google
                'nombre' => 'Patricia',
                'apellido' => 'Ramírez',
                'email' => 'patricia.ramirez@verifypay.com',
                'password' => Hash::make('password123'),
                'role_id' => $empleadoRole->id,
                'activo' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}
