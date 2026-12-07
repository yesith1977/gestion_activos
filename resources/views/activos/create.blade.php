@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-eye-fill"></i>
                Crear Activo
            </h3>

            <a href="/activos"
                class="btn btn-outline-light btn-sm">

                <i class="bi bi-arrow-left"></i>
                Volver

            </a>

        </div>

        <div class="card-body">

            <form method="POST"
                action="/activos"
                data-check-rpm-url="{{ route('activos.check-rpm') }}">

                @csrf

                {{-- INFORMACIÓN GENERAL --}}

                <h5 class="border-bottom pb-2 mb-4">
                    Información General
                </h5>

                <div class="row">

                    <div class="col-lg-4 mb-3">
                        <label class="form-label">RPM</label>
                        <input type="text"
                            id="rpm"
                            name="rpm"
                            class="form-control"
                            value="{{ old('rpm') }}"
                            required
                            aria-describedby="rpm-feedback">
                        <small id="rpm-feedback" class="form-text" aria-live="polite"></small>
                        @error('rpm')
                        <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Tipo de Activo
                        </label>

                        <select id="tipo_activo"
                            name="tipo_activo"
                            class="form-select">

                            <option value="">
                                Seleccione
                            </option>

                            @foreach($tipos as $tipo)

                            <option value="{{ $tipo->idtipo }}"
                                @selected(old('tipo_activo') == $tipo->idtipo)>

                                {{ $tipo->nombreti }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-4 mb-3">
                        <label class="form-label">Marca</label>
                        <input type="text"
                            name="marca"
                            class="form-control text-uppercase">
                    </div>

                    <div class="col-lg-4 mb-3">
                        <label class="form-label">Serial</label>
                        <input type="text"
                            name="serial_sn"
                            class="form-control text-uppercase">
                    </div>

                    <div class="col-lg-4 mb-3">
                        <label class="form-label">Modelo</label>
                        <input type="text"
                            name="modelo"
                            class="form-control text-uppercase">
                    </div>

                    <div class="col-lg-4 mb-3">
                        <label for="ciudad" class="form-label">Ciudad</label>
                        <select id="ciudad" name="ciudad" class="form-select" required>
                            <option value="">Seleccione una ciudad</option>
                            @foreach($ciudades as $ciudad)
                            <option value="{{ $ciudad->idciu }}"
                                @selected(old('ciudad') == $ciudad->idciu)>
                                {{ $ciudad->nombrec }}
                            </option>
                            @endforeach
                        </select>
                        @error('ciudad')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-lg-4 mb-3">
                        <label for="oficina" class="form-label">Oficina</label>
                        <select id="oficina" name="oficina" class="form-select" required disabled>
                            <option value="">Seleccione una oficina</option>
                            @foreach($oficinas as $oficina)
                            <option value="{{ $oficina->oidofi }}"
                                data-ciudad-id="{{ $oficina->idciu }}"
                                @selected(old('oficina') == $oficina->oidofi)>
                                {{ $oficina->oficina }}
                            </option>
                            @endforeach
                        </select>
                        @error('oficina')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div id="cpu-portatil-details" hidden>

                {{-- CARACTERÍSTICAS TÉCNICAS --}}

                <h5 class="border-bottom pb-2 mt-4 mb-4">
                    Características Técnicas
                </h5>

                <div class="row">

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Procesador
                        </label>

                        <input type="text"
                            name="procesador"
                            class="form-control">

                    </div>

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Velocidad
                        </label>

                        <input type="text"
                            name="velocidad"
                            class="form-control">

                    </div>

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Memoria RAM
                        </label>

                        <input type="text"
                            name="ram"
                            class="form-control">

                    </div>

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Capacidad
                        </label>

                        <input type="text"
                            name="capacidad"
                            class="form-control">

                    </div>

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Tamaño Disco
                        </label>

                        <input type="text"
                            name="tama_disco"
                            class="form-control">

                    </div>

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Tipo Disco
                        </label>

                        <input type="text"
                            name="tipo_disco"
                            class="form-control">

                    </div>

                </div>

                {{-- SOFTWARE --}}

                <h5 class="border-bottom pb-2 mt-4 mb-4">
                    Software
                </h5>

                <div class="row">

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Sistema Operativo
                        </label>

                        <input type="text"
                            name="sis_operativo"
                            class="form-control">

                    </div>

                    <div class="col-lg-4 mb-3">

                        <label class="form-label">
                            Otros Programas
                        </label>

                        <input type="text"
                            name="otros_programas"
                            class="form-control">

                    </div>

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

<script>
    const rpmInput = document.getElementById('rpm');
    const rpmFeedback = document.getElementById('rpm-feedback');
    const assetForm = rpmInput.form;
    const checkRpmUrl = assetForm.dataset.checkRpmUrl;
    const assetTypeSelect = document.getElementById('tipo_activo');
    const cpuPortatilDetails = document.getElementById('cpu-portatil-details');
    const ciudadSelect = document.getElementById('ciudad');
    const oficinaSelect = document.getElementById('oficina');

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

    function filtrarOficinasPorCiudad() {
        const ciudadId = ciudadSelect.value;
        const oficinaSeleccionada = oficinaSelect.value;
        let oficinaSeleccionadaDisponible = false;

        Array.from(oficinaSelect.options).forEach(option => {
            if (!option.value) {
                return;
            }

            const perteneceACiudad = option.dataset.ciudadId === ciudadId;
            option.hidden = !perteneceACiudad;
            option.disabled = !perteneceACiudad;

            if (perteneceACiudad && option.value === oficinaSeleccionada) {
                oficinaSeleccionadaDisponible = true;
            }
        });

        if (!oficinaSeleccionadaDisponible) {
            oficinaSelect.value = '';
        }

        oficinaSelect.disabled = !ciudadId;
    }

    ciudadSelect.addEventListener('change', filtrarOficinasPorCiudad);
    filtrarOficinasPorCiudad();

    let rpmIsAvailable = false;
    let validationRequest = 0;
    let validationPromise = null;
    let pendingField = null;

    function validateRpm() {
        const rpm = rpmInput.value.trim();
        const requestId = ++validationRequest;

        rpmIsAvailable = false;
        rpmInput.classList.remove('is-valid', 'is-invalid');

        if (!rpm) {
            rpmInput.classList.add('is-invalid');
            rpmFeedback.textContent = 'Ingresa el RPM antes de continuar.';
            pendingField = null;
            return Promise.resolve(false);
        }

        rpmFeedback.textContent = 'Verificando RPM...';

        return fetch(`${checkRpmUrl}?rpm=${encodeURIComponent(rpm)}`, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('No se pudo verificar el RPM.');
                }

                return response.json();
            })
            .then(result => {
                if (requestId !== validationRequest || rpm !== rpmInput.value.trim()) {
                    return false;
                }

                if (!result.available) {
                    rpmInput.classList.add('is-invalid');
                    rpmFeedback.textContent = 'Este RPM ya está registrado.';
                    pendingField = null;
                    return false;
                }

                rpmIsAvailable = true;
                rpmInput.classList.add('is-valid');
                rpmFeedback.textContent = 'RPM disponible.';

                if (pendingField) {
                    const fieldToFocus = pendingField;
                    pendingField = null;
                    fieldToFocus.focus();
                }

                return true;
            })
            .catch(() => {
                if (requestId === validationRequest) {
                    rpmInput.classList.add('is-invalid');
                    rpmFeedback.textContent = 'No se pudo verificar el RPM. Inténtalo nuevamente.';
                    pendingField = null;
                }

                return false;
            });
    }

    function startRpmValidation() {
        if (!validationPromise) {
            const currentPromise = validateRpm();
            validationPromise = currentPromise;
            currentPromise.finally(() => {
                if (validationPromise === currentPromise) {
                    validationPromise = null;
                }
            });
        }

        return validationPromise;
    }

    rpmInput.addEventListener('input', () => {
        validationRequest++;
        validationPromise = null;
        rpmIsAvailable = false;
        pendingField = null;
        rpmInput.classList.remove('is-valid', 'is-invalid');
        rpmFeedback.textContent = '';
    });

    rpmInput.addEventListener('blur', startRpmValidation);

    assetForm.addEventListener('focusin', event => {
        if (event.target !== rpmInput && !rpmIsAvailable) {
            pendingField = event.target;
            rpmInput.focus();
            startRpmValidation();
        }
    });

    assetForm.addEventListener('submit', event => {
        if (!rpmIsAvailable) {
            event.preventDefault();
            pendingField = null;
            rpmInput.focus();
            startRpmValidation();
        }
    });
</script>

@endsection