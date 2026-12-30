<?php

namespace App\Http\Controllers\Administrador;

use App\Http\Controllers\Controller;
use App\Http\Requests\Administrador\GuardarUsuarioRequest;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function listar()
    {
        $usuarios = Usuario::with('roles')->orderBy('codigo')->paginate(10);

        return view('administrador.usuarios.listar', compact('usuarios'));
    }

    public function crear()
    {
        $roles = Rol::orderBy('nombre')->get();
        $codigoSiguiente = Usuario::siguienteCodigo();

        return view('administrador.usuarios.crear', compact('roles', 'codigoSiguiente'));
    }

    public function guardar(GuardarUsuarioRequest $solicitud): RedirectResponse
    {
        $datos = $solicitud->validated();

        $usuario = DB::transaction(function () use ($datos) {
            $usuario = Usuario::create([
                'codigo' => Usuario::siguienteCodigo(true),
                'nombre' => $datos['nombre'],
                'usuario' => $datos['usuario'],
                'email' => $datos['email'],
                'password_hash' => Hash::make($datos['contrasena']),
                'activo' => true,
            ]);

            $usuario->roles()->sync($datos['roles']);

            return $usuario;
        });

        return redirect()
            ->route('administrador.usuarios.listar')
            ->with('exito', "Usuario {$usuario->codigo} creado correctamente.");
    }

    public function editar(Usuario $usuario)
    {
        $roles = Rol::orderBy('nombre')->get();
        $rolesDelUsuario = $usuario->roles->pluck('id')->all();

        return view('administrador.usuarios.editar', compact('usuario', 'roles', 'rolesDelUsuario'));
    }

    public function actualizar(GuardarUsuarioRequest $solicitud, Usuario $usuario): RedirectResponse
    {
        $datos = $solicitud->validated();

        if ($usuario->id === auth()->id()) {
            $idAdministrador = Rol::where('nombre', 'ADMINISTRADOR')->value('id');
            $rolesEnviados = array_map('intval', $datos['roles']);

            if (! in_array($idAdministrador, $rolesEnviados, true)) {
                return back()
                    ->withInput()
                    ->withErrors(['roles' => 'No puedes quitarte el rol ADMINISTRADOR a ti mismo.']);
            }
        }

        $usuario->nombre = $datos['nombre'];
        $usuario->usuario = $datos['usuario'];
        $usuario->email = $datos['email'];
        $usuario->save();

        $usuario->roles()->sync($datos['roles']);

        return redirect()
            ->route('administrador.usuarios.listar')
            ->with('exito', 'Usuario actualizado correctamente.');
    }

    public function cambiarEstado(Usuario $usuario): RedirectResponse
    {
        if ($usuario->id === auth()->id()) {
            return back()->withErrors(['estado' => 'No puedes deshabilitar tu propio usuario.']);
        }

        $usuario->activo = ! $usuario->activo;
        $usuario->save();

        $mensaje = $usuario->activo ? 'Usuario habilitado.' : 'Usuario deshabilitado.';

        return back()->with('exito', $mensaje);
    }

    public function formularioRestablecer(Usuario $usuario)
    {
        return view('administrador.usuarios.restablecer', compact('usuario'));
    }

    public function restablecerContrasena(Request $solicitud, Usuario $usuario): RedirectResponse
    {
        $datos = $solicitud->validate([
            'contrasena' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'contrasena.required' => 'La nueva contraseña es obligatoria.',
            'contrasena.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasena.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario->password_hash = Hash::make($datos['contrasena']);
        $usuario->save();

        return redirect()
            ->route('administrador.usuarios.listar')
            ->with('exito', "Contraseña de {$usuario->nombre} restablecida correctamente.");
    }
}