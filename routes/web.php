<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivosController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\CiudadController;
use App\Http\Controllers\OficinaController;
use App\Http\Controllers\MovimientoController;

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Prueba de correo
|--------------------------------------------------------------------------
|
| Deshabilitada por seguridad en producción.
| No debe estar disponible públicamente.
|
*/

// Route::get('/test-correo', function () {
//     Mail::raw('Prueba desde MOV', function ($message) {
//         $message->to('tu_correo@gmail.com')
//                 ->subject('Prueba Laravel');
//     });
//
//     return 'Correo enviado';
// });


/*
|--------------------------------------------------------------------------
| Recuperación de contraseña
|--------------------------------------------------------------------------
*/

Route::get(
    '/forgot-password',
    [ForgotPasswordController::class, 'create']
)
    ->middleware('guest')
    ->name('password.request');

Route::post(
    '/forgot-password',
    [ForgotPasswordController::class, 'store']
)
    ->middleware('guest')
    ->name('password.email');

Route::get(
    '/reset-password/{token}',
    [ResetPasswordController::class, 'create']
)
    ->middleware('guest')
    ->name('password.reset');

Route::post(
    '/reset-password',
    [ResetPasswordController::class, 'store']
)
    ->middleware('guest')
    ->name('reset.password.store');


/*
|--------------------------------------------------------------------------
| Ruta principal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});


/*
|--------------------------------------------------------------------------
| Páginas públicas
|--------------------------------------------------------------------------
*/

Route::get('/inicio', function () {
    return view('inicio');
});


/*
|--------------------------------------------------------------------------
| Prueba API
|--------------------------------------------------------------------------
*/

Route::get('/api/test', function () {

    return response()->json([
        'estado' => 'ok',
        'mensaje' => 'API funcionando'
    ]);

});


/*
|--------------------------------------------------------------------------
| Rutas protegidas por autenticación
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Activos
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/activos',
        [ActivosController::class, 'index']
    )->name('activos.index');

    Route::get(
        '/activos/create',
        [ActivosController::class, 'create']
    )->name('activos.create');

    Route::post(
        '/activos',
        [ActivosController::class, 'store']
    )->name('activos.store');

    Route::get(
        '/activos/verificar-rpm',
        [ActivosController::class, 'checkRpm']
    )->name('activos.check-rpm');

    Route::get(
        '/activos/{id}',
        [ActivosController::class, 'show']
    )->name('activos.show');

    Route::get(
        '/activos/{id}/edit',
        [ActivosController::class, 'edit']
    )->name('activos.edit');

    Route::put(
        '/activos/{id}',
        [ActivosController::class, 'update']
    )->name('activos.update');

    Route::get(
        '/activos/{id}/historial',
        [ActivosController::class, 'historial']
    )->name('activos.historial');


    /*
    |--------------------------------------------------------------------------
    | Movimientos
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/movimientos',
        [MovimientoController::class, 'index']
    )->name('movimientos.index');

    Route::get(
        '/movimientos/create',
        [MovimientoController::class, 'create']
    )->name('movimientos.create');

    Route::get(
        '/movimientos/historial-activo',
        [MovimientoController::class, 'assetHistory']
    )->name('movimientos.asset-history');

    Route::post(
        '/movimientos',
        [MovimientoController::class, 'store']
    )->name('movimientos.store');


    /*
    |--------------------------------------------------------------------------
    | Usuarios y Roles
    | SOLO ADMINISTRADOR
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:Administrador'])->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Usuarios
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/usuarios',
            [UsuariosController::class, 'index']
        )->name('usuarios.index');

        Route::get(
            '/usuarios/create',
            [UsuariosController::class, 'create']
        )->name('usuarios.create');

        Route::post(
            '/usuarios',
            [UsuariosController::class, 'store']
        )->name('usuarios.store');

        Route::get(
            '/usuarios/{id}/edit',
            [UsuariosController::class, 'edit']
        );

        Route::put(
            '/usuarios/{id}',
            [UsuariosController::class, 'update']
        );


        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/roles',
            [RolesController::class, 'index']
        );

        Route::get(
            '/roles/create',
            [RolesController::class, 'create']
        );

        Route::post(
            '/roles',
            [RolesController::class, 'store']
        );

    });


    /*
    |--------------------------------------------------------------------------
    | Ciudades
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'ciudades',
        CiudadController::class
    );


    /*
    |--------------------------------------------------------------------------
    | Oficinas
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'oficinas',
        OficinaController::class
    );


    /*
    |--------------------------------------------------------------------------
    | Perfil
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

});


    /*
    |--------------------------------------------------------------------------
    | Autenticación
    |--------------------------------------------------------------------------
    */

     require __DIR__.'/auth.php';
