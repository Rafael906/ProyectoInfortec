<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Redirect;

class AsignarRolUsuarioController extends Controller
{
    // Listar todos los usuarios con sus roles
    public function index(Request $request): View
    {
        $users = User::with('roles')->paginate();

        return view('asignar_rol_usuario.index', compact('users'))
            ->with('i', ($request->input('page', 1) - 1) * $users->perPage());
    }

    // Formulario para asignar rol a un usuario
    public function create(): View
    {
        $users = User::all();
        $roles = Role::all();

        return view('asignar_rol_usuario.create', compact('users', 'roles'));
    }

    // Guardar la asignación (escribe en model_has_roles de Spatie)
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $role = Role::findOrFail($request->role_id);

        // syncWithoutDetaching agrega sin eliminar los roles ya existentes
        $user->assignRole($role);

        return Redirect::route('asignar-rol-usuario.index')
            ->with('success', 'Rol asignado correctamente.');
    }

    // Ver los roles de un usuario específico
    public function show($id): View
    {
        $user = User::with('roles')->findOrFail($id);

        return view('asignar_rol_usuario.show', compact('user'));
    }

    // Formulario para editar/cambiar roles de un usuario
    public function edit($id): View
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::all();

        return view('asignar_rol_usuario.edit', compact('user', 'roles'));
    }

    // Actualizar roles (reemplaza todos los roles del usuario)
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user = User::findOrFail($id);
        $roles = Role::whereIn('id', $request->roles)->pluck('name');

        // syncRoles reemplaza los roles actuales por los seleccionados
        $user->syncRoles($roles);

        return Redirect::route('asignar-rol-usuario.index')
            ->with('success', 'Roles actualizados correctamente.');
    }

    // Quitar TODOS los roles de un usuario
    public function destroy($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $user->syncRoles([]); // Deja la tabla model_has_roles sin registros para este user

        return Redirect::route('asignar-rol-usuario.index')
            ->with('success', 'Roles eliminados del usuario.');
    }
}