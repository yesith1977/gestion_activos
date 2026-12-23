<?php

namespace App\Http\Controllers;

use App\Models\activos;
use App\Models\Registro;

class DashboardController extends Controller
{
    public function index()
    {
        // Consultar otros tipos de activos en estado activo
        $otrosActivos = \App\Models\TipoActivo::query()
            ->select('idtipo', 'nombreti')
            ->withCount([
                'activos as total_activos' => function ($query) {
                    $query->where('estado', 1);
                }
            ])
            ->whereNotIn('idtipo', [1, 2, 3, 4])
            ->get()
            ->filter(fn($tipo) => $tipo->total_activos > 0);

        $activosPorTipo = \App\Models\TipoActivo::query()
            ->select('idtipo', 'nombreti')
            ->withCount([
                'activos as total_activos' => function ($query) {
                    $query->where('estado', 1);
                }
            ])
            ->get()
            ->filter(fn($tipo) => $tipo->total_activos > 0)
            ->sortBy('nombreti')
            ->values();
        return view('dashboard', [
            'otrosActivos' => $otrosActivos,
            'totalActivos' => activos::where('tipo_activo', 1)
                ->where('estado', 1)
                ->count(),
            'activosPorTipo' => $activosPorTipo,

            'totalActivos' => activos::where('tipo_activo', 1)
                ->where('estado', 1)
                ->count(),
            'totalInactivos' => activos::where('tipo_activo', 1)
                ->where('estado', 0)
                ->count(),
            'totalMonitoresActivos' => activos::where('tipo_activo', 2)
                ->where('estado', 1)
                ->count(),
            'totalMonitoresInactivos' => activos::where('tipo_activo', 2)
                ->where('estado', 0)
                ->count(),
            'totalTelefonosActivos' => activos::where('tipo_activo', 4)
                ->where('estado', 1)
                ->count(),
            'totalTelefonosInactivos' => activos::where('tipo_activo', 4)
                ->where('estado', 0)
                ->count(),
            'totalPortatilActivos' => activos::where('tipo_activo', 3)
                ->where('estado', 1)
                ->count(),
            'totalPortatilInactivos' => activos::where('tipo_activo', 3)
                ->where('estado', 0)
                ->count(),
            'totalActivosEstado1' => activos::where('estado', 1)->count(),
            'totalActivosEstado0' => activos::where('estado', 0)->count(),
            'ultimosMovimientos' => Registro::with([
                'tipoMovimiento',
                'usuarioResponsable',
                'activo.tipo',
            ])
                ->orderByDesc('oidreg')
                ->limit(50)
                ->get(),
        ]);
    }
}
