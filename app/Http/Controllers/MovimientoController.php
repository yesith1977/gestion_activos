<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Movimiento;
use App\Models\Oficina;
use App\Models\Registro;
use App\Models\activos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class MovimientoController extends Controller
{
    private function debeActualizarTipoActivo(Movimiento $tipoMovimiento): bool
    {
        $nombre = Str::upper(trim(Str::ascii($tipoMovimiento->movimiento)));
        $nombre = preg_replace('/\s*\/\s*/', '/', $nombre);

        return in_array($nombre, [
            'RECIBIDO',
            'ENVIADO',
            'ENTREGADO/ENVIADO',
            'ENVIADO/ENTREGADO',
            'TRASLADO/ENVIADO',
            'DE BAJA',
        ], true);
    }

    private function debeActualizarUbicacion(Movimiento $tipoMovimiento): bool
    {
        $nombre = Str::upper(trim(Str::ascii($tipoMovimiento->movimiento)));
        $nombre = preg_replace('/\s*\/\s*/', '/', $nombre);

        return in_array($nombre, [
            'ENTREGADO',
            'ENVIADO',
            'ENTREGADO/ENVIADO',
            'ENVIADO/ENTREGADO',
            'TRASLADO/ENVIADO',
        ], true);
    }

    private function usaDatosDeRecepcion(Movimiento $tipoMovimiento): bool
    {
        $nombre = Str::upper(trim(Str::ascii($tipoMovimiento->movimiento)));
        $nombre = preg_replace('/\s*\/\s*/', '/', $nombre);

        return in_array($nombre, [
            'RECIBIDO',
            'TRASLADO/ENVIADO',
            'ENTREGADO',
            'ENTREGADO/ENVIADO',
            'ENVIADO/ENTREGADO',
            'ENVIADO',
        ], true);
    }

    public function index()
    {
        $movimientos = Registro::with('tipoMovimiento')
            ->orderByDesc('fecha_movimiento')
            ->paginate(15);
        $ciudades = Ciudad::pluck('nombrec', 'idciu');
        $oficinas = Oficina::pluck('oficina', 'oidofi');

        return view(
            'movimientos.index',
            compact('movimientos', 'ciudades', 'oficinas')
        );
    }

    public function create()
    {
        $activos = activos::with(['tipo', 'ultimoMovimiento'])
            ->orderBy('rpm')
            ->get();
        $tiposMovimiento = Movimiento::orderBy('movimiento')
            ->get()
            ->reject(fn (Movimiento $tipo) =>
                Str::upper(trim($tipo->movimiento)) === 'INVENTARIO/INICIAL'
            );
        $ciudades = Ciudad::orderBy('nombrec')->get();
        $oficinas = Oficina::whereNotNull('idciu')
            ->orderBy('oficina')
            ->get();

        return view(
            'movimientos.create',
            compact('activos', 'tiposMovimiento', 'ciudades', 'oficinas')
        );
    }

    public function assetHistory(Request $request)
    {
        $validated = $request->validate([
            'activo_id' => 'required|exists:activos,idact',
        ]);

        $activo = activos::findOrFail($validated['activo_id']);
        $ciudades = Ciudad::pluck('nombrec', 'idciu');
        $oficinas = Oficina::pluck('oficina', 'oidofi');

        $registros = Registro::with('tipoMovimiento')
            ->where('rpm', $activo->rpm)
            ->orderByDesc('oidreg')
            ->get()
            ->map(function (Registro $registro) use ($ciudades, $oficinas) {
                return [
                    'fecha_movimiento' => $registro->fecha_movimiento,
                    'rpm' => $registro->rpm,
                    'movimiento' => $registro->tipoMovimiento?->movimiento ?? $registro->movimiento,
                    'ciudad' => $ciudades->get($registro->ciudad, $registro->ciudad ?? '—'),
                    'oficina' => $oficinas->get($registro->oficina, $registro->oficina ?? '—'),
                    'guia' => $registro->guia,
                ];
            });

        return response()->json([
            'registros' => $registros,
        ]);
    }

    public function store(Request $request)
    {
        $tipoMovimientoValidado = Movimiento::find($request->input('tipo_movimiento'));
        $reglas = [
            'activo_id' => 'required|exists:activos,idact',
            'tipo_movimiento' => 'required|exists:movimiento,idmov',
            'fecha_movimiento' => 'required|date',
            'observacion' => 'required|string|max:2000',
        ];

        if ($tipoMovimientoValidado && $this->debeActualizarUbicacion($tipoMovimientoValidado)) {
            $reglas['ciudad'] = 'required|exists:ciudades,idciu';
            $reglas['oficina'] = [
                'required',
                Rule::exists('oficinas', 'oidofi')
                    ->where('idciu', $request->input('ciudad')),
            ];
        }

        if ($tipoMovimientoValidado && $this->usaDatosDeRecepcion($tipoMovimientoValidado)) {
            $reglas['nombrere'] = 'required|string|max:255';
            $reglas['guia'] = 'required|string|regex:/^[0-9]+$/|max:255';
        }

        $mensajes = [
            'nombrere.required' => 'El nombre de quien recibe es obligatorio para este movimiento.',
            'guia.required' => 'La guía es obligatoria para este movimiento.',
            'guia.regex' => 'La guía debe contener solo números.',
        ];

        $validated = Validator::make($request->all(), $reglas, $mensajes)->validate();

        try {
            DB::transaction(function () use ($validated) {
                $activo = activos::query()
                    ->lockForUpdate()
                    ->findOrFail($validated['activo_id']);

                if (Str::upper(trim($activo->ultimoMovimiento?->movimiento ?? '')) === 'DE BAJA') {
                    throw ValidationException::withMessages([
                        'activo_id' => 'Este activo está dado de baja y no admite nuevos movimientos.',
                    ]);
                }

                $tipoMovimiento = Movimiento::findOrFail($validated['tipo_movimiento']);
                if (Str::upper(trim($tipoMovimiento->movimiento)) === 'INVENTARIO/INICIAL') {
                    throw ValidationException::withMessages([
                        'tipo_movimiento' => 'Este tipo de movimiento no puede seleccionarse manualmente.',
                    ]);
                }

                if ((string) $activo->ultimo_mov === (string) $tipoMovimiento->idmov) {
                    throw ValidationException::withMessages([
                        'tipo_movimiento' => "Este activo ya tiene registrado el movimiento {$tipoMovimiento->movimiento}.",
                    ]);
                }

                $fechaMovimiento = $validated['fecha_movimiento'];
                $actualizarUbicacion = $this->debeActualizarUbicacion($tipoMovimiento);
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
                    'nombrere' => $this->usaDatosDeRecepcion($tipoMovimiento) && isset($validated['nombrere'])
                        ? Str::upper($validated['nombrere'])
                        : null,
                    'guia' => $this->usaDatosDeRecepcion($tipoMovimiento) ? ($validated['guia'] ?? null) : null,
                    'observacion' => $validated['observacion'] ?? null,
                    'responsable' => auth()->user()->cedula,
                ]);

                if ($this->debeActualizarTipoActivo($tipoMovimiento)) {
                    $activo->fecha_ultimo_mov = $fechaMovimiento;
                    $activo->ultimo_mov = $tipoMovimiento->idmov;
                }

                if ($actualizarUbicacion) {
                    $activo->ciudad_actual = $ciudadRegistro;
                    $activo->oficina_actual = $oficinaRegistro;
                }

                if ($this->debeActualizarTipoActivo($tipoMovimiento)
                    || $this->debeActualizarUbicacion($tipoMovimiento)) {
                    $activo->save();
                }
            });
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('movimientos.create')
                ->withInput()
                ->with('error', 'Error al guardar el movimiento. Inténtelo nuevamente.');
        }

        return redirect()
            ->route('movimientos.create')
            ->with('success', 'Movimiento registrado correctamente');
    }
}
