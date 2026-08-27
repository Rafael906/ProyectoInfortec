<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Valida las credenciales de correo y contraseña
        $request->authenticate();

        // 2. Obtenemos al usuario que intenta ingresar
        $usuario = $request->user();

        // 3. Verificamos si NO tiene roles asignados en el sistema
        if ($usuario->roles->isEmpty()) {
            
            // Cerramos la sesión inmediatamente por seguridad
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Lo regresamos a la vista de login con un mensaje de error claro
            return back()->withErrors([
                'email' => 'Tu cuenta no tiene un rol asignado. Por favor, contacta al administrador.',
            ]);
        }

        // 4. Si tiene al menos un rol, regeneramos la sesión y lo dejamos pasar
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}