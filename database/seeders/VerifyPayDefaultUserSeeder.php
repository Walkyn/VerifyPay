<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\GoogleAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class VerifyPayDefaultUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener el rol de super-usuario
        $superUsuarioRole = Role::where('nombre', 'super-usuario')->first();
        
        if (!$superUsuarioRole) {
            $this->command->error('No se encontró el rol "super-usuario". Asegúrate de ejecutar el RoleSeeder primero.');
            return;
        }

        // Crear la cuenta de Google de VerifyPay con licencia por defecto
        $fechaInicio = now();
        $fechaFin = now()->addYear(); // Licencia por 1 año
        
        $googleAccount = GoogleAccount::updateOrCreate(
            ['google_id' => '111239150281069668194'],
            [
                'email' => 'verifypay.pe@gmail.com',
                'nombre' => 'VerifyPay',
                'apellido' => '',
                'avatar_url' => 'https://lh3.googleusercontent.com/a/ACg8ocIrAXd2ficYgPKuOIJY_5XX1GHOZHObaytras_mjuqSIJz1QnY',
                'estado' => 'activo',
                'dias_licencia' => 365, // 1 año de licencia
                'fecha_inicio_licencia' => $fechaInicio,
                'fecha_fin_licencia' => $fechaFin,
            ]
        );

        // Crear el usuario por defecto de VerifyPay
        $user = User::updateOrCreate(
            ['email' => 'verifypay.pe@gmail.com'],
            [
                'google_id' => '111239150281069668194',
                'nombre' => 'VerifyPay',
                'apellido' => 'Sistema',
                'email' => 'verifypay.pe@gmail.com',
                'password' => Hash::make('C18042000b*'),
                'role_id' => $superUsuarioRole->id,
                'activo' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Usuario por defecto de VerifyPay creado exitosamente:');
        $this->command->info('   📧 Email: verifypay.pe@gmail.com');
        $this->command->info('   🔑 Contraseña: C18042000b*');
        $this->command->info('   👤 Rol: Super Usuario');
        $this->command->info('   🔗 Google ID: 111239150281069668194');
        $this->command->info('   📅 Licencia: 365 días (1 año)');
        $this->command->info('   🗓️  Inicio: ' . $fechaInicio->format('d/m/Y'));
        $this->command->info('   🗓️  Fin: ' . $fechaFin->format('d/m/Y'));
    }
}
