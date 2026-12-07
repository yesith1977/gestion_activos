@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-plus-circle-fill"></i>
                Crear Oficina
            </h3>

            <a href="/oficinas"
               class="btn btn-outline-light btn-sm">

                <i class="bi bi-arrow-left"></i>
                Volver

            </a>

        </div>

        <div class="card-body">

            <form method="POST" action="/oficinas">

                @csrf

                <h5 class="border-bottom pb-2 mb-4">
                    Información de la Oficina
                </h5>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Ciudad</label>

                        <select name="idciu" class="form-select" required>
                            <option value="">Seleccione una ciudad</option>
                            @foreach($ciudades as $ciudad)
                            <option value="{{ $ciudad->idciu }}" @selected(old('idciu') == $ciudad->idciu)>
                                {{ $ciudad->nombrec }}
                            </option>
                            @endforeach
                        </select>

                        @error('idciu')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="col-md-5 mb-3">

                        <label class="form-label">
                            Oficina
                        </label>

                        <input type="text"
                               name="oficina"
                               class="form-control"
                               value="{{ old('oficina') }}"
                               required>

                        @error('oficina')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Sigla
                        </label>

                        <input type="text"
                               name="sigla"
                               class="form-control"
                               value="{{ old('sigla') }}"
                               required>

                        @error('sigla')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Dirección
                        </label>

                        <input type="text"
                               name="direccion"
                               class="form-control"
                               value="{{ old('direccion') }}"
                               required>

                        @error('direccion')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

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
