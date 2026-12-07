@extends('layouts.app')

@section('content')

<div class="container-fluid px-2 px-md-4">

    <div class="card shadow oficinas-page mobile-record-page">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0 fs-4">
                <i class="bi bi-building-fill"></i>
                Oficinas
            </h3>
            <a href="/oficinas/create"
                class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i>
                Nueva Oficina
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

            @endif

            <div class="table-responsive">

                <table class="table table-striped table-hover mobile-record-table">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>CIUDAD</th>
                            <th>OFICINA</th>
                            <th>SIGLA</th>
                            <th>DIRECCIÓN</th>
                            <th width="220">Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($oficinas as $oficina)

                        <tr>

                            <td data-label="ID">{{ $oficina->oidofi }}</td>

                            <td data-label="Ciudad">{{ $oficina->ciudad?->nombrec ?? 'Sin asignar' }}</td>

                            <td data-label="Oficina">{{ $oficina->oficina }}</td>

                            <td data-label="Sigla">{{ $oficina->sigla }}</td>

                            <td data-label="Dirección">{{ $oficina->direccion }}</td>

                            <td data-label="Acciones">

                                <a href="/oficinas/{{ $oficina->oidofi }}"
                                    class="btn btn-primary btn-sm">
                                    👁
                                </a>

                                <a href="/oficinas/{{ $oficina->oidofi }}/edit"
                                    class="btn btn-warning btn-sm">
                                    ✏
                                </a>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

                <div class="mt-4">

                    <div class="d-flex justify-content-center">

                        {{ $oficinas->onEachSide(1)->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
