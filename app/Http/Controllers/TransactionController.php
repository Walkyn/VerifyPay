<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class TransactionController extends Controller
{
    public function index()
    {
        // Obtener el usuario autenticado
        $user = Auth::user();
        
        if (!$user || !isset($user->google_id) || !$user->google_id) {
            // Si no hay usuario autenticado o no tiene google_id, devolver vista vacía
            $transacciones = collect();
            $usuarios = collect();
            return view('transactions.index', compact('transacciones', 'usuarios'));
        }

        // Buscar el google_account_id del usuario autenticado
        $googleAccount = DB::table('google_accounts')
            ->where('google_id', $user->google_id)
            ->first();

        if (!$googleAccount) {
            // Si no se encuentra la cuenta de Google, devolver vista vacía
            $transacciones = collect();
            $usuarios = collect();
            return view('transactions.index', compact('transacciones', 'usuarios'));
        }

        // Construir la consulta base
        $query = DB::table('transacciones')
            ->join('google_accounts', 'transacciones.google_account_id', '=', 'google_accounts.id')
            ->select(
                'transacciones.id',
                'transacciones.nombre_transferidor',
                'transacciones.descripcion',
                'transacciones.monto',
                'transacciones.codigo_seguridad',
                'transacciones.fecha_transaccion',
                'transacciones.hora_transaccion',
                'transacciones.created_at',
                'transacciones.google_account_id',
                'google_accounts.nombre as emisor_nombre',
                'google_accounts.apellido as emisor_apellido',
                'google_accounts.email as emisor_email',
                'google_accounts.avatar_url as emisor_avatar'
            )
            ->where('transacciones.google_account_id', $googleAccount->id); // Filtrar por el usuario autenticado

        // Aplicar filtro de fecha solo para empleados (role_id = 3)
        if ($user->role_id == 3) {
            $query->whereDate('transacciones.fecha_transaccion', now()->toDateString()); // Solo día actual para empleados
        }
        // Administradores y Super-usuarios ven todas las transacciones del usuario (sin filtro de fecha)

        $transacciones = $query->orderBy('transacciones.created_at', 'desc')
            ->limit(50)
            ->get();

        // Obtener solo el usuario actual para filtros (ya no necesitamos todos los usuarios)
        $usuarios = collect([$googleAccount]);

        return view('transactions.index', compact('transacciones', 'usuarios'));
    }
}
