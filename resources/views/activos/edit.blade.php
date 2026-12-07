@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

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

            <form method="POST"
                action="/activos/{{ $activo->idact }}">

                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-12 col-md-6 col-lg-4">

                        <label class="form-label">RPM</label>

                        <input
                            type="text"
                            name="rpm"
                            class="form-control"
                            value="{{ $activo->rpm }}"
                            disabled>

                    </div>

                    <div class="col-12 col-md-6 col-lg-4">

                        <label class="form-label">Serial</label>

                        <input
                            type="text"
                            name="serial_sn"
                            class="form-control text-uppercase"
                            value="{{ $activo->serial_sn }}">

                    </div>

                    <div class="col-12 col-md-6 col-lg-4">

                        <label class="form-label">Marca</label>

                        <input
                            type="text"
                            name="marca"
                            class="form-control text-uppercase"
                            value="{{ $activo->marca }}">

                    </div>

                    <div class="col-12 col-md-6 col-lg-4">

                        <label class="form-label">Tipo de Activo</label>

                        <select
                            id="tipo_activo"
                            name="tipo_activo"
                            class="form-select">

                            @foreach($tipos as $tipo)

                            <option
                                value="{{ $tipo->idtipo }}"
                                @selected(old('tipo_activo', $activo->tipo_activo) == $tipo->idtipo)>

                                {{ $tipo->nombreti }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-12 col-md-6 col-lg-4">

                        <label class="form-label">Modelo</label>

                        <input
                            type="text"
                            name="modelo"
                            class="form-control text-uppercase"
                            value="{{ old('modelo', $activo->modelo) }}">

                    </div>

                </div>

                <div id="cpu-portatil-details" hidden>

                    <h5 class="border-bottom pb-2 mt-4 mb-4">
                        Características Técnicas
                    </h5>

                    <div class="row g-3">

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Procesador</label>
                            <input type="text" name="procesador" class="form-control"
                                value="{{ old('procesador', $activo->procesador) }}">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Velocidad</label>
                            <input type="text" name="velocidad" class="form-control"
                                value="{{ old('velocidad', $activo->velocidad) }}">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Memoria RAM</label>
                            <input type="text" name="ram" class="form-control"
                                value="{{ old('ram', $activo->ram) }}">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Capacidad</label>
                            <input type="text" name="capacidad" class="form-control"
                                value="{{ old('capacidad', $activo->capacidad) }}">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Tamaño Disco</label>
                            <input type="text" name="tama_disco" class="form-control"
                                value="{{ old('tama_disco', $activo->tama_disco) }}">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Tipo Disco</label>
                            <input type="text" name="tipo_disco" class="form-control"
                                value="{{ old('tipo_disco', $activo->tipo_disco) }}">
                        </div>

                    </div>

                    <h5 class="border-bottom pb-2 mt-4 mb-4">
                        Software
                    </h5>

                    <div class="row g-3">

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Sistema Operativo</label>
                            <input type="text" name="sis_operativo" class="form-control"
                                value="{{ old('sis_operativo', $activo->sis_operativo) }}">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label">Otros Programas</label>
                            <input type="text" name="otros_programas" class="form-control"
                                value="{{ old('otros_programas', $activo->otros_programas) }}">
                        </div>

                    </div>

                </div>

                <div class="mt-4">
                    <button class="btn btn-success">
                        Guardar
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<script>
    const assetTypeSelect = document.getElementById('tipo_activo');
    const cpuPortatilDetails = document.getElementById('cpu-portatil-details');

    function toggleCpuPortatilDetails() {
        const selectedType = assetTypeSelect.selectedOptions[0].textContent
            .trim()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase();
        const showDetails = selectedType === 'cpu' || selectedType.includes('portatil');

        cpuPortatilDetails.hidden = !showDetails;
        cpuPortatilDetails.querySelectorAll('input, select, textarea').forEach(field => {
            field.disabled = !showDetails;
        });
    }

    assetTypeSelect.addEventListener('change', toggleCpuPortatilDetails);
    toggleCpuPortatilDetails();
</script>

@endsection