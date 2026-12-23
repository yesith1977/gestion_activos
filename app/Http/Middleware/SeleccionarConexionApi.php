<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Models\UsuarioConexion;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class SeleccionarConexionApi
{
    public function handle(Request $request, Closure $next): Response
    {
        // Usuario autenticado por Sanctum.
        $usuarioCentral = $request->user();

        if (!$usuarioCentral) {
            return response()->json([
                'message' => 'No autenticado.'
            ], 401);
        }

        $id = $usuarioCentral->id;
        $email = $usuarioCentral->email;

        if (
            !is_numeric($id) ||
            !is_string($email) ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            abort(403, 'Identidad no válida.');
        }

        // Consultar la asignación desde PostgreSQL principal.
        $asignacion = UsuarioConexion::on('pgsql')
            ->where('email', $email)
            ->first();

        $conexion = $asignacion?->conexion ?? 'pgsql';

        if (!in_array($conexion, ['pgsql', 'pgsql_secundaria'], true)) {
            abort(403, 'Conexión no autorizada.');
        }

        // Recuperar al usuario desde la base asignada.
        $usuarioAsignado = User::on($conexion)
            ->where('id', $id)
            ->where('email', $email)
            ->first();

        if (!$usuarioAsignado) {
            abort(403, 'Usuario no encontrado en la base asignada.');
        }

        // Conservar el token original de Sanctum.
        $token = $usuarioCentral->currentAccessToken();

        if ($token) {
            $usuarioAsignado->withAccessToken($token);
        }

        // Seleccionar la conexión para los modelos y consultas.
        DB::setDefaultConnection($conexion);

        // Separar la caché de permisos de Spatie.
        config([
            'permission.cache.key' => 'spatie.permission.cache.' . $conexion,
        ]);

        app(PermissionRegistrar::class)->initializeCache();

        // Sustituir el usuario autenticado en la petición.
        Auth::guard('sanctum')->setUser($usuarioAsignado);

        $request->setUserResolver(
            fn () => $usuarioAsignado
        );

        return $next($request);
    }
}
