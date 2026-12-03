<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\Cancha;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('cancha')->orderBy('name')->paginate(10);

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create', [
            'usuario' => new User(),
            'canchas' => Cancha::orderBy('nombre')->get(),
        ]);
    }

    public function store(UsuarioRequest $request)
    {
        User::create($request->validated());

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario registrado.');
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', [
            'usuario' => $usuario,
            'canchas' => Cancha::orderBy('nombre')->get(),
        ]);
    }

    public function update(UsuarioRequest $request, User $usuario)
    {
        $datos = $request->validated();

        if ($usuario->is($request->user()) && $datos['rol'] !== $usuario->rol) {
            return back()->withInput()
                ->withErrors(['rol' => 'No puedes cambiar tu propio rol.']);
        }

        // Contraseña vacía: se conserva la actual
        if (blank($datos['password'] ?? null)) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario actualizado.');
    }

    public function destroy(Request $request, User $usuario)
    {
        if ($usuario->is($request->user())) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        if ($usuario->alquileres()->exists()) {
            return back()->with('error',
                'No se puede eliminar: el usuario registró alquileres.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario eliminado.');
    }
}
