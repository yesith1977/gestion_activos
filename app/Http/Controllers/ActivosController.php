<?php

namespace App\Http\Controllers;

use App\Models\activos;
use App\Models\Ciudad;
use App\Models\Movimiento;
use App\Models\Oficina;
use App\Models\Registro;
use App\Models\TipoActivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ActivosController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $activos = activos::with(['tipo', 'usuario', 'ultimoMovimiento'])

            ->when($buscar, function ($query) use ($buscar) {

                $query->where('rpm', 'ILIKE', "%{$buscar}%")
                    ->orWhere('serial_sn', 'ILIKE', "%{$buscar}%")
                    ->orWhere('responsable', 'ILIKE', "%{$buscar}%")
                    ->orWhere('marca', 'ILIKE', "%{$buscar}%");
            })

            ->orderBy('idact', 'desc')
            ->paginate(12);

        return view('activos.index', compact('activos'));
    }

    public function show($id)
    {
        $activo = activos::with('tipo')->findOrFail($id);
        $registros = Registro::with('tipoMovimiento')
            ->where('rpm', $activo->rpm)
            ->orderByDesc('fecha_movimiento')
            ->orderByDesc('oidreg')
            ->get();
        $responsables = DB::table('users')
            ->whereIn('cedula', $registros->pluck('responsable')->filter()->unique())
            ->pluck('name', 'cedula');
        $ciudades = Ciudad::pluck('nombrec', 'idciu');
        $oficinas = Oficina::pluck('oficina', 'oidofi');
        $nombreTipo = Str::lower(Str::ascii($activo->tipo?->nombreti ?? ''));
        $mostrarDetallesTecnicos = $nombreTipo === 'cpu'
            || Str::contains($nombreTipo, 'portatil');

        return view(
            'activos.show',
            compact('activo', 'mostrarDetallesTecnicos', 'registros', 'ciudades', 'oficinas', 'responsables')
        );
    }

    public function edit($id)
    {
        $activo = activos::findOrFail($id);

        if ($activo->estaDadoDeBaja()) {
            return redirect()
                ->route('activos.index')
                ->with('error', 'No se puede editar un activo dado de baja.');
        }

        $tipos = TipoActivo::orderBy('nombreti')
            ->get();

        return view(
            'activos.edit',
            compact('activo', 'tipos')
        );
    }

    public function update(Request $request, $id)
    {
        $activo = activos::findOrFail($id);

        if ($activo->estaDadoDeBaja()) {
            return redirect()
                ->route('activos.index')
                ->with('error', 'No se puede editar un activo dado de baja.');
        }

        $activo->serial_sn = $request->input('serial_sn') === null
            ? null
            : Str::upper($request->input('serial_sn'));
        $activo->marca = $request->input('marca') === null
            ? null
            : Str::upper($request->input('marca'));
        $modelo = $request->input('modelo', $activo->modelo);
        $activo->modelo = $modelo === null ? null : Str::upper($modelo);
        $activo->responsable = auth()->user()->cedula;
        $activo->tipo_activo = $request->tipo_activo;
        $activo->procesador = $request->input('procesador', $activo->procesador);
        $activo->velocidad = $request->input('velocidad', $activo->velocidad);
        $activo->ram = $request->input('ram', $activo->ram);
        $activo->capacidad = $request->input('capacidad', $activo->capacidad);
        $activo->tama_disco = $request->input('tama_disco', $activo->tama_disco);
        $activo->tipo_disco = $request->input('tipo_disco', $activo->tipo_disco);
        $activo->sis_operativo = $request->input('sis_operativo', $activo->sis_operativo);
        $activo->otros_programas = $request->input('otros_programas', $activo->otros_programas);

        $activo->save();

        return redirect('/activos')
            ->with(
                'success',
                'Activo actualizado'
            );
    }

    public function historial($id)
    {
        $activo = activos::findOrFail($id);

        return view(
            'activos.historial',
            compact('activo')
        );
    }

    public function create()
    {
        $tipos = TipoActivo::orderBy('nombreti')
            ->get();
        $ciudades = Ciudad::orderBy('nombrec')->get();
        $oficinas = Oficina::whereNotNull('idciu')
            ->orderBy('oficina')
            ->get();

        return view(
            'activos.create',
            compact('tipos', 'ciudades', 'oficinas')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rpm' => 'required|string|unique:activos,rpm',
            'ciudad' => 'required|exists:ciudades,idciu',
            'oficina' => [
                'required',
                Rule::exists('oficinas', 'oidofi')
                    ->where('idciu', $request->input('ciudad')),
            ],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $activo = new activos;

            $activo->rpm = $validated['rpm'];
            $activo->serial_sn = $request->input('serial_sn') === null
                ? null
                : Str::upper($request->input('serial_sn'));
            $activo->marca = $request->input('marca') === null
                ? null
                : Str::upper($request->input('marca'));
            $activo->modelo = $request->input('modelo') === null
                ? null
                : Str::upper($request->input('modelo'));
            $activo->responsable = auth()->user()->cedula;
            $activo->tipo_activo = $request->tipo_activo;
            $activo->procesador = $request->input('procesador');
            $activo->velocidad = $request->input('velocidad');
            $activo->ram = $request->input('ram');
            $activo->capacidad = $request->input('capacidad');
            $activo->tama_disco = $request->input('tama_disco');
            $activo->tipo_disco = $request->input('tipo_disco');
            $activo->sis_operativo = $request->input('sis_operativo');
            $activo->otros_programas = $request->input('otros_programas');
            $activo->ciudad_actual = $validated['ciudad'];
            $activo->oficina_actual = $validated['oficina'];
            $activo->estado = 1;

            $tipoMovimiento = Movimiento::where('movimiento', 'INVENTARIO/INICIAL')
                ->firstOrFail();
            $fechaMovimiento = now()->toDateString();
            $activo->fecha_ultimo_mov = $fechaMovimiento;
            $activo->ultimo_mov = $tipoMovimiento->idmov;
            $activo->save();

            Registro::create([
                'rpm' => $activo->rpm,
                'movimiento' => $tipoMovimiento->idmov,
                'fecha_movimiento' => $fechaMovimiento,
                'fecha_actual' => now('America/Bogota')->format('Y-m-d H:i:s'),
                'ciudad' => $validated['ciudad'],
                'oficina' => $validated['oficina'],
                'observacion' => 'Inventario inicial al crear el activo.',
                'responsable' => auth()->user()->cedula,
            ]);
        });

        return redirect('/activos')
            ->with(
                'success',
                'Activo creado correctamente'
            );
    }

    public function checkRpm(Request $request)
    {
        $validated = $request->validate([
            'rpm' => 'required|string',
        ]);

        $exists = activos::where('rpm', $validated['rpm'])->exists();

        return response()->json([
            'available' => ! $exists,
        ]);
    }
}
