@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow">
        <div class="card-header text-white" style="background-color:#0f172a;">
            <h3 class="mb-0"><i class="bi bi-speedometer2"></i> Dashboard</h3>
        </div>
        <div class="card-body">
            <div class="row g-3 px-2">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card bg-primary text-white dashboard-card">
                        <div class="card-header bg-transparent border-0"><h5 class="mb-0 fw-light"><i class="bi bi-pc-display"></i> Cpu</h5></div>
                        <div class="card-body py-1"><div class="row text-center">
                            <div class="col-6 border-end"><small>Activos</small><h5 class="display-7 mb-0">{{ $totalActivos }}</h5></div>
                            <div class="col-6"><small>Inactivos</small><h5 class="display-7 mb-0">{{ $totalInactivos }}</h5></div>
                        </div></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card bg-success text-white dashboard-card">
                        <div class="card-header bg-transparent border-0"><h5 class="mb-0 fw-light"><i class="bi bi-display"></i> Monitores</h5></div>
                        <div class="card-body py-1"><div class="row text-center">
                            <div class="col-6 border-end"><small>Activos</small><h5 class="display-7 mb-0">{{ $totalMonitoresActivos }}</h5></div>
                            <div class="col-6"><small>Inactivos</small><h5 class="display-7 mb-0">{{ $totalMonitoresInactivos }}</h5></div>
                        </div></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card bg-danger text-white dashboard-card">
                        <div class="card-header bg-transparent border-0"><h5 class="mb-0 fw-light"><i class="bi bi-phone"></i> Telefonos</h5></div>
                        <div class="card-body py-1"><div class="row text-center">
                            <div class="col-6 border-end"><small>Activos</small><h5 class="display-7 mb-0">{{ $totalTelefonosActivos }}</h5></div>
                            <div class="col-6"><small>Inactivos</small><h5 class="display-7 mb-0">{{ $totalTelefonosInactivos }}</h5></div>
                        </div></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="card bg-secondary text-white dashboard-card">
                        <div class="card-header bg-transparent border-0"><h5 class="mb-0 fw-light"><i class="bi bi-laptop"></i> Portatiles</h5></div>
                        <div class="card-body py-1"><div class="row text-center">
                            <div class="col-6 border-end"><small>Activos</small><h5 class="display-7 mb-0">{{ $totalPortatilActivos }}</h5></div>
                            <div class="col-6"><small>Inactivos</small><h5 class="display-7 mb-0">{{ $totalPortatilInactivos }}</h5></div>
                        </div></div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 g-3">
                <div class="col-lg-6">
                    <div class="card shadow">
                        <div class="card-header">Activos por Tipo</div>
                        <div class="card-body"><div style="height:300px;"><canvas id="tipoActivos"></canvas></div></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow">
                        <div class="card-header">Activos por Estado</div>
                        <div class="card-body"><div style="height:300px;"><canvas id="estadoActivos"></canvas></div></div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header"><i class="bi bi-clock-history"></i> Últimos Movimientos</div>
                        <div class="card-body p-0">
                            {{-- Ordenador y tablet desde 768px: tabla --}}
                            <div class="dashboard-movimientos-desktop">
                                <div class="movimientos-scroll">
                                    <table class="table table-striped table-hover mb-0 dashboard-movimientos-table">
                                        <thead><tr>
                                            <th>Fecha</th><th>RPM</th><th>Tipo de activo</th>
                                            <th>Movimiento</th><th>Observación</th><th>Responsable</th>
                                        </tr></thead>
                                        <tbody>
                                        @forelse($ultimosMovimientos as $mov)
                                            <tr>
                                                <td>{{ $mov->fecha_movimiento }}</td>
                                                <td>{{ $mov->rpm }}</td>
                                                <td>{{ $mov->activo?->tipo?->nombreti ?? '—' }}</td>
                                                <td>{{ $mov->tipoMovimiento?->movimiento ?? $mov->movimiento }}</td>
                                                <td>{{ $mov->observacion }}</td>
                                                <td>{{ $mov->usuarioResponsable?->name ?? '—' }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center text-muted py-4">No hay movimientos recientes.</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Móvil: tarjetas, sin tabla ni barra horizontal --}}
                            <div class="dashboard-movimientos-mobile">
                                <div class="dashboard-movimientos-list">
                                    @forelse($ultimosMovimientos as $mov)
                                        <div class="dashboard-movimiento-card">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <span class="badge rounded-pill bg-primary">#{{ $loop->iteration }}</span>
                                                    <strong class="dashboard-movimiento-tipo">{{ $mov->tipoMovimiento?->movimiento ?? $mov->movimiento ?? '—' }}</strong>
                                                </div>
                                                <small class="text-muted text-nowrap">{{ $mov->fecha_movimiento }}</small>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-6"><div class="text-muted small">RPM</div><div class="fw-semibold">{{ $mov->rpm ?? '—' }}</div></div>
                                                <div class="col-6"><div class="text-muted small">Tipo de activo</div><div class="fw-semibold">{{ $mov->activo?->tipo?->nombreti ?? '—' }}</div></div>
                                                <div class="col-6"><div class="text-muted small">Responsable</div><div class="fw-semibold">{{ $mov->usuarioResponsable?->name ?? '—' }}</div></div>
                                                <div class="col-6"><div class="text-muted small">Observación</div><div class="fw-semibold">{{ $mov->observacion ?: '—' }}</div></div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-4">No hay movimientos recientes.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div> {{-- card-body --}}
                    </div> {{-- card --}}
                </div> {{-- col-12 --}}
            </div> {{-- row --}}
        </div> {{-- dashboard card-body --}}
    </div> {{-- dashboard card --}}
</div> {{-- container --}}

<style>

</style>

<script type="application/json" id="dashboard-chart-data">
{
    "types": [
        @json($totalActivos),
        @json($totalMonitoresActivos),
        @json($totalTelefonosActivos),
        @json($totalPortatilActivos)
    ],
    "states": [
        @json($totalActivosEstado1),
        @json($totalActivosEstado0)
    ]
}
</script>


@endsection
