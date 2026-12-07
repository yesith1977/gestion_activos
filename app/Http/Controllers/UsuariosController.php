<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;

class UsuariosController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('name')
            ->paginate(20);

        return view(
            'usuarios.index',
            compact('usuarios')
        );
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view(
            'usuarios.create',
            compact('roles')
        );
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);

        $roles = Role::orderBy('name')->get();

        return view(
            'usuarios.edit',
            compact(
                'usuario',
                'roles'
            )
        );
    }

public function update(Request $request, $id)
{
    $usuario = User::findOrFail($id);

    $request->validate([

        'cedula' => [
            'required',
            'numeric',
            Rule::unique('users','cedula')
                ->ignore($usuario->id)
        ],

        'name' => 'required|string|max:100',

        'email' => [
            'required',
            'email',
            Rule::unique('users','email')
                ->ignore($usuario->id)
        ],

        'rol' => 'required'
    ]);

    $usuario->cedula = $request->cedula;
    $usuario->name = $request->name;
    $usuario->email = $request->email;

    $usuario->save();

    $usuario->syncRoles([
        $request->rol
    ]);

    return redirect('/usuarios')
        ->with(
            'success',
            'Usuario actualizado correctamente'
        );
}

public function store(Request $request)
{
    $request->validate([

        'cedula' => 'required|numeric|digits_between:6,15|unique:users,cedula',

        'name' => 'required|string|max:100',

        'email' => 'required|email|unique:users,email',

        'password' => 'required|min:8',

        'rol' => 'required'

    ]);

    $user = User::create([

        'cedula' => $request->cedula,

        'name' => $request->name,

        'email' => $request->email,

        'password' => Hash::make(
            $request->password
        )

    ]);

    $user->assignRole($request->rol);

    return redirect('/usuarios')
        ->with(
            'success',
            'Usuario creado correctamente'
        );
}
}
