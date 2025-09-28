<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GoogleAccount;
use Illuminate\Support\Facades\Validator;

class GoogleAccountController extends Controller
{
    public function indexGoogle()
    {
        $googleAccounts = GoogleAccount::orderBy('created_at', 'desc')->get();
        return view('usersGoogle.index', compact('googleAccounts'));
    }

    /**
     * Asignar licencia a un usuario de Google
     */
    public function asignarLicencia(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:google_accounts,id',
                'dias_licencia' => 'required|integer|min:1|max:365'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            // Buscar el usuario
            $usuario = GoogleAccount::findOrFail($request->user_id);

            // Asignar la licencia usando el método del modelo
            $usuario->asignarLicencia($request->dias_licencia);

            return response()->json([
                'success' => true,
                'message' => 'Licencia asignada correctamente',
                'data' => [
                    'usuario' => $usuario->nombre . ' ' . $usuario->apellido,
                    'dias_licencia' => $usuario->dias_licencia,
                    'fecha_inicio' => $usuario->fecha_inicio_licencia->format('Y-m-d H:i:s'),
                    'fecha_fin' => $usuario->fecha_fin_licencia->format('Y-m-d H:i:s'),
                    'dias_restantes' => $usuario->diasRestantesLicencia(),
                    'tiempo_restante' => $usuario->tiempoRestanteLicencia()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar licencia: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar licencia existente de un usuario de Google
     */
    public function actualizarLicencia(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:google_accounts,id',
                'dias_licencia' => 'required|integer|min:1|max:365'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            // Buscar el usuario
            $usuario = GoogleAccount::findOrFail($request->user_id);

            // Actualizar la licencia existente
            $usuario->dias_licencia = $request->dias_licencia;
            $usuario->fecha_inicio_licencia = now();
            $usuario->fecha_fin_licencia = now()->addDays($request->dias_licencia);
            $usuario->save();

            return response()->json([
                'success' => true,
                'message' => 'Licencia actualizada correctamente',
                'data' => [
                    'usuario' => $usuario->nombre . ' ' . $usuario->apellido,
                    'dias_licencia' => $usuario->dias_licencia,
                    'fecha_inicio' => $usuario->fecha_inicio_licencia->format('Y-m-d H:i:s'),
                    'fecha_fin' => $usuario->fecha_fin_licencia->format('Y-m-d H:i:s'),
                    'dias_restantes' => $usuario->diasRestantesLicencia(),
                    'tiempo_restante' => $usuario->tiempoRestanteLicencia()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar licencia: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar estado de usuario de Google
     */
    public function updateStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:google_accounts,id',
                'estado' => 'required|in:activo,inactivo'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            $usuario = GoogleAccount::findOrFail($request->user_id);
            $usuario->estado = $request->estado;
            $usuario->save();

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente',
                'data' => [
                    'usuario' => $usuario->nombre . ' ' . $usuario->apellido,
                    'estado' => $usuario->estado
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar estado: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener datos actualizados de licencias
     */
    public function getLicenciasData()
    {
        try {
            $usuarios = GoogleAccount::select([
                'id',
                'nombre',
                'apellido',
                'estado',
                'dias_licencia',
                'fecha_inicio_licencia',
                'fecha_fin_licencia',
                'created_at'
            ])->get();

            // Actualizar estado de cada usuario basado en su licencia
            $usuarios->each(function ($usuario) {
                // Actualizar estado basado en la licencia
                $usuario->actualizarEstadoPorLicencia();
                
                // Agregar tiempo restante
                $usuario->tiempo_restante = $usuario->tiempoRestanteLicencia();
            });

            return response()->json([
                'success' => true,
                'data' => $usuarios
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un usuario de Google
     */
    public function deleteGoogleUser(Request $request)
    {
        try {
            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:google_accounts,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos de entrada inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            $userId = $request->input('user_id');

            // Buscar el usuario de Google
            $googleUser = GoogleAccount::find($userId);

            if (!$googleUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario de Google no encontrado'
                ], 404);
            }

            // Eliminar el usuario
            $googleUser->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuario de Google eliminado correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar usuario: ' . $e->getMessage()
            ], 500);
        }
    }
}
