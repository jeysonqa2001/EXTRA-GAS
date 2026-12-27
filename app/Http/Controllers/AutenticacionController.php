<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AutenticacionController extends Controller
{
    public function mostrarLogin()
    {
        return view('autenticacion.login');
    }

    public function iniciarSesion(Request $solicitud)
    {
        $datos = $solicitud->validate([
            'correo'     => ['required', 'email'],
            'contrasena' => ['required'],
        ], [
            'correo.required'     => 'El correo es obligatorio.',
            'correo.email'        => 'Ingresa un correo válido.',
            'contrasena.required' => 'La contraseña es obligatoria.',
        ]);

        $credenciales = [
            'email'    => $datos['correo'],
            'password' => $datos['contrasena'],
            'activo'   => 1,
        ];

        if (Auth::attempt($credenciales, $solicitud->boolean('recordarme'))) {
            $solicitud->session()->regenerate();
            return redirect()->intended(route('panel.inicio'));
        }

        return back()
            ->withErrors(['correo' => 'Correo o contraseña incorrectos.'])
            ->onlyInput('correo');
    }

    public function cerrarSesion(Request $solicitud)
    {
        Auth::logout();
        $solicitud->session()->invalidate();
        $solicitud->session()->regenerateToken();

        return redirect()->route('login');
    }
}