<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\activos;
use App\Models\Movimiento;
use App\Models\Registro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class MovimientoApiController extends Controller
{
    private function nombreNormalizado(Movimiento $tipo): string
    {
        return Str::upper(trim((string) $tipo->movimiento));
    }

    private function debeActualizarTipoActivo(Movimiento $tipo): bool
    {
        return in_array($this->nombreNormalizado($tipo), [
            'RECIBIDO',
            'ENTREGADO/ENVIADO',
            'DE BAJA',
        ], true);
    }

    private function debeActualizarUbicacion(Movimiento $tipo): bool
    {
        return $this->nombreNormalizado($tipo) === 'ENTREGADO/ENVIADO';
    }

    private function usaDatosDeRecepcion(Movimiento $tipo): bool
    {
        return in_array($this->nombreNormalizado($tipo), [
            'RECIBIDO',
            'ENTREGADO/ENVIADO',
        ], true);
    }

    private function esMovimientoDeBaja(Movimiento $tipo): bool
    {
        return $this->nombreNormalizado($tipo) === 'DE BAJA';
    }

    public function index()
    {
        return DB::table('movimiento')
            ->select('idmov', 'movimiento')
            ->orderBy('idmov')
            ->get();
    }

    public function ciudades()
    {
        return DB::table('ciudades')
            ->select('idciu', 'sigla', 'nombrec')
            ->orderBy('nombrec')
            ->get();
    }

    public function oficinasPorCiudad($idciu)
    {
        return DB::table('oficinas')
            ->select('oidofi', 'oficina', 'sigla', 'direccion', 'idciu')
            ->where('idciu', $idciu)
            ->orderBy('oficina')
            ->get();
    }

    public function store(Request $request)
    {
        $tipoMovimientoValidado = Movimiento::find(
            $request->input('tipo_movimiento')
        );

        $reglas = [
            'activo_id' => 'required|exists:activos,idact',
            'tipo_movimiento' => 'required|exists:movimiento,idmov',
            'fecha_movimiento' => 'required|date',
            'observacion' => 'required|string|max:2000',
        ];

        if (
            $tipoMovimientoValidado
            && $this->debeActualizarUbicacion($tipoMovimientoValidado)
        ) {
            $reglas['ciudad'] = 'required|exists:ciudades,idciu';
            $reglas['oficina'] = [
                'required',
                Rule::exists('oficinas', 'oidofi')
                    ->where('idciu', $request->input('ciudad')),
            ];
        }

        if (
            $tipoMovimientoValidado
            && $this->usaDatosDeRecepcion($tipoMovimientoValidado)
        ) {
            $reglas['nombrere'] = 'required|string|max:255';
            $reglas['guia'] = 'required|string|regex:/^[0-9]+$/|max:255';
        }

        $mensajes = [
            'nombrere.required' =>
                'El nombre de quien recibe es obligatorio para este movimiento.',
            'guia.required' =>
                'La guía es obligatoria para este movimiento.',
            'guia.regex' =>
                'La guía debe contener solo números.',
        ];

        $validated = Validator::make(
            $request->all(),
            $reglas,
            $mensajes
        )->validate();

        $usuario = $request->user();

        if (!$usuario) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado.',
            ], 401);
        }

        try {
            DB::transaction(function () use ($validated, $usuario) {
                $activo = activos::query()
                    ->lockForUpdate()
                    ->findOrFail($validated['activo_id']);

                if (
                    $this->nombreNormalizado(
                        $activo->ultimoMovimiento ?? new Movimiento()
                    ) === 'DE BAJA'
                ) {
                    throw ValidationException::withMessages([
                        'activo_id' =>
                            'Este activo está dado de baja y no admite nuevos movimientos.',
                    ]);
                }

                $tipoMovimiento = Movimiento::findOrFail(
                    $validated['tipo_movimiento']
                );

                $nombreTipo = $this->nombreNormalizado($tipoMovimiento);

                if ($nombreTipo === 'INVENTARIO/INICIAL') {
                    throw ValidationException::withMessages([
                        'tipo_movimiento' =>
                            'Este tipo de movimiento no puede seleccionarse manualmente.',
                    ]);
                }

                if (
                    (string) $activo->ultimo_mov
                    === (string) $tipoMovimiento->idmov
                ) {
                    throw ValidationException::withMessages([
                        'tipo_movimiento' =>
                            "Este activo ya tiene registrado el movimiento "
                            . $tipoMovimiento->movimiento . '.',
                    ]);
                }

                $fechaMovimiento = $validated['fecha_movimiento'];
                $actualizarUbicacion =
                    $this->debeActualizarUbicacion($tipoMovimiento);

                $ciudadRegistro = $activo->ciudad_actual;
                $oficinaRegistro = $activo->oficina_actual;

                if ($actualizarUbicacion) {
                    $ciudadRegistro = $validated['ciudad'];
                    $oficinaRegistro = $validated['oficina'];
                }

                Registro::create([
                    'rpm' => $activo->rpm,
                    'movimiento' => $tipoMovimiento->idmov,
                    'fecha_movimiento' => $fechaMovimiento,
                    'fecha_actual' => now('America/Bogota')->format('Y-m-d H:i:s'),
                    'ciudad' => $ciudadRegistro,
                    'oficina' => $oficinaRegistro,
                    'nombrere' => $this->usaDatosDeRecepcion($tipoMovimiento)
                        ? Str::upper($validated['nombrere'])
                        : null,
                    'guia' => $this->usaDatosDeRecepcion($tipoMovimiento)
                        ? $validated['guia']
                        : null,
                    'observacion' => $validated['observacion'],
                    'responsable' => $usuario->cedula,
                ]);

                if ($this->debeActualizarTipoActivo($tipoMovimiento)) {
                    $activo->fecha_ultimo_mov = $fechaMovimiento;
                    $activo->ultimo_mov = $tipoMovimiento->idmov;
                }

                if ($this->esMovimientoDeBaja($tipoMovimiento)) {
                    $activo->estado = 0;
                }

                if (
                    $this->debeActualizarTipoActivo($tipoMovimiento)
                    || $actualizarUbicacion
                ) {
                    $activo->save();
                }
            });
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el movimiento.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Movimiento registrado correctamente.',
        ]);
    }
}
