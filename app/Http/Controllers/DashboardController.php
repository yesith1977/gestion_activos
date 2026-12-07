<?php

namespace App\Http\Controllers;

use App\Models\activos;
use App\Models\Registro;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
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
