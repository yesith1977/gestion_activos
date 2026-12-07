@extends('layouts.app')

@section('content')

<div class="container-fluid px-4">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-arrow-left-right"></i>
                Movimientos de Activos
            </h3>

            <a href="{{ route('movimientos.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i>
                Registrar Movimiento
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <div class="table-responsive">

                <table class="table table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Fecha</th>
                            <th>Registrado</th>
                            <th>RPM</th>
                            <th>Movimiento</th>
                            <th>Ciudad destino</th>
                            <th>Oficina destino</th>
                            <th>Recibe</th>
                            <th>Guía</th>
                            <th>Observación</th>
                            <th>Responsable</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($movimientos as $movimiento)
                        <tr>
                            <td>{{ $movimiento->fecha_movimiento }}</td>
                            <td>{{ $movimiento->fecha_actual }}</td>
                            <td>{{ $movimiento->rpm }}</td>
                            <td>{{ $movimiento->tipoMovimiento?->movimiento ?? $movimiento->movimiento }}</td>
                            <td>{{ $ciudades->get($movimiento->ciudad, $movimiento->ciudad ?? '—') }}</td>
                            <td>{{ $oficinas->get($movimiento->oficina, $movimiento->oficina ?? '—') }}</td>
                            <td>{{ $movimiento->nombrere ?? '—' }}</td>
                            <td>{{ $movimiento->guia ?? '—' }}</td>
                            <td>{{ $movimiento->observacion ?? '—' }}</td>
                            <td>{{ $movimiento->responsable }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">
                                No hay movimientos registrados.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $movimientos->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection
