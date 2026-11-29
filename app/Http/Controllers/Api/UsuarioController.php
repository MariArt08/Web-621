<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Usuarios\StoreUsuarioRequest;
use App\Http\Requests\Usuarios\UpdateUsuarioRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $usuarios = User::with('roles')
            ->when($request->rol, fn($q) => $q->role($request->rol))
            ->when($request->buscar, fn($q) => $q->where('name', 'ilike', "%{$request->buscar}%")
                                                 ->orWhere('email', 'ilike', "%{$request->buscar}%"))
            ->paginate(15);

        return response()->json($usuarios);
    }

    public function show($id)
    {
        $usuario = User::with('roles', 'permissions')->findOrFail($id);
        return response()->json($usuario);
    }

    public function store(StoreUsuarioRequest $request)
    {
        $usuario = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $usuario->assignRole($request->rol);

        return response()->json([
            'mensaje' => 'Usuario creado correctamente',
            'usuario' => $usuario->load('roles'),
        ], 201);
    }

    public function update(UpdateUsuarioRequest $request, $id)
    {
        $usuario = User::findOrFail($id);
        $usuario->update($request->only(['name', 'email']));

        return response()->json([
            'mensaje' => 'Usuario actualizado correctamente',
            'usuario' => $usuario->load('roles'),
        ]);
    }

    public function cambiarRol(Request $request, $id)
    {
        if (!$request->user()->hasRole('admin')) {
            return response()->json(['mensaje' => 'No autorizado'], 403);
        }

        $request->validate([
            'rol' => ['required', 'string', 'in:admin,supervisor,tecnico,consulta'],
        ]);

        $usuario = User::findOrFail($id);
        $usuario->syncRoles([$request->rol]);

        return response()->json([
            'mensaje' => 'Rol actualizado correctamente',
            'usuario' => $usuario->load('roles'),
        ]);
    }

    public function destroy(Request $request, $id)
    {
        if (!$request->user()->hasRole('admin')) {
            return response()->json(['mensaje' => 'No autorizado'], 403);
        }

        $usuario = User::findOrFail($id);

        if ($usuario->id === $request->user()->id) {
            return response()->json(['mensaje' => 'No puede eliminarse a sí mismo'], 422);
        }

        $usuario->delete();

        return response()->json(['mensaje' => 'Usuario eliminado correctamente']);
    }
}