@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-eye-fill"></i>
                Detalles de la Oficina
            </h3>

            <a href="/oficinas"
               class="btn btn-outline-light btn-sm">

                <i class="bi bi-arrow-left"></i>
                Volver

            </a>

        </div>

        <div class="card-body">

            <div class="card">

                <div class="card-body">

                    <p>
                        <strong>ID:</strong>
                        {{ $oficina->oidofi }}
                    </p>

                    <p>
                        <strong>Ciudad:</strong>
                        {{ $oficina->ciudad?->nombrec ?? 'Sin asignar' }}
                    </p>

                    <p>
                        <strong>Oficina:</strong>
                        {{ $oficina->oficina }}
                    </p>

                    <p>
                        <strong>Sigla:</strong>
                        {{ $oficina->sigla }}
                    </p>

                    <p>
                        <strong>Dirección:</strong>
                        {{ $oficina->direccion }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
