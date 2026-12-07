@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow mobile-record-page">

<div class="card-header text-white d-flex justify-content-between align-items-center"
     style="background-color:#0f172a;">

    <h3 class="mb-0">
        <i class="bi bi-eye-fill"></i>
        Detalles del Activo
    </h3>

    <a href="/activos"
       class="btn btn-outline-light btn-sm">

        <i class="bi bi-arrow-left"></i>
        Volver

    </a>

</div>

        <div class="card-body">

            <div class="card">

                <div class="card-body">

                    <div class="row g-3">

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>ID:</strong> {{ $activo->idact }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>RPM:</strong> {{ $activo->rpm }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Tipo de Activo:</strong> {{ $activo->tipo?->nombreti }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Serial:</strong> {{ $activo->serial_sn }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Marca:</strong> {{ $activo->marca }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Modelo:</strong> {{ $activo->modelo }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Responsable:</strong> {{ $activo->responsable }}</p>
                        </div>

                        @php
                            $estadoActual = $activo->estado === null
                                ? 'Sin definir'
                                : ((int) $activo->estado === 1 ? 'Activo' : 'Inactivo');
                            $estadoClase = $activo->estado === null
                                ? 'bg-secondary'
                                : ((int) $activo->estado === 1 ? 'bg-success' : 'bg-danger');
                        @endphp
                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0">
                                <strong>Estado actual:</strong>
                                <span class="badge {{ $estadoClase }}">{{ $estadoActual }}</span>
                            </p>
                        </div>

                    </div>

                    @if($mostrarDetallesTecnicos)

                    <hr>

                    <h5 class="border-bottom pb-2 mb-3">
                        Características Técnicas
                    </h5>

                    <div class="row g-3">

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Procesador:</strong> {{ $activo->procesador }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Velocidad:</strong> {{ $activo->velocidad }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Memoria RAM:</strong> {{ $activo->ram }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Capacidad:</strong> {{ $activo->capacidad }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Tamaño Disco:</strong> {{ $activo->tama_disco }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Tipo Disco:</strong> {{ $activo->tipo_disco }}</p>
                        </div>

                    </div>

                    <hr>

                    <h5 class="border-bottom pb-2 mb-3">
                        Software
                    </h5>

                    <div class="row g-3">

                        <div class="col-12 col-md-6 col-lg-4">
                            <p class="mb-0"><strong>Sistema Operativo:</strong> {{ $activo->sis_operativo }}</p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-8">
                            <p class="mb-0"><strong>Otros Programas:</strong> {{ $activo->otros_programas }}</p>
                        </div>

                    </div>

                    @endif

                </div>

            </div>

            <div class="card mt-4">

                <div class="card-header text-white" style="background-color:#0f172a;">
                    <h4 class="mb-0 fs-5">
                        <i class="bi bi-clock-history"></i>
                        Historial de movimientos
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-striped table-hover mobile-record-table activos-history-table">
                            <thead class="table-dark">
                                <tr>
                                    <th>Movimiento</th>
                                    <th>Fecha</th>
                                    <th>Registrado</th>
                                    <th>Ciudad</th>
                                    <th>Oficina</th>
                                    <th>Observación</th>
                                    <th>Responsable</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($registros as $registro)
                                    <tr>
                                        <td data-label="Movimiento">{{ $registro->tipoMovimiento?->movimiento ?? $registro->movimiento }}</td>
                                        <td data-label="Fecha">{{ $registro->fecha_movimiento ?? '—' }}</td>
                                        <td data-label="Registrado">{{ $registro->fecha_actual ?? '—' }}</td>
                                        <td data-label="Ciudad">{{ $ciudades->get($registro->ciudad, $registro->ciudad ?? '—') }}</td>
                                        <td data-label="Oficina">{{ $oficinas->get($registro->oficina, $registro->oficina ?? '—') }}</td>
                                        <td data-label="Observación">{{ $registro->observacion ?? '—' }}</td>
                                        <td data-label="Responsable">{{ $responsables->get($registro->responsable, '—') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            Este activo todavía no tiene movimientos registrados.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>

    </div>


</div>

@endsection