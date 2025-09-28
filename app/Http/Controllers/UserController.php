<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['role', 'googleAccount'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        try {
            // Validar los datos
            $validator = Validator::make($request->all(), [
                'google_id' => 'nullable|string|max:255',
                'nombre' => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'role_id' => 'required|exists:roles,id',
                'activo' => 'boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Datos de validación incorrectos',
                    'details' => $validator->errors()
                ], 400);
            }

            // Crear el usuario
            $user = User::create([
                'google_id' => $request->google_id,
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $request->role_id,
                'activo' => $request->activo ?? true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'user' => [
                    'id' => $user->id,
                    'nombre' => $user->nombre,
                    'apellido' => $user->apellido,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                    'activo' => $user->activo
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getUsersByGoogleId(Request $request)
    {
        try {
            $googleId = $request->input('google_id');
            
            if (empty($googleId)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Google ID es requerido'
                ], 400);
            }

            // Buscar el usuario por google_id
            $user = User::where('google_id', $googleId)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no encontrado'
                ], 404);
            }

            // Obtener todos los usuarios creados por este usuario
            $users = User::with('role')
                ->where('google_id', $googleId)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'nombre' => $user->nombre,
                        'apellido' => $user->apellido,
                        'email' => $user->email,
                        'role_name' => ucfirst($user->role->nombre ?? 'Sin rol'),
                        'activo' => (bool)$user->activo,
                        'created_at' => $user->created_at->toISOString()
                    ];
                });

            return response()->json([
                'success' => true,
                'users' => $users
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateUserStatus(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:users,id',
                'activo' => 'required|boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Datos de validación incorrectos',
                    'details' => $validator->errors()
                ], 400);
            }

            $user = User::find($request->user_id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no encontrado'
                ], 404);
            }

            $user->activo = $request->activo;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Estado del usuario actualizado exitosamente',
                'user' => [
                    'id' => $user->id,
                    'activo' => $user->activo
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateUserRole(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:users,id',
                'role_name' => 'required|string|in:administrador,empleado,Administrador,Empleado'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Datos de validación incorrectos',
                    'details' => $validator->errors()
                ], 400);
            }

            $user = User::find($request->user_id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Usuario no encontrado'
                ], 404);
            }

            // Buscar el role_id basado en el nombre del rol (case-insensitive)
            $role = \App\Models\Role::whereRaw('LOWER(nombre) = ?', [strtolower($request->role_name)])->first();
            if (!$role) {
                return response()->json([
                    'success' => false,
                    'error' => 'Rol no encontrado'
                ], 404);
            }

            $user->role_id = $role->id;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Rol del usuario actualizado exitosamente',
                'user' => [
                    'id' => $user->id,
                    'role_id' => $user->role_id,
                    'role_name' => $request->role_name
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteUser(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos de validación inválidos',
                    'errors' => $validator->errors()
                ], 400);
            }

            $user = User::find($request->user_id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ], 404);
            }

            // Guardar datos del usuario antes de eliminar para el log
            $userData = [
                'id' => $user->id,
                'nombre' => $user->nombre . ' ' . $user->apellido,
                'email' => $user->email
            ];

            // Eliminar el usuario
            $user->delete();

            Log::info('Usuario eliminado exitosamente', $userData);

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado exitosamente',
                'user' => $userData
            ]);

        } catch (\Exception $e) {
            Log::error('Error al eliminar usuario', [
                'error' => $e->getMessage(),
                'user_id' => $request->user_id ?? 'unknown'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }
}
