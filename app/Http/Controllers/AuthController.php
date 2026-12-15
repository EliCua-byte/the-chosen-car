<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('login');
    }

    public function iniciarSesion(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => 'required|email|max:150',
            'password' => 'required|string|max:255',
        ]);

        $inicioSesion = Auth::attempt([
            'Correo' => $credenciales['email'],
            'password' => $credenciales['password'],
            'Estado' => 'activo',
            fn (Builder $usuarios) => $usuarios->whereHas(
                'rol', fn (Builder $roles) => $roles->whereIn('Nombre', ['vendedor', 'mecanico'])
            ),
        ]);

        if (! $inicioSesion) {
            throw ValidationException::withMessages([
                'email' => 'No pudimos iniciar sesión con esos datos.',
            ]);
        }

        $request->session()->regenerate();

        return to_route($request->user()->tieneRolActivo('vendedor') ? 'vehiculos.index' : 'inspecciones.index');
    }

    public function register(): Response
    {
        return $this->pendiente();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('catalogo.index');
    }
}
