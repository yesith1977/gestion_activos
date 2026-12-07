@extends('layouts.app')

@section('content')

<div class="container-fluid px-4">

    <div class="card shadow">

        <div class="card-header text-white"
            style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </h3>

        </div>

        <div class="card-body">

            <div class="row g-3 px-2">

                <div class="col-lg-3 col-md-2 col-sm-2">

                    <div class="card bg-primary text-white dashboard-card">

                        <div class="card-header bg-transparent border-0">

                            <h5 class="mb-0 fw-light">
                                <i class="bi bi-pc-display"></i>
                                Cpu
                            </h5>

                        </div>

                        <div class="card-body py-1">

                            <div class="row text-center">

                                <div class="col-6 border-end">

                                    <small>Activos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalActivos }}
                                    </h5>

                                </div>

                                <div class="col-6">

                                    <small>Inactivos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalInactivos }}
                                    </h5>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-3 col-md-2 col-sm-2">

                    <div class="card bg-success text-white dashboard-card">

                        <div class="card-header bg-transparent border-0">

                            <h5 class="mb-0 fw-light">
                                <i class="bi bi-display"></i>
                                Monitores
                            </h5>

                        </div>

                        <div class="card-body py-1">

                            <div class="row text-center">

                                <div class="col-6 border-end">

                                    <small>Activos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalMonitoresActivos }}
                                    </h5>

                                </div>

                                <div class="col-6">

                                    <small>Inactivos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalMonitoresInactivos }}
                                    </h5>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-3 col-md-2 col-sm-2">

                    <div class="card bg-danger text-white dashboard-card">

                        <div class="card-header bg-transparent border-0">

                            <h5 class="mb-0 fw-light">
                                <i class="bi bi-phone"></i>
                                Telefonos
                            </h5>

                        </div>

                        <div class="card-body py-1">

                            <div class="row text-center">

                                <div class="col-6 border-end">

                                    <small>Activos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalTelefonosActivos }}
                                    </h5>

                                </div>

                                <div class="col-6">

                                    <small>Inactivos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalTelefonosInactivos }}
                                    </h5>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-3 col-md-2 col-sm-2">

                    <div class="card bg-secondary text-white dashboard-card">

                        <div class="card-header bg-transparent border-0">

                            <h5 class="mb-0 fw-light">
                                <i class="bi bi-laptop"></i>
                                Portatiles
                            </h5>

                        </div>

                        <div class="card-body py-1">

                            <div class="row text-center">

                                <div class="col-6 border-end">

                                    <small>Activos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalPortatilActivos }}
                                    </h5>

                                </div>

                                <div class="col-6">

                                    <small>Inactivos</small>

                                    <h5 class="display-7 mb-0">
                                        {{ $totalPortatilInactivos }}
                                    </h5>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="row mt-4">

                    <div class="col-lg-6">

                        <div class="card shadow">

                            <div class="card-header">
                                Activos por Tipo
                            </div>

                            <div class="card-body">

                                <div style="height:300px;">

                                    <canvas id="tipoActivos"></canvas>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="card shadow">

                            <div class="card-header">
                                Activos por Estado
                            </div>

                            <div class="card-body">

                                <div style="height:300px;">

                                    <canvas id="estadoActivos"></canvas>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


            </div>
        </div>
        <div class="row mt-4">

            <div class="col-12">

                <div class="card shadow">

                    <div class="card-header">

                        <i class="bi bi-clock-history"></i>

                        Últimos Movimientos

                    </div>

                    <div class="card-body p-0">

                        <div class="movimientos-scroll">

                            <table class="table table-striped table-hover mb-0 dashboard-movimientos-table">
                                <colgroup>
                                    <col style="width: 12%">
                                    <col style="width: 10%">
                                    <col style="width: 16%">
                                    <col style="width: 18%">
                                    <col style="width: 24%">
                                    <col style="width: 20%">
                                </colgroup>

                                <thead>

                                    <tr>

                                        <th>Fecha</th>
                                        <th>RPM</th>
                                        <th>Tipo de activo</th>
                                        <th>Movimiento</th>
                                        <th>Observación</th>
                                        <th>Responsable</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($ultimosMovimientos as $mov)

                                    <tr>

                                        <td>
                                            {{ $mov->fecha_movimiento }}
                                        </td>

                                        <td>
                                            {{ $mov->rpm }}
                                        </td>

                                        <td>
                                            {{ $mov->activo?->tipo?->nombreti ?? '—' }}
                                        </td>

                                        <td>
                                            {{ $mov->tipoMovimiento?->movimiento ?? $mov->movimiento }}
                                        </td>

                                        <td>
                                            {{ $mov->observacion }}
                                        </td>

                                        <td>
                                            {{ $mov->usuarioResponsable?->name ?? '—' }}
                                        </td>

                                    </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>




        </div>




        <script>
            document.addEventListener('DOMContentLoaded', function() {

                new Chart(
                    document.getElementById('tipoActivos'), {
                        type: 'bar',
                        data: {
                            labels: [
                                'CPU',
                                'Monitores',
                                'Teléfonos',
                                'Portátiles'
                            ],
                            datasets: [{
 data: [
    {{ $totalActivos }},
    {{ $totalMonitoresActivos }},
    {{ $totalTelefonosActivos }},
    {{ $totalPortatilActivos }}
],
                                backgroundColor: [
                                    '#0d6efd',
                                    '#198754',
                                    '#dc3545',
                                    '#6c757d'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            }
                        }
                    }
                );

            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                new Chart(
                    document.getElementById('estadoActivos'), {
                        type: 'doughnut',

                        data: {

                            labels: [
                                'Activos',
                                'Inactivos'
                            ],

                            datasets: [{

data: [
    {{ $totalActivosEstado1 }},
    {{ $totalActivosEstado0 }}
],
                                backgroundColor: [
                                    '#8addb6',
                                    '#dc356d'
                                ]

                            }]

                        },

                        options: {

                            responsive: true,
                            maintainAspectRatio: false,

                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }

                        }

                    }
                );

            });
        </script>
        @endsection