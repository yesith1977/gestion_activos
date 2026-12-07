@extends('layouts.app')

@section('content')

<div class="container-fluid px-2 px-md-4">

    <div class="card shadow ciudades-page mobile-record-page">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">


            <h3 class="mb-0 fs-4">
                <i class="bi bi-geo-alt-fill"></i>
                Ciudades
            </h3>
            <a href="/ciudades/create"
                class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i>
                Nueva Ciudad
            </a>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover mobile-record-table">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>SIGLA</th>
                            <th>CIUDAD</th>
                            <th width="220">Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($ciudades as $ciudad)

                        <tr>

                            <td data-label="ID">{{ $ciudad->idciu }}</td>

                            <td data-label="Sigla">{{ $ciudad->sigla }}</td>

                            <td data-label="Ciudad">{{ $ciudad->nombrec }}</td>

                            <td data-label="Acciones">

                                <a href="/ciudades/{{ $ciudad->idciu }}"
                                    class="btn btn-primary btn-sm">
                                    👁
                                </a>

                                <a href="/ciudades/{{ $ciudad->idciu }}/edit"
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

                        {{ $ciudades->onEachSide(1)->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


@endsection