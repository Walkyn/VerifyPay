<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function signin()
    {
        return view('auth.signin');
    }

    public function login(Request $request)
    {
        try {
            $validator = $this->validateLoginRequest($request);
            
            if ($validator->fails()) {
                return back()->with('errorDetails', 'Datos de entrada inválidos')->withInput();
            }

            $credentials = $request->only('email', 'password');
            $user = User::where('email', $credentials['email'])->with('googleAccount')->first();

            if (!$user || !$this->isValidUser($user, $credentials['password'])) {
                return back()->with('errorDetails', 'Credenciales incorrectas.')->withInput();
            }

            if (!$user->activo) {
                return back()->with('errorDetails', 'Tu cuenta se encuentra inactiva.')->withInput();
            }

            if (!$user->tieneCreadorConLicenciaActiva()) {
                return back()->with('errorDetails', 'Tu cuenta se encuentra sin una licencia activa. Contacta con el soporte para renovar tu acceso.')->withInput();
            }

            Auth::login($user, $request->boolean('remember'));

            // Redirigir según el rol del usuario
            if ($user->role && $user->role->nombre === 'empleado') {
                return redirect()->route('transactions');
            }

            return redirect()->route('home');
            
        } catch (\Exception $e) {
            return back()->with('errorDetails', 'Error interno del servidor. Intenta nuevamente.')->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('signin');
    }

    private function validateLoginRequest(Request $request)
    {
        return Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'El correo electrónico es obligatorio',
            'email.email' => 'El correo electrónico debe tener un formato válido',
            'password.required' => 'La contraseña es obligatoria',
        ]);
    }

    private function isValidUser(User $user, string $password): bool
    {
        return Hash::check($password, $user->password);
    }
}