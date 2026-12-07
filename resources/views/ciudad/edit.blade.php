@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-pencil-square"></i>
                Editar Ciudad
            </h3>

            <a href="/ciudades"
               class="btn btn-outline-light btn-sm">

                <i class="bi bi-arrow-left"></i>
                Volver

            </a>

        </div>

        <div class="card-body">

            <form method="POST"
                  action="/ciudades/{{ $ciudad->idciu }}">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Sigla</label>

                    <input
                        type="text"
                        name="sigla"
                        class="form-control"
                        value="{{ $ciudad->sigla }}">

                </div>

                <div class="mb-3">

                    <label>Ciudad</label>

                    <input
                        type="text"
                        name="nombrec"
                        class="form-control"
                        value="{{ $ciudad->nombrec }}">

                </div>

                <button class="btn btn-success">
                    <i class="bi bi-save"></i>
                    Guardar
                </button>

            </form>

        </div>

    </div>

</div>

@endsection