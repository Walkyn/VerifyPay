<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $module
     * @param  string  $action
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, string $module, string $action)
    {
        // Si no está autenticado, redirigir al login
        if (!Auth::check()) {
            return redirect()->route('signin');
        }

        $user = Auth::user();
        
        // Verificar si el usuario tiene el rol necesario
        if (!$this->hasPermission($user, $module, $action)) {
            // Si es una petición AJAX, devolver JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permisos para realizar esta acción',
                    'redirect' => route('forbidden')
                ], 403);
            }
            
            // Si no es AJAX, redirigir a la página de forbidden
            return redirect()->route('forbidden');
        }

        return $next($request);
    }

    /**
     * Verificar si el usuario tiene permisos para el módulo y acción
     */
    private function hasPermission($user, $module, $action)
    {
        // Si no tiene rol, denegar acceso
        if (!$user->role) {
            return false;
        }

        $roleName = $user->role->nombre;

        // Super usuario tiene acceso a todo
        if ($roleName === 'super-usuario') {
            return true;
        }

        // Administrador tiene acceso a panel y transacciones
        if ($roleName === 'administrador') {
            return $this->adminCanAccess($module, $action);
        }

        // Empleado tiene acceso a panel y transacciones (igual que administrador)
        if ($roleName === 'empleado') {
            return $this->employeeCanAccess($module, $action);
        }

        return false;
    }

    /**
     * Permisos para administrador
     */
    private function adminCanAccess($module, $action)
    {
        $adminPermissions = [
            'home' => ['all'],
            'transactions' => ['all', 'guardar', 'actualizar', 'eliminar'],
            'profile' => ['all', 'actualizar'],
        ];

        return isset($adminPermissions[$module]) && 
               in_array($action, $adminPermissions[$module]);
    }

    /**
     * Permisos para empleado
     */
    private function employeeCanAccess($module, $action)
    {
        $employeePermissions = [
            'transactions' => ['all'],
            'profile' => ['all', 'actualizar'],
        ];

        return isset($employeePermissions[$module]) && 
               in_array($action, $employeePermissions[$module]);
    }
}