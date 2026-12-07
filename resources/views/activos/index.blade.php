@extends('layouts.app')

@section('content')

<div class="container-fluid px-2 px-md-4">

    <div class="card shadow activos-page">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0 fs-4">
                <i class="bi bi-pc-display"></i>
                Activos
            </h3>
            <a href="/activos/create"
                class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i>
                Nuevo Activo
            </a>
        </div>

        <div class="card mb-4">

            <div class="card-body">

                <form method="GET" action="/activos">

                    <div class="row g-2 align-items-center">

                        <div class="col-12 col-md-8">

                            <input
                                type="text"
                                name="buscar"
                                class="form-control"
                                placeholder="Buscar por RPM, Serial, Responsable o Marca"
                                value="{{ request('buscar') }}">

                        </div>

                        <div class="col-12 col-md-4 d-flex gap-2">

                            <button
                                class="btn btn-primary flex-grow-1 flex-md-grow-0">
                                Buscar
                            </button>

                            <a
                                href="/activos"
                                class="btn btn-secondary">
                                Limpiar
                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <div class="card">

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped table-hover activos-table">

                        <thead class="table-dark">

                            <tr>

                                <th>ID</th>
                                <th>RPM</th>
                                <th>Tipo</th>
                                <th>Marca</th>
                                <th>Serial</th>
                                <th>Responsable</th>
                                <th width="220">Acciones</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($activos as $activo)

                            <tr>

                                <td data-label="ID">{{ $activo->idact }}</td>

                                <td data-label="RPM">{{ $activo->rpm }}</td>

                                <td data-label="Tipo">{{ $activo->tipo?->nombreti }}</td>

                                <td data-label="Marca">{{ $activo->marca }}</td>

                                <td data-label="Serial">{{ $activo->serial_sn }}</td>

                                <td data-label="Responsable">{{ $activo->usuario?->name }}</td>

                                <td data-label="Acciones">

                                    <a href="/activos/{{ $activo->idact }}"
                                        class="btn btn-primary btn-sm">
                                        👁
                                    </a>

                                    @unless($activo->estaDadoDeBaja())
                                        <a href="/activos/{{ $activo->idact }}/edit"
                                            class="btn btn-warning btn-sm">
                                            ✏
                                        </a>
                                    @endunless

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

</div>

</div>


@endsection