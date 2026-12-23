<?php

namespace App\Http\Middleware;

use App\Models\UsuarioConexion;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Spatie\Permission\PermissionRegistrar;

class SeleccionarConexionUsuario
{
    public function handle(Request $request, Closure $next): Response
    {
        $conexion = 'pgsql';

        // Seleccionar la conexión durante el login.
        if ($request->isMethod('post') && $request->is('login')) {

            $email = $request->input('email');

            if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

                $asignacion = UsuarioConexion::where('email', $email)->first();

                $conexion = $asignacion?->conexion ?? 'pgsql';
            }

        } elseif ($request->hasSession()) {

            $session = $request->session();

            // Obtener el ID guardado por Laravel sin recuperar aún el usuario.
            $claveLogin = Auth::guard('web')->getName();
            $idLogin = $session->get($claveLogin);

            if ($idLogin !== null) {

                $id = $session->get('mov_usuario_id');
                $email = $session->get('mov_usuario_email');
                $conexionSesion = $session->get('mov_conexion');

                // Comprobar que la sesión contiene una identidad válida.
                if (
                    !is_scalar($idLogin) ||
                    !is_scalar($id) ||
                    !is_string($email) ||
                    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                    !in_array($conexionSesion, ['pgsql', 'pgsql_secundaria'], true) ||
                    (string) $idLogin !== (string) $id
                ) {
                    return $this->invalidarSesion($request);
                }

                // Consultar la asignación central.
                $asignacion = UsuarioConexion::where('email', $email)->first();

                $conexionEsperada = $asignacion?->conexion ?? 'pgsql';

                if (
                    !in_array($conexionEsperada, ['pgsql', 'pgsql_secundaria'], true) ||
                    $conexionSesion !== $conexionEsperada
                ) {
                    return $this->invalidarSesion($request);
                }

                // Verificar la identidad en la base correspondiente.
                $usuarioValido = DB::connection($conexionEsperada)
                    ->table('users')
                    ->where('id', $id)
                    ->where('email', $email)
                    ->exists();

                if (!$usuarioValido) {
                    return $this->invalidarSesion($request);
                }

                $conexion = $conexionEsperada;
            }
        }

        if (!in_array($conexion, ['pgsql', 'pgsql_secundaria'], true)) {
            abort(403, 'Conexión no autorizada.');
        }

        DB::setDefaultConnection($conexion);
	// Separar la caché de permisos por conexión PostgreSQL.
	config(['permission.cache.key' => 'spatie.permission.cache.' . $conexion,]);

	// Reinicializar Spatie con el contexto correspondiente.
	app(PermissionRegistrar::class)->initializeCache();

        return $next($request);
    }

    private function invalidarSesion(Request $request): Response
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
