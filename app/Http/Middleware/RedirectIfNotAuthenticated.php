<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfNotAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'No autenticado'], 401);
            }
            
            return redirect()->route('signin');
        }

        // Verificar si el usuario está activo
        $user = auth()->user();
        if ($user && !$user->activo) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Cuenta inactiva'], 403);
            }
            
            return redirect()->route('signin')->with('errorDetails', 'Tu cuenta se encuentra inactiva. Contacta con el soporte para más información.');
        }

        // Verificar si el creador Google tiene licencia activa
        if ($user) {
            $user->load('googleAccount');
            if (!$user->tieneCreadorConLicenciaActiva()) {
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Sin licencia activa'], 403);
                }
                
                return redirect()->route('signin')->with('errorDetails', 'Tu cuenta se encuentra sin una licencia activa. Contacta con el soporte para renovar tu acceso al sistema.');
            }
        }

        return $next($request);
    }
}
