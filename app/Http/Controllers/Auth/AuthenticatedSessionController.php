<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\UsuarioConexion;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $request->session()->regenerate();

    $email = $request->user()->email;

    $asignacion = UsuarioConexion::where('email', $email)->first();

    $conexion = $asignacion?->conexion ?? 'pgsql';

    if (! in_array($conexion, ['pgsql', 'pgsql_secundaria'], true)) {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        abort(403, 'Conexión no autorizada.');
    }

    //$request->session()->put('mov_conexion', $conexion);
    $request->session()->put([
    'mov_conexion' => $conexion,
    'mov_usuario_id' => $request->user()->id,
    'mov_usuario_email' => $request->user()->email,
	]);

    return redirect()->intended(route('dashboard', absolute: false));
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
