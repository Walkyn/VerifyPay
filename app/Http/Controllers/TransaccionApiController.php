<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use App\Models\NotificationView;
use App\Models\User;

class TransaccionApiController extends Controller
{
    // Método para asignar licencia a un usuario de Google
    public function asignarLicenciaUsuario(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:google_accounts,id',
                'dias_licencia' => 'required|integer|min:1|max:365'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos de validación inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            $user = DB::table('google_accounts')
                ->where('id', $request->user_id)
                ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            $fechaInicio = now();
            $fechaFin = $fechaInicio->copy()->addDays((int)$request->dias_licencia);

            DB::table('google_accounts')
                ->where('id', $request->user_id)
                ->update([
                    'dias_licencia' => (int)$request->dias_licencia,
                    'fecha_inicio_licencia' => $fechaInicio,
                    'fecha_fin_licencia' => $fechaFin,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Licencia asignada exitosamente',
                'data' => [
                    'user_id' => (int)$request->user_id,
                    'dias_licencia' => (int)$request->dias_licencia,
                    'fecha_inicio' => $fechaInicio->format('Y-m-d H:i:s'),
                    'fecha_fin' => $fechaFin->format('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    // Método para actualizar el estado de un usuario de Google
    public function updateGoogleUserStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:google_accounts,id',
                'estado' => 'required|string|in:activo,inactivo'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos de validación inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            $user = DB::table('google_accounts')
                ->where('id', $request->user_id)
                ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            DB::table('google_accounts')
                ->where('id', $request->user_id)
                ->update([
                    'estado' => $request->estado,
                    'updated_at' => now()
                ]);

            Log::info('Estado de usuario Google actualizado', [
                'user_id' => $request->user_id,
                'estado_anterior' => $user->estado,
                'estado_nuevo' => $request->estado
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado exitosamente',
                'user_id' => $request->user_id,
                'estado' => $request->estado
            ]);

        } catch (\Exception $e) {
            Log::error('Error al actualizar estado de usuario Google', [
                'error' => $e->getMessage(),
                'user_id' => $request->user_id ?? 'unknown'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    // Método de prueba para verificar la estructura de la tabla
    public function testTableStructure(Request $request)
    {
        try {
            $columns = DB::select("DESCRIBE google_accounts");
            $testInsert = DB::table('google_accounts')->insertGetId([
                'google_id' => 'test_structure_' . time(),
                'email' => 'test_structure@example.com',
                'nombre' => 'Test',
                'apellido' => 'Structure',
                'avatar_url' => 'https://example.com/test-structure.jpg',
                'estado' => 'inactivo',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            $insertedRecord = DB::table('google_accounts')->where('id', $testInsert)->first();
            
            return response()->json([
                'success' => true,
                'table_columns' => $columns,
                'test_insert_id' => $testInsert,
                'inserted_record' => $insertedRecord
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
    // Método para registrar/actualizar usuario de Google
    public function registerGoogleUser(Request $request)
    {
        Log::info('Registro de usuario Google solicitado', [
            'data' => $request->all()
        ]);

        $validator = Validator::make($request->all(), [
            'google_id' => 'required|string',
            'email' => 'required|email',
            'nombre_completo' => 'required|string',
            'avatar_url' => 'nullable|string|url'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Datos inválidos',
                'details' => $validator->errors()
            ], 400);
        }

        try {
            // Separar nombre y apellido
            $nombreCompleto = trim($request->nombre_completo);
            $partesNombre = explode(' ', $nombreCompleto, 2);
            $nombre = $partesNombre[0];
            $apellido = isset($partesNombre[1]) ? $partesNombre[1] : '';

            // Verificar si el usuario ya existe en la tabla google_accounts
            $googleAccount = DB::table('google_accounts')
                ->where('google_id', $request->google_id)
                ->first();

            if ($googleAccount) {
                // Actualizar usuario existente en google_accounts
                DB::table('google_accounts')
                    ->where('google_id', $request->google_id)
                    ->update([
                        'email' => $request->email,
                        'nombre' => $nombre,
                        'apellido' => $apellido,
                        'avatar_url' => $request->avatar_url,
                        'updated_at' => now()
                    ]);

                Log::info('Usuario Google actualizado en google_accounts', [
                    'google_id' => $request->google_id,
                    'email' => $request->email,
                    'google_account_id' => $googleAccount->id
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Usuario actualizado exitosamente',
                    'google_account_id' => $googleAccount->id,
                    'action' => 'updated'
                ]);
            } else {
                // Crear nuevo usuario SOLO en la tabla google_accounts
                $googleAccountId = DB::table('google_accounts')->insertGetId([
                    'google_id' => $request->google_id,
                    'email' => $request->email,
                    'nombre' => $nombre,
                    'apellido' => $apellido,
                    'avatar_url' => $request->avatar_url,
                    'estado' => 'activo', // Activo por defecto
                    'dias_licencia' => 0, // Sin licencia por defecto
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                Log::info('Usuario Google creado en google_accounts', [
                    'google_account_id' => $googleAccountId,
                    'google_id' => $request->google_id,
                    'email' => $request->email
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Usuario registrado exitosamente',
                    'google_account_id' => $googleAccountId,
                    'action' => 'created'
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error al registrar usuario Google', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Error al registrar usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // Agregar headers para CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Accept');
        
        // Log de la petición recibida
        Log::info('Petición recibida en /api/transacciones', [
            'method' => $request->method(),
            'data' => $request->all(),
            'headers' => $request->headers->all(),
            'ip' => $request->ip()
        ]);

        // Si es una petición OPTIONS (preflight), responder inmediatamente
        if ($request->method() === 'OPTIONS') {
            return response()->json(['success' => true], 200);
        }

        // TEMPORAL: Si es GET, procesar como transacción (para solucionar problema de Android)
        if ($request->method() === 'GET') {
            Log::warning('Petición GET recibida en endpoint POST - procesando como transacción', [
                'data' => $request->all(),
                'ip' => $request->ip()
            ]);
            
            // Continuar con el procesamiento normal para solucionar el problema
        }
        
        $validator = Validator::make($request->all(), [
            'nombre_transferidor' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'monto' => 'required|numeric',
            'codigo_seguridad' => 'required|string|max:50',
            'fecha_transaccion' => 'required|string',
            'hora_transaccion' => 'required|string',
            'google_account_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            Log::warning('Datos de validación fallaron', [
                'errors' => $validator->errors(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Datos inválidos',
                'details' => $validator->errors()
            ], 400);
        }

        try {
            // Solo verificar que el usuario existe (sin validar estado)
            $usuario = DB::table('google_accounts')
                ->where('id', $request->google_account_id)
                ->first();
            
            if (!$usuario) {
                Log::warning('Usuario no encontrado', [
                    'google_account_id' => $request->google_account_id
                ]);
                
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no encontrado'
                ], 404);
            }
            
            Log::info('Intentando guardar transacción en la base de datos', [
                'user_id' => $usuario->id,
                'email' => $usuario->email,
                'estado' => $usuario->estado
            ]);
            
            // Convertir fecha y hora para campos timestamp de MySQL
            $fechaOriginal = $request->fecha_transaccion;
            $horaOriginal = $request->hora_transaccion;
            
            try {
                // Crear timestamp completo combinando fecha y hora
                $fechaHoraCompleta = '';
                
                // Si la fecha viene en formato dd/MM/yyyy, convertirla
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fechaOriginal)) {
                    $fechaDateTime = \DateTime::createFromFormat('d/m/Y H:i:s', $fechaOriginal . ' ' . $horaOriginal);
                    if ($fechaDateTime) {
                        $fechaHoraCompleta = $fechaDateTime->format('Y-m-d H:i:s');
                        Log::info('Fecha y hora convertidas', [
                            'fecha_original' => $fechaOriginal,
                            'hora_original' => $horaOriginal,
                            'timestamp_completo' => $fechaHoraCompleta
                        ]);
                    } else {
                        // Fallback: usar fecha actual si no se puede parsear
                        $fechaHoraCompleta = now()->format('Y-m-d H:i:s');
                    }
                } else {
                    // Si ya está en formato correcto o no se reconoce, usar fecha actual
                    $fechaHoraCompleta = now()->format('Y-m-d H:i:s');
                }
                
            } catch (\Exception $e) {
                Log::warning('Error convirtiendo fecha/hora, usando actual', [
                    'fecha_original' => $fechaOriginal,
                    'hora_original' => $horaOriginal,
                    'error' => $e->getMessage()
                ]);
                $fechaHoraCompleta = now()->format('Y-m-d H:i:s');
            }
            
            $transaccionId = DB::table('transacciones')->insertGetId([
                'nombre_transferidor' => $request->nombre_transferidor,
                'descripcion' => $request->descripcion,
                'monto' => $request->monto,
                'codigo_seguridad' => $request->codigo_seguridad,
                'fecha_transaccion' => $fechaHoraCompleta,
                'hora_transaccion' => $fechaHoraCompleta,
                'google_account_id' => $request->google_account_id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('Transacción guardada exitosamente', [
                'id' => $transaccionId,
                'nombre_transferidor' => $request->nombre_transferidor,
                'monto' => $request->monto
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transacción guardada exitosamente',
                'id' => $transaccionId
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al guardar transacción', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error al guardar transacción: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        // Agregar headers para CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Accept');
        
        Log::info('Petición para obtener transacciones', [
            'google_account_id' => $request->get('google_account_id'),
            'method' => $request->method(),
            'all_data' => $request->all()
        ]);

        // Si la petición GET tiene los parámetros de una transacción, procesarla
        if ($request->has('nombre_transferidor') && $request->has('monto') && $request->has('codigo_seguridad')) {
            Log::warning('Petición GET con parámetros de transacción - procesando como transacción', [
                'data' => $request->all()
            ]);
            
            // Procesar como transacción usando la misma lógica que store()
            return $this->procesarTransaccion($request);
        }

        try {
            $query = DB::table('transacciones');
            
            if ($request->has('google_account_id')) {
                $query->where('google_account_id', $request->google_account_id);
            }
            
            // Aplicar filtro de fecha solo para empleados (role_id = 3)
            $user = Auth::user();
            if ($user && $user->role_id == 3) {
                $query->whereDate('fecha_transaccion', now()->toDateString()); // Solo día actual para empleados
            }
            // Administradores y Super-usuarios ven todas las transacciones (sin filtro de fecha)
            
            $transacciones = $query->orderBy('created_at', 'desc')
                                 ->limit(50)
                                 ->get();

            Log::info('Transacciones obtenidas exitosamente', [
                'count' => $transacciones->count()
            ]);

            return response()->json([
                'success' => true,
                'data' => $transacciones
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al obtener transacciones', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener transacciones: ' . $e->getMessage()
            ], 500);
        }
    }

    // Método auxiliar para procesar transacciones (usado tanto por store como por index)
    private function procesarTransaccion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_transferidor' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'monto' => 'required|numeric',
            'codigo_seguridad' => 'required|string|max:50',
            'fecha_transaccion' => 'required|string',
            'hora_transaccion' => 'required|string',
            'google_account_id' => 'required|integer'
        ]);

        if ($validator->fails()) {
            Log::warning('Datos de validación fallaron', [
                'errors' => $validator->errors(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Datos inválidos',
                'details' => $validator->errors()
            ], 400);
        }

        try {
            // Solo verificar que el usuario existe (sin validar estado)
            $usuario = DB::table('google_accounts')
                ->where('id', $request->google_account_id)
                ->first();
            
            if (!$usuario) {
                Log::warning('Usuario no encontrado', [
                    'google_account_id' => $request->google_account_id
                ]);
                
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no encontrado'
                ], 404);
            }
            
            Log::info('Intentando guardar transacción en la base de datos', [
                'user_id' => $usuario->id,
                'email' => $usuario->email,
                'estado' => $usuario->estado
            ]);
            
            // Convertir fecha y hora para campos timestamp de MySQL
            $fechaOriginal = $request->fecha_transaccion;
            $horaOriginal = $request->hora_transaccion;
            
            try {
                // Crear timestamp completo combinando fecha y hora
                $fechaHoraCompleta = '';
                
                // Si la fecha viene en formato dd/MM/yyyy, convertirla
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $fechaOriginal)) {
                    $fechaDateTime = \DateTime::createFromFormat('d/m/Y H:i:s', $fechaOriginal . ' ' . $horaOriginal);
                    if ($fechaDateTime) {
                        $fechaHoraCompleta = $fechaDateTime->format('Y-m-d H:i:s');
                        Log::info('Fecha y hora convertidas', [
                            'fecha_original' => $fechaOriginal,
                            'hora_original' => $horaOriginal,
                            'timestamp_completo' => $fechaHoraCompleta
                        ]);
                    } else {
                        // Fallback: usar fecha actual si no se puede parsear
                        $fechaHoraCompleta = now()->format('Y-m-d H:i:s');
                    }
                } else {
                    // Si ya está en formato correcto o no se reconoce, usar fecha actual
                    $fechaHoraCompleta = now()->format('Y-m-d H:i:s');
                }
                
            } catch (\Exception $e) {
                Log::warning('Error convirtiendo fecha/hora, usando actual', [
                    'fecha_original' => $fechaOriginal,
                    'hora_original' => $horaOriginal,
                    'error' => $e->getMessage()
                ]);
                $fechaHoraCompleta = now()->format('Y-m-d H:i:s');
            }
            
            $transaccionId = DB::table('transacciones')->insertGetId([
                'nombre_transferidor' => $request->nombre_transferidor,
                'descripcion' => $request->descripcion,
                'monto' => $request->monto,
                'codigo_seguridad' => $request->codigo_seguridad,
                'fecha_transaccion' => $fechaHoraCompleta,
                'hora_transaccion' => $fechaHoraCompleta,
                'google_account_id' => $request->google_account_id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('Transacción guardada exitosamente', [
                'id' => $transaccionId,
                'nombre_transferidor' => $request->nombre_transferidor,
                'monto' => $request->monto
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transacción guardada exitosamente',
                'id' => $transaccionId
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al guardar transacción', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error al guardar transacción: ' . $e->getMessage()
            ], 500);
        }
    }

    // Método para obtener transacciones recientes para tiempo real
    public function getRecientes(Request $request)
    {
        // Agregar headers para CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Accept');
        
        try {
            // Obtener el usuario autenticado
            $user = Auth::user();
            
            if (!$user || !isset($user->google_id) || !$user->google_id) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'timestamp' => now()->toISOString(),
                    'count' => 0,
                    'message' => 'Usuario no autenticado'
                ], 200);
            }

            // Buscar el google_account_id del usuario autenticado
            $googleAccount = DB::table('google_accounts')
                ->where('google_id', $user->google_id)
                ->first();

            if (!$googleAccount) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'timestamp' => now()->toISOString(),
                    'count' => 0,
                    'message' => 'Cuenta de Google no encontrada'
                ], 200);
            }

            // Construir la consulta base
            $query = DB::table('transacciones')
                ->join('google_accounts', 'transacciones.google_account_id', '=', 'google_accounts.id')
                ->select(
                    'transacciones.*',
                    'google_accounts.nombre',
                    'google_accounts.apellido', 
                    'google_accounts.email',
                    'google_accounts.estado',
                    'google_accounts.avatar_url',
                    'google_accounts.dias_licencia',
                    'google_accounts.fecha_inicio_licencia',
                    'google_accounts.fecha_fin_licencia'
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

            return response()->json([
                'success' => true,
                'data' => $transacciones,
                'timestamp' => now()->toISOString(),
                'count' => $transacciones->count()
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error obteniendo transacciones recientes', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener transacciones: ' . $e->getMessage()
            ], 500);
        }
    }

    // Método para actualizar información del dispositivo (solo caché)
    public function updateDeviceInfo(Request $request)
    {
        // Agregar headers para CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Accept');
        
        // Si es una petición OPTIONS (preflight), responder inmediatamente
        if ($request->method() === 'OPTIONS') {
            return response()->json(['success' => true], 200);
        }

        Log::info('📱 [API] Dispositivo actualizando estado', [
            'device' => $request->device_brand . ' ' . $request->device_model,
            'status' => $request->device_status,
            'google_account_id' => $request->google_account_id
        ]);

        $validator = Validator::make($request->all(), [
            'google_account_id' => 'required|integer',
            'device_model' => 'required|string|max:255',
            'device_brand' => 'required|string|max:255',
            'device_status' => 'required|in:active,inactive,connecting',
            'last_verification' => 'required|string',
            'avatar_url' => 'nullable|string|url'
        ]);

        if ($validator->fails()) {
            Log::warning('Datos de validación del dispositivo fallaron', [
                'errors' => $validator->errors(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Datos inválidos',
                'details' => $validator->errors()
            ], 400);
        }

        try {
            // Actualizar avatar_url en la base de datos si se proporciona
            $avatarUrl = $request->input('avatar_url');
            Log::info('Verificando avatar_url', [
                'has_avatar_url' => $request->has('avatar_url'),
                'avatar_url_value' => $avatarUrl,
                'avatar_url_not_empty' => !empty($avatarUrl),
                'all_input' => $request->all()
            ]);
            
            if (!empty($avatarUrl)) {
                $updated = DB::table('google_accounts')
                    ->where('id', $request->google_account_id)
                    ->update([
                        'avatar_url' => $avatarUrl,
                        'updated_at' => now()
                    ]);
                
                Log::info('Avatar URL actualizado en la base de datos', [
                    'google_account_id' => $request->google_account_id,
                    'avatar_url' => $avatarUrl,
                    'rows_updated' => $updated
                ]);
            } else {
                Log::info('Avatar URL no se actualizó', [
                    'has_avatar_url' => $request->has('avatar_url'),
                    'avatar_url_value' => $avatarUrl,
                    'reason' => 'Avatar URL vacío o no proporcionado'
                ]);
            }

            // Guardamos directamente en caché con timestamp actual
            $cacheKey = "device_info_user_{$request->google_account_id}";
            $deviceInfo = [
                'model' => $request->device_model,
                'brand' => $request->device_brand,
                'status' => $request->device_status,
                'last_verification' => $request->last_verification,
                'server_timestamp' => now()->timestamp, // Timestamp del servidor
                'updated_at' => now()->toISOString()
            ];
            
            // Guardar en cache por 15 segundos
            Cache::put($cacheKey, $deviceInfo, 15);
            
            // Guardar también el último dispositivo conocido (persistente por 1 hora)
            $lastDeviceKey = "last_device_user_{$request->google_account_id}";
            $lastDeviceInfo = [
                'model' => $request->device_model,
                'brand' => $request->device_brand,
                'last_verification' => $request->last_verification,
                'saved_at' => now()->toISOString()
            ];
            Cache::put($lastDeviceKey, $lastDeviceInfo, 3600); // 1 hora

            Log::info('✅ [API] Estado del dispositivo guardado', [
                'device' => $request->device_brand . ' ' . $request->device_model,
                'status' => $request->device_status,
                'google_account_id' => $request->google_account_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Información del dispositivo actualizada exitosamente',
                'device_info' => $deviceInfo
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al actualizar información del dispositivo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error al actualizar información del dispositivo: ' . $e->getMessage()
            ], 500);
        }
    }

    // Método para obtener información del dispositivo de un usuario (solo caché)
    public function getDeviceInfo(Request $request)
    {
        // Agregar headers para CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Accept');
        
        $googleAccountId = $request->get('google_account_id');
        
        
        if (!$googleAccountId) {
            return response()->json([
                'success' => false,
                'error' => 'google_account_id es requerido'
            ], 400);
        }

        try {
            // Obtener solo de caché
            $cacheKey = "device_info_user_{$googleAccountId}";
            $deviceInfo = Cache::get($cacheKey);
            
            if (!$deviceInfo) {
                // Si no hay información en caché, buscar el último dispositivo conocido
                $lastDeviceKey = "last_device_user_{$googleAccountId}";
                $lastDeviceInfo = Cache::get($lastDeviceKey);
                
                if ($lastDeviceInfo) {
                    // Usar el último dispositivo conocido pero marcado como desconectado
                    $deviceInfo = [
                        'model' => $lastDeviceInfo['model'],
                        'brand' => $lastDeviceInfo['brand'],
                        'status' => 'inactive',
                        'last_verification' => 'Desconectado',
                        'updated_at' => $lastDeviceInfo['saved_at']
                    ];
                } else {
                    // Si no hay último dispositivo conocido, mostrar por defecto
                    $deviceInfo = [
                        'model' => 'Dispositivo no registrado',
                        'brand' => 'Desconocido',
                        'status' => 'inactive',
                        'last_verification' => 'Nunca',
                        'updated_at' => now()->toISOString()
                    ];
                }
            } else {
                // Verificar si los datos son muy antiguos (más de 5 segundos)
                $lastUpdate = isset($deviceInfo['server_timestamp']) ? $deviceInfo['server_timestamp'] : 0;
                $timeDiff = now()->timestamp - $lastUpdate;
                
                if ($timeDiff > 10) {
                    // Si no han llegado datos nuevos en 10 segundos, buscar último dispositivo conocido
                    $lastDeviceKey = "last_device_user_{$googleAccountId}";
                    $lastDeviceInfo = Cache::get($lastDeviceKey);
                    
                    if ($lastDeviceInfo) {
                        // Usar el último dispositivo conocido pero marcado como desconectado
                        $deviceInfo = [
                            'model' => $lastDeviceInfo['model'],
                            'brand' => $lastDeviceInfo['brand'],
                            'status' => 'inactive',
                            'last_verification' => 'Desconectado',
                            'updated_at' => $lastDeviceInfo['saved_at']
                        ];
                    } else {
                        // Si no hay último dispositivo, marcar como desconectado
                        $deviceInfo['status'] = 'inactive';
                        $deviceInfo['last_verification'] = 'Desconectado';
                        $deviceInfo['updated_at'] = now()->toISOString();
                    }
                    
                    Log::info('⚠️ [API] Dispositivo desconectado - sin datos nuevos', [
                        'google_account_id' => $googleAccountId
                    ]);
                }
                
                // Log deshabilitado para evitar llenar los logs en producción
                // Log::info('📱 Dispositivo consultado', [
                //     'dispositivo' => $deviceInfo['brand'] . ' ' . $deviceInfo['model'],
                //     'estado' => $deviceInfo['status'],
                //     'verificacion' => $deviceInfo['last_verification'],
                //     'server_timestamp' => $deviceInfo['server_timestamp'] ?? 'N/A',
                //     'cache_key' => $cacheKey
                // ]);
            }

            return response()->json([
                'success' => true,
                'device_info' => $deviceInfo
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error al obtener información del dispositivo', [
                'error' => $e->getMessage(),
                'google_account_id' => $googleAccountId
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error al obtener información del dispositivo: ' . $e->getMessage()
            ], 500);
        }
    }

    // Método para obtener el ID de la cuenta de Google del usuario logueado
    public function getUserGoogleAccountId(Request $request)
    {
        // Agregar headers para CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Accept');
        
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->google_id)) {
                Log::warning('❌ [API] Usuario no autenticado');
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no autenticado'
                ], 401);
            }

            Log::info('🔍 [API] getUserGoogleAccountId llamado', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_google_id' => $user->google_id
            ]);

            if (!$user->google_id) {
                Log::info('⚠️ [API] Usuario no tiene google_id asociado');
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no tiene cuenta de Google asociada'
                ], 404);
            }

            // Buscar en google_accounts por google_id para obtener el id de la DB
            $googleAccount = \App\Models\GoogleAccount::where('google_id', $user->google_id)->first();
            
            if (!$googleAccount) {
                Log::info('⚠️ [API] No se encontró cuenta de Google con google_id:', $user->google_id);
                return response()->json([
                    'success' => false,
                    'error' => 'No se encontró cuenta de Google asociada'
                ], 404);
            }

            // El dispositivo envía el ID numérico (campo id) de google_accounts
            // No necesitamos buscar por google_id, ya tenemos el id correcto
            $googleAccountId = $googleAccount->id;

            Log::info('✅ [API] Cuenta de Google encontrada', [
                'google_account_id' => $googleAccountId,
                'google_id' => $googleAccount->google_id,
                'email' => $googleAccount->email
            ]);

            return response()->json([
                'success' => true,
                'google_account_id' => $googleAccountId,
                'google_account' => [
                    'id' => $googleAccount->id,
                    'google_id' => $googleAccount->google_id,
                    'email' => $googleAccount->email,
                    'nombre' => $googleAccount->nombre,
                    'apellido' => $googleAccount->apellido
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('❌ [API] Error al obtener cuenta de Google del usuario', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor'
            ], 500);
        }
    }

    // Método para probar la conexión
    public function test()
    {
        Log::info('Test de conexión solicitado');
        
        try {
            // Probar conexión a la base de datos
            DB::connection()->getPdo();
            
            // Verificar estructura de la tabla
            $columns = DB::select("DESCRIBE google_accounts");
            $hasAvatarUrl = false;
            foreach ($columns as $column) {
                if ($column->Field === 'avatar_url') {
                    $hasAvatarUrl = true;
                    break;
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Servidor funcionando correctamente',
                'timestamp' => now()->toISOString(),
                'database' => 'Conectado',
                'table_columns' => $columns,
                'has_avatar_url_column' => $hasAvatarUrl
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error en test de conexión', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error de conexión: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getGoogleUsersLicencias()
    {
        try {
            $usuarios = DB::table('google_accounts')
                ->select('id', 'nombre', 'apellido', 'email', 'estado', 'avatar_url', 'dias_licencia', 'fecha_inicio_licencia', 'fecha_fin_licencia')
                ->orderBy('nombre')
                ->get();

            // Verificar y actualizar estados de licencias vencidas
            $fechaActual = now();
            $usuariosActualizados = [];

            foreach ($usuarios as $usuario) {
                $usuarioActualizado = false;
                
                // Solo verificar si tiene licencia asignada
                if ($usuario->dias_licencia > 0 && $usuario->fecha_fin_licencia) {
                    $fechaFinLicencia = \Carbon\Carbon::parse($usuario->fecha_fin_licencia);
                    
                    // Si la fecha de fin es menor a la actual y el usuario está activo
                    if ($fechaFinLicencia->isPast() && $usuario->estado === 'activo') {
                        // Cambiar estado a inactivo
                        DB::table('google_accounts')
                            ->where('id', $usuario->id)
                            ->update([
                                'estado' => 'inactivo',
                                'updated_at' => now()
                            ]);
                        
                        // Actualizar el objeto para la respuesta
                        $usuario->estado = 'inactivo';
                        $usuarioActualizado = true;
                    }
                }
                
                $usuariosActualizados[] = $usuario;
            }

            return response()->json([
                'success' => true,
                'data' => $usuariosActualizados,
                'updated_count' => collect($usuariosActualizados)->where('estado', 'inactivo')->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuarios: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkExpiredLicenses()
    {
        try {
            $fechaActual = now();
            $totalUpdated = 0;
            $messages = [];
            
            // 1. Buscar usuarios con licencias vencidas que estén activos
            $usuariosVencidos = DB::table('google_accounts')
                ->where('estado', 'activo')
                ->where('dias_licencia', '>', 0)
                ->whereNotNull('fecha_fin_licencia')
                ->where('fecha_fin_licencia', '<', $fechaActual)
                ->get();
            
            if ($usuariosVencidos->isNotEmpty()) {
                // Actualizar usuarios vencidos a inactivo
                $inactiveCount = DB::table('google_accounts')
                    ->whereIn('id', $usuariosVencidos->pluck('id'))
                    ->update([
                        'estado' => 'inactivo',
                        'updated_at' => now()
                    ]);
                
                $totalUpdated += $inactiveCount;
                $messages[] = "{$inactiveCount} usuarios desactivados (licencia vencida)";
            }
            
            // 2. Buscar usuarios con licencias activas que estén inactivos
            $usuariosConLicencia = DB::table('google_accounts')
                ->where('estado', 'inactivo')
                ->where('dias_licencia', '>', 0)
                ->whereNotNull('fecha_fin_licencia')
                ->where('fecha_fin_licencia', '>=', $fechaActual)
                ->get();
            
            if ($usuariosConLicencia->isNotEmpty()) {
                // Actualizar usuarios con licencia activa a activo
                $activeCount = DB::table('google_accounts')
                    ->whereIn('id', $usuariosConLicencia->pluck('id'))
                    ->update([
                        'estado' => 'activo',
                        'updated_at' => now()
                    ]);
                
                $totalUpdated += $activeCount;
                $messages[] = "{$activeCount} usuarios activados (licencia válida)";
            }
            
            if ($totalUpdated === 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'No hay cambios en los estados de licencias',
                    'updated_count' => 0
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => implode(', ', $messages),
                'updated_count' => $totalUpdated
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al verificar licencias: ' . $e->getMessage()
            ], 500);
        }
    }

    // 📱 Nuevo método para obtener google_account_id por google_id
    public function getGoogleAccountByGoogleId(Request $request)
    {
        // Si es una petición OPTIONS (preflight), responder inmediatamente
        if ($request->method() === 'OPTIONS') {
            return response()->json(['success' => true], 200)
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Accept');
        }

        $googleId = $request->input('google_id');
        
        if (empty($googleId)) {
            return response()->json([
                'success' => false,
                'error' => 'Google ID es requerido'
            ], 400);
        }

        try {
            // Buscar en la tabla google_accounts por google_id
            $googleAccount = DB::table('google_accounts')
                ->where('google_id', $googleId)
                ->first();

            if ($googleAccount) {
                Log::info('Usuario Google encontrado por Google ID', [
                    'google_id' => $googleId,
                    'google_account_id' => $googleAccount->id,
                    'email' => $googleAccount->email,
                    'nombre' => $googleAccount->nombre,
                    'estado' => $googleAccount->estado
                ]);

                return response()->json([
                    'success' => true,
                    'google_account_id' => $googleAccount->id,
                    'email' => $googleAccount->email,
                    'nombre_completo' => $googleAccount->nombre . ' ' . $googleAccount->apellido,
                    'estado' => $googleAccount->estado
                ])->header('Access-Control-Allow-Origin', '*')
                  ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS')
                  ->header('Access-Control-Allow-Headers', 'Content-Type, Accept');
            } else {
                Log::warning('Usuario Google no encontrado por Google ID', [
                    'google_id' => $googleId
                ]);

                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no encontrado'
                ], 404)->header('Access-Control-Allow-Origin', '*')
                  ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS')
                  ->header('Access-Control-Allow-Headers', 'Content-Type, Accept');
            }
        } catch (\Exception $e) {
            Log::error('Error al buscar Google Account', [
                'google_id' => $googleId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor'
            ], 500)->header('Access-Control-Allow-Origin', '*')
              ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS')
              ->header('Access-Control-Allow-Headers', 'Content-Type, Accept');
        }
    }

    // Método para obtener notificaciones del header
    public function getNotificaciones(Request $request)
    {
        try {
            // Obtener el ID de la cuenta Google del usuario autenticado
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ], 401);
            }

            // Obtener el ID de la cuenta Google del usuario
            $googleAccountId = null;
            if ($user->googleAccount) {
                $googleAccountId = $user->googleAccount->id;
            }

            if (!$googleAccountId) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'No se encontró cuenta Google asociada'
                ]);
            }

            // Obtener las últimas 10 transacciones del usuario
            $transacciones = DB::table('transacciones')
                ->where('google_account_id', $googleAccountId)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Obtener las transacciones del header vistas desde el servidor
            $transaccionesVistas = NotificationView::getHeaderViewedTransactionIds($user->id);
            
            // Formatear las notificaciones
            $notificaciones = $transacciones->map(function ($transaccion) use ($transaccionesVistas) {
                $fecha = \Carbon\Carbon::parse($transaccion->created_at);
                $tiempoTranscurrido = $fecha->diffForHumans();
                
                // Verificar si la notificación ha sido vista
                $vista = in_array($transaccion->id, $transaccionesVistas);
                
                return [
                    'id' => $transaccion->id,
                    'tipo' => 'transaccion',
                    'titulo' => 'Nueva Transacción',
                    'mensaje' => $transaccion->descripcion,
                    'monto' => $transaccion->monto,
                    'nombre_transferidor' => $transaccion->nombre_transferidor,
                    'fecha' => $tiempoTranscurrido,
                    'fecha_completa' => $fecha->format('d/m/Y H:i'),
                    'vista' => $vista,
                    'avatar' => '/images/user/user-02.jpg', // Avatar por defecto
                    'estado' => 'success' // Verde para transacciones exitosas
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $notificaciones,
                'total' => $notificaciones->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener notificaciones: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener notificaciones'
            ], 500);
        }
    }

    // Método para marcar notificaciones como vistas
    public function markNotificationsAsViewed(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ], 401);
            }

            $transactionIds = $request->input('transaction_ids', []);
            
            if (empty($transactionIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se proporcionaron IDs de transacciones'
                ], 400);
            }

            // Marcar las transacciones del header como vistas
            $count = NotificationView::markMultipleHeaderAsViewed($user->id, $transactionIds);

            return response()->json([
                'success' => true,
                'message' => "Se marcaron {$count} notificaciones como vistas",
                'count' => $count
            ]);

        } catch (\Exception $e) {
            Log::error('Error al marcar notificaciones como vistas: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar notificaciones como vistas'
            ], 500);
        }
    }

    /**
     * Marcar transacciones del overlay como vistas por el usuario
     */
    public function markOverlayAsViewed(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ], 401);
            }

            $transactionIds = $request->input('transaction_ids', []);
            
            if (empty($transactionIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se proporcionaron IDs de transacciones'
                ], 400);
            }

            // Marcar las transacciones del overlay como vistas por el usuario
            $count = NotificationView::markMultipleOverlayAsViewed($user->id, $transactionIds);

            return response()->json([
                'success' => true,
                'message' => "Se marcaron {$count} transacciones del overlay como vistas",
                'count' => $count
            ]);

        } catch (\Exception $e) {
            Log::error('Error al marcar transacciones del overlay como vistas: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar transacciones del overlay como vistas'
            ], 500);
        }
    }

    /**
     * Obtener transacciones del overlay que ya fueron vistas por el usuario
     */
    public function getOverlayViewedTransactions()
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ], 401);
            }

            // Obtener las transacciones del overlay que ya fueron vistas por el usuario
            $transactionIds = NotificationView::getOverlayViewedTransactionIds($user->id);

            return response()->json([
                'success' => true,
                'data' => $transactionIds,
                'count' => count($transactionIds)
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener transacciones del overlay vistas: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener transacciones del overlay vistas'
            ], 500);
        }
    }

}