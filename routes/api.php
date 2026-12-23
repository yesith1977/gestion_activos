<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\activos;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovimientoApiController;
use App\Http\Controllers\Api\ActivoController;

Route::middleware(['auth:sanctum', 'conexion.api'])->group(function () {

    Route::get('/activos', [ActivoController::class,'index']);
    Route::get('/activo/{id}', [ActivoController::class,'show']);
	Route::get('/activos-desktop', [ActivoController::class,'desktop']);

    //Route::post('/activo', [ActivoController::class,'store']);
	Route::post('/activo', [ActivoController::class, 'store'])
    ->middleware('role:Administrador|Inventario,sanctum');

	Route::put('/activo/{id}', [ActivoController::class, 'update'])
    ->middleware('role:Administrador|Inventario,sanctum');

    //Route::put('/activo/{id}', [ActivoController::class,'update']);

    //Route::delete('/activo/{id}', [ActivoController::class, 'destroy'])
    //->middleware('auth:sanctum');

});

/*
|--------------------------------------------------------------------------
| Login Android
|--------------------------------------------------------------------------
*/

//Route::get(
 //   '/activo/{id}/historial', [ActivoController::class, 'historial']
//);

Route::get('/activo/{id}/historial', [ActivoController::class, 'historial'])
    ->middleware(['auth:sanctum', 'conexion.api']);

Route::middleware('throttle:5,1')->post('/login', function (Request $request) {

    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {

        return response()->json([
            'success' => false,
            'message' => 'Usuario no encontrado'
        ], 401);
    }

    if (!Hash::check($request->password, $user->password)) {

        return response()->json([
            'success' => false,
            'message' => 'Contraseña incorrecta'
        ], 401);
    }
		$token = $user->createToken('android',['*'],now()->addDays(7))->plainTextToken;

    return response()->json([
        'success' => true,
        'id'      => $user->id,
        'nombre'  => $user->name,
        'email'   => $user->email,
        'token'   => $token
    ]);

});


/*
|--------------------------------------------------------------------------
| Rutas Protegidas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'conexion.api'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Activos
    |--------------------------------------------------------------------------
    */

	Route::get('/activos-desktop',
    [ActivoController::class, 'desktop']
);

    Route::get('/activos', function () {

        return activos::select(
                'idact',
                'rpm',
                'marca',
				'serial_sn',
				'responsable'
            )
            ->orderBy('idact', 'desc')
            ->limit(100)
            ->get();

    });


Route::get(
    '/activo/{id}',
    [ActivoController::class, 'show']
);

    Route::get('/buscar-activos/{texto}', function ($texto) {

        if (strlen($texto) < 3) {
            return response()->json([]);
        }

        return activos::select(
                'idact',
                'rpm',
                'marca',
                'serial_sn',
                'responsable',
                'estado',
                'ultimo_mov',
                'fecha_ultimo_mov'
            )
            ->where('rpm', 'ILIKE', "%{$texto}%")
            ->orWhere('marca', 'ILIKE', "%{$texto}%")
            ->orderBy('idact', 'desc')
            ->limit(50)
            ->get();

    });

    /*
    |--------------------------------------------------------------------------
    | Dashboard Principal
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard-principal', function () {

        $cpu = DB::table('activos')
            ->where('tipo_activo', 1)
            ->selectRaw("
                SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) activos,
                SUM(CASE WHEN estado <> 1 THEN 1 ELSE 0 END) inactivos
            ")
            ->first();

        $monitor = DB::table('activos')
            ->where('tipo_activo', 2)
            ->selectRaw("
                SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) activos,
                SUM(CASE WHEN estado <> 1 THEN 1 ELSE 0 END) inactivos
            ")
            ->first();

        $portatil = DB::table('activos')
            ->where('tipo_activo', 3)
            ->selectRaw("
                SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) activos,
                SUM(CASE WHEN estado <> 1 THEN 1 ELSE 0 END) inactivos
            ")
            ->first();

        $telefono = DB::table('activos')
            ->where('tipo_activo', 4)
            ->selectRaw("
                SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) activos,
                SUM(CASE WHEN estado <> 1 THEN 1 ELSE 0 END) inactivos
            ")
            ->first();

        return response()->json([
            'cpu'      => $cpu,
            'monitor'  => $monitor,
            'portatil' => $portatil,
            'telefono' => $telefono
        ]);

    });

    /*
    |--------------------------------------------------------------------------
    | Dashboard General
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $datos = DB::table('activos as a')
            ->join(
                'tipo_activo as t',
                'a.tipo_activo',
                '=',
                't.idtipo'
            )
            ->select(
                't.nombreti',
                DB::raw("
                    SUM(
                        CASE
                            WHEN a.estado = 1
                            THEN 1
                            ELSE 0
                        END
                    ) as activos
                "),
                DB::raw("
                    SUM(
                        CASE
                            WHEN a.estado <> 1
                            THEN 1
                            ELSE 0
                        END
                    ) as inactivos
                ")
            )
            ->groupBy('t.nombreti')
            ->get();

        return response()->json($datos);

    });

    /*
    |--------------------------------------------------------------------------
    | Movimientos
    |--------------------------------------------------------------------------
    */

    Route::get('/movimientos', [MovimientoApiController::class, 'index']);

    //Route::post('/movimientos', [MovimientoApiController::class, 'store']);
	Route::post('/movimientos', [MovimientoApiController::class, 'store'])
    ->middleware('role:Administrador|Inventario,sanctum');

    Route::get('/ciudades', [MovimientoApiController::class, 'ciudades']);

    Route::get('/oficinas/{idciu}', [MovimientoApiController::class, 'oficinasPorCiudad']);

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', function (Request $request) {

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada correctamente'
        ]);

    });

});
