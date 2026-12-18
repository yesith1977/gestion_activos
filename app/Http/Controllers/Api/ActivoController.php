<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\activos;
use App\Http\Controllers\Api\ActivoController;
use App\Models\Registro;

class ActivoController extends Controller
{
public function index()
{
    return response()->json([
        'prueba' => 'funciona'
    ]);
}

public function historial($id)
{
    $activo = activos::findOrFail($id);

    return Registro::where(
            'registro.rpm',
            $activo->rpm
        )
        ->leftJoin(
            'movimiento',
            'movimiento.idmov',
            '=',
            'registro.movimiento'
        )
        ->leftJoin(
            'ciudades',
            'ciudades.idciu',
            '=',
            'registro.ciudad'
        )
        ->leftJoin(
            'oficinas',
            'oficinas.oidofi',
            '=',
            'registro.oficina'
        )
        ->select(
            'registro.*',
            'movimiento.movimiento as movimiento_nombre',
            'ciudades.nombrec as ciudad_nombre',
            'oficinas.oficina as oficina_nombre'
        )
        ->orderBy(
            'fecha_movimiento',
            'desc'
        )
        ->get();
}

public function desktop()
{
    return activos::leftJoin(
            'users',
            \DB::raw('users.cedula::text'),
            '=',
            \DB::raw('activos.responsable::text')
        )
        ->leftJoin(
            'tipo_activo',
            'tipo_activo.idtipo',
            '=',
            'activos.tipo_activo'
        )
        ->select(
            'activos.*',
            'users.name as responsable_nombre',
            'tipo_activo.nombreti as tipo_nombre'
        )
        ->orderBy('idact', 'desc')
        ->get();
}

public function show($id)
{
    return activos::where('activos.idact', $id)

        ->leftJoin(
            'users',
            \DB::raw('users.cedula::text'),
            '=',
            \DB::raw('activos.responsable::text')
        )

        ->leftJoin(
            'movimiento',
            'movimiento.idmov',
            '=',
            'activos.ultimo_mov'
        )
		->leftJoin(
            'tipo_activo',
            'tipo_activo.idtipo',
            '=',
            'activos.tipo_activo'
        )

        ->select(
            'activos.*',
            'users.name as responsable_nombre',
            'movimiento.movimiento as ultimo_movimiento_nombre',
            'tipo_activo.nombreti as tipo_nombre'
        )

        ->firstOrFail();
}

    public function store(Request $request)
    {
        $request->validate([
            'rpm'          => 'required|string|max:100',
            'marca'        => 'required|string|max:100',
            'serial_sn'    => 'nullable|string|max:100',
            'modelo'       => 'nullable|string|max:100',
            'procesador'   => 'nullable|string|max:255',
            'ram'          => 'nullable|string|max:50',
            'responsable'  => 'nullable|string|max:255',
            'estado'       => 'required|integer|in:0,1'
        ]);

        $activo = activos::create([
            'rpm'          => $request->rpm,
            'marca'        => $request->marca,
            'serial_sn'    => $request->serial_sn,
            'modelo'       => $request->modelo,
            'procesador'   => $request->procesador,
            'ram'          => $request->ram,
            'responsable'  => $request->responsable,
            'estado'       => $request->estado
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Activo creado correctamente',
            'data'    => $activo
        ]);
    }

public function update(Request $request, $id)
{
    $activo = activos::findOrFail($id);

    $datos = $request->validate([
        'rpm' => 'sometimes|required|string|max:100',
        'marca' => 'sometimes|required|string|max:100',
        'serial_sn' => 'sometimes|nullable|string|max:100',
        'modelo' => 'sometimes|nullable|string|max:100',
        'procesador' => 'sometimes|nullable|string|max:255',
        'ram' => 'sometimes|nullable|string|max:50',
        'responsable' => 'sometimes|nullable|string|max:255',
        'estado' => 'sometimes|required|integer|in:0,1',
    ]);

    if (empty($datos)) {
        return response()->json([
            'success' => false,
            'message' => 'No se enviaron datos válidos para actualizar'
        ], 422);
    }

    $activo->update($datos);

    return response()->json([
        'success' => true,
        'message' => 'Activo actualizado correctamente'
    ]);
}

    public function destroy($id)
    {
        $activo = activos::findOrFail($id);

        $activo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Activo eliminado correctamente'
        ]);
    }
}