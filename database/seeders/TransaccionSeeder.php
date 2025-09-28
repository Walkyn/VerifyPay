<?php

namespace Database\Seeders;

use App\Models\Transaccion;
use App\Models\GoogleAccount;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TransaccionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener las cuentas de Google activas
        $googleAccounts = GoogleAccount::where('estado', 'activo')->get();

        if ($googleAccounts->isEmpty()) {
            $this->command->warn('No hay cuentas de Google activas. Ejecuta primero GoogleAccountSeeder.');
            return;
        }

        $transacciones = [
            [
                'nombre_transferidor' => 'Juan Carlos Pérez',
                'descripcion' => 'Pago de servicios de consultoría',
                'monto' => 1500.00,
                'codigo_seguridad' => 'ABC123456',
                'fecha_transaccion' => Carbon::now()->subDays(2),
                'hora_transaccion' => Carbon::now()->subDays(2)->setTime(14, 30),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'María Elena Silva',
                'descripcion' => 'Transferencia por productos digitales',
                'monto' => 750.50,
                'codigo_seguridad' => 'DEF789012',
                'fecha_transaccion' => Carbon::now()->subDays(1),
                'hora_transaccion' => Carbon::now()->subDays(1)->setTime(9, 15),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Carlos Alberto Rodríguez',
                'descripcion' => 'Pago de suscripción mensual',
                'monto' => 299.99,
                'codigo_seguridad' => 'GHI345678',
                'fecha_transaccion' => Carbon::now()->subHours(12),
                'hora_transaccion' => Carbon::now()->subHours(12)->setTime(16, 45),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Ana Patricia Martínez',
                'descripcion' => 'Compra de software empresarial',
                'monto' => 2500.00,
                'codigo_seguridad' => 'JKL901234',
                'fecha_transaccion' => Carbon::now()->subDays(3),
                'hora_transaccion' => Carbon::now()->subDays(3)->setTime(11, 20),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Luis Miguel García',
                'descripcion' => 'Pago de capacitación online',
                'monto' => 450.75,
                'codigo_seguridad' => 'MNO567890',
                'fecha_transaccion' => Carbon::now()->subDays(5),
                'hora_transaccion' => Carbon::now()->subDays(5)->setTime(13, 10),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Carmen Beatriz López',
                'descripcion' => 'Servicios de marketing digital',
                'monto' => 1200.00,
                'codigo_seguridad' => 'PQR123456',
                'fecha_transaccion' => Carbon::now()->subDays(4),
                'hora_transaccion' => Carbon::now()->subDays(4)->setTime(15, 30),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Roberto Carlos Hernández',
                'descripcion' => 'Pago de hosting y dominio',
                'monto' => 180.00,
                'codigo_seguridad' => 'STU789012',
                'fecha_transaccion' => Carbon::now()->subDays(6),
                'hora_transaccion' => Carbon::now()->subDays(6)->setTime(10, 00),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Isabel Cristina González',
                'descripcion' => 'Compra de licencias de software',
                'monto' => 3200.50,
                'codigo_seguridad' => 'VWX345678',
                'fecha_transaccion' => Carbon::now()->subDays(7),
                'hora_transaccion' => Carbon::now()->subDays(7)->setTime(17, 25),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Fernando José Sánchez',
                'descripcion' => 'Pago de servicios de desarrollo',
                'monto' => 5000.00,
                'codigo_seguridad' => 'YZA901234',
                'fecha_transaccion' => Carbon::now()->subDays(8),
                'hora_transaccion' => Carbon::now()->subDays(8)->setTime(14, 50),
                'google_account_id' => $googleAccounts->random()->id,
            ],
            [
                'nombre_transferidor' => 'Patricia Alejandra Ramírez',
                'descripcion' => 'Transferencia por servicios de diseño',
                'monto' => 850.25,
                'codigo_seguridad' => 'BCD567890',
                'fecha_transaccion' => Carbon::now()->subDays(9),
                'hora_transaccion' => Carbon::now()->subDays(9)->setTime(12, 15),
                'google_account_id' => $googleAccounts->random()->id,
            ],
        ];

        foreach ($transacciones as $transaccionData) {
            Transaccion::create($transaccionData);
        }
    }
}
