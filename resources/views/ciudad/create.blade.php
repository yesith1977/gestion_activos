@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-plus-circle-fill"></i>
                Crear Ciudad
            </h3>

            <a href="/ciudades"
               class="btn btn-outline-light btn-sm">

                <i class="bi bi-arrow-left"></i>
                Volver

            </a>

        </div>

        <div class="card-body">

            <form method="POST" action="/ciudad">

                @csrf

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Sigla
                        </label>

                        <input type="text"
                               name="sigla"
                               class="form-control"
                               value="{{ old('sigla') }}"
                               required>

                    </div>

                    <div class="col-md-8 mb-3">

                        <label class="form-label">
                            Nombre Ciudad
                        </label>

                        <input type="text"
                               name="nombrec"
                               class="form-control"
                               value="{{ old('nombrec') }}"
                               required>

                    </div>

                </div>

                <hr>

                <button class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    Guardar
                </button>

            </form>

        </div>

    </div>

</div>

@endsection