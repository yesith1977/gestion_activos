<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UsuarioConexion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class UsuariosController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('name')->paginate(20);

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('usuarios.create', compact('roles'));
    }

    public function edit($id)
    {
        $usuario = User::findOrFail($id);

        $roles = Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $conexion = DB::getDefaultConnection();

        $usuario = User::findOrFail($id);

        $datos = $request->validate([
            'cedula' => [
                'required',
                'numeric',
                'digits_between:6,15',
                Rule::unique($conexion . '.users', 'cedula')
                    ->ignore($usuario->id),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                Rule::unique($conexion . '.users', 'email')
                    ->ignore($usuario->id),
            ],

            'rol' => [
                'required',
                'string',
                Rule::exists($conexion . '.roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $correoAnterior = $usuario->email;
        $correoNuevo = $datos['email'];

        if ($correoAnterior !== $correoNuevo) {

            // Evitar modificar una identidad con asignación central.
            $tieneAsignacion = UsuarioConexion::where(
                'email',
                $correoAnterior
            )->exists();

            // Evitar utilizar un correo asignado a otra conexión.
            $correoReservado = UsuarioConexion::where(
                'email',
                $correoNuevo
            )->exists();

            if ($tieneAsignacion || $correoReservado) {
                throw ValidationException::withMessages([
                    'email' => 'No se puede cambiar este correo porque tiene una asignación de base de datos. Contacte con el administrador del sistema.',
                ]);
            }
        }

        DB::connection($conexion)->transaction(function () use (
            $usuario,
            $datos
        ) {
            $usuario->cedula = $datos['cedula'];
            $usuario->name = $datos['name'];
            $usuario->email = $datos['email'];

            $usuario->save();

            $usuario->syncRoles([
                $datos['rol']
            ]);
        });

        return redirect('/usuarios')->with(
            'success',
            'Usuario actualizado correctamente'
        );
    }

    public function store(Request $request)
    {
        $conexion = DB::getDefaultConnection();

        $datos = $request->validate([
            'cedula' => [
                'required',
                'numeric',
                'digits_between:6,15',
                Rule::unique($conexion . '.users', 'cedula'),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                Rule::unique($conexion . '.users', 'email'),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'rol' => [
                'required',
                'string',
                Rule::exists($conexion . '.roles', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        // Evitar crear una identidad cuyo correo ya está asignado.
        if (
            UsuarioConexion::where('email', $datos['email'])->exists()
        ) {
            throw ValidationException::withMessages([
                'email' => 'Este correo ya tiene una asignación de base de datos.',
            ]);
        }

        DB::connection($conexion)->transaction(function () use ($datos) {

            $user = User::create([
                'cedula' => $datos['cedula'],
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => Hash::make($datos['password']),
            ]);

            $user->assignRole($datos['rol']);
        });

        return redirect('/usuarios')->with(
            'success',
            'Usuario creado correctamente'
        );
    }
}
