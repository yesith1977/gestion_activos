@extends('layouts.app')

@section('content')

<div class="container-fluid px-4">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-arrow-left-right"></i>
                Registrar Movimiento
            </h3>

        </div>

        <div class="card-body">

            <form method="POST"
                action="{{ route('movimientos.store') }}"
                data-asset-history-url="{{ route('movimientos.asset-history') }}">

                @csrf

                <div class="row g-3">

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="activo_id" class="form-label">Activo (RPM)</label>
                        <select id="activo_id" name="activo_id" class="form-select" required>
                            <option value="">Seleccione un activo</option>
                            @foreach($activos as $activo)
                            @php
                                $activoDeBaja = strtoupper(trim($activo->ultimoMovimiento?->movimiento ?? '')) === 'DE BAJA';
                            @endphp
                            <option value="{{ $activo->idact }}"
                                data-tipo="{{ $activo->tipo?->nombreti ?? '' }}"
                                data-marca="{{ $activo->marca ?? '' }}"
                                data-serial="{{ $activo->serial_sn ?? '' }}"
                                data-modelo="{{ $activo->modelo ?? '' }}"
                                data-ciudad="{{ $activo->ciudad_actual ?? '' }}"
                                data-oficina="{{ $activo->oficina_actual ?? '' }}"
                                data-ultimo-movimiento="{{ $activo->ultimo_mov ?? '' }}"
                                @disabled($activoDeBaja)
                                @selected(!$activoDeBaja && old('activo_id') == $activo->idact)>
                                {{ $activo->rpm }}{{ $activoDeBaja ? ' — DE BAJA' : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('activo_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="tipo_movimiento" class="form-label">Tipo de movimiento</label>
                        <select id="tipo_movimiento" name="tipo_movimiento" class="form-select" required>
                            <option value="">Seleccione un tipo</option>
                            @foreach($tiposMovimiento as $tipo)
                            <option value="{{ $tipo->idmov }}" @selected(old('tipo_movimiento') == $tipo->idmov)>
                                {{ $tipo->movimiento }}
                            </option>
                            @endforeach
                        </select>
                        @error('tipo_movimiento')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="fecha_movimiento" class="form-label">Fecha del movimiento</label>
                        <input id="fecha_movimiento" type="date" name="fecha_movimiento"
                            class="form-control"
                            value="{{ old('fecha_movimiento', now()->format('Y-m-d')) }}" required>
                        @error('fecha_movimiento')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12" id="activo-detalles" hidden>
                        <div class="card border-0 shadow-sm bg-light">
                            <div class="card-body">
                                <div class="row g-2">

                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <div class="h-100 rounded border border-primary-subtle bg-primary-subtle p-3">
                                            <div class="small text-muted text-uppercase">
                                                <i class="bi bi-pc-display text-primary me-1"></i> Activo
                                            </div>
                                            <div id="detalle-activo" class="fw-semibold mt-1 text-break"></div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <div class="h-100 rounded border border-primary-subtle bg-primary-subtle p-3">
                                            <div class="small text-muted text-uppercase">
                                                <i class="bi bi-tag text-primary me-1"></i> Marca
                                            </div>
                                            <div id="detalle-marca" class="fw-semibold mt-1 text-break"></div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <div class="h-100 rounded border border-primary-subtle bg-primary-subtle p-3">
                                            <div class="small text-muted text-uppercase">
                                                <i class="bi bi-upc-scan text-primary me-1"></i> Serial
                                            </div>
                                            <div id="detalle-serial" class="fw-semibold mt-1 text-break"></div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <div class="h-100 rounded border border-primary-subtle bg-primary-subtle p-3">
                                            <div class="small text-muted text-uppercase">
                                                <i class="bi bi-box text-primary me-1"></i> Modelo
                                            </div>
                                            <div id="detalle-modelo" class="fw-semibold mt-1 text-break"></div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <label for="ciudad" class="form-label">Ciudad destino</label>
                        <select id="ciudad" name="ciudad" class="form-select" required>
                            <option value="">Seleccione una ciudad</option>
                            @foreach($ciudades as $ciudad)
                            <option value="{{ $ciudad->idciu }}" @selected(old('ciudad') == $ciudad->idciu)>
                                {{ $ciudad->nombrec }}
                            </option>
                            @endforeach
                        </select>
                        @error('ciudad')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <label for="oficina" class="form-label">Oficina destino</label>
                        <select id="oficina" name="oficina" class="form-select" required>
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

                    <div class="col-12 col-sm-6 col-xl-3" id="campo-nombrere">
                        <label for="nombrere" class="form-label">Nombre</label>
                        <input id="nombrere" type="text" name="nombrere" maxlength="255"
                            class="form-control text-uppercase"
                            value="{{ old('nombrere') }}">
                        @error('nombrere')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3" id="campo-guia">
                        <label for="guia" class="form-label">Guía</label>
                        <input id="guia" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="255"
                            name="guia" class="form-control"
                            value="{{ old('guia') }}">
                        @error('guia')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12" id="campo-observacion">
                        <label for="observacion" class="form-label">Observación</label>
                        <textarea id="observacion" name="observacion" class="form-control" rows="3"
                            maxlength="2000" required>{{ old('observacion') }}</textarea>
                        @error('observacion')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <hr>

                <button class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    Guardar Movimiento
                </button>

            </form>

            <div id="historial-activo" class="mt-4" hidden>
                <div class="card shadow-sm">
                    <div class="card-header d-flex align-items-center">
                        <i class="bi bi-clock-history me-2"></i>
                        Historial de movimientos del activo
                    </div>
                    <div class="card-body p-0">
                        <div id="historial-cargando" class="p-3 text-muted" hidden>
                            <span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
                            Cargando historial...
                        </div>
                        <div id="historial-error" class="alert alert-danger m-3" hidden></div>
                        <div id="historial-vacio" class="p-3 text-muted" hidden>
                            Este activo todavía no tiene movimientos registrados.
                        </div>
                        <div id="historial-tabla" hidden>
                            <div class="table-responsive d-none d-md-block">
                                <table class="table table-striped table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No.</th>
                                            <th>Fecha Movimiento</th>
                                            <th>RPM</th>
                                            <th>Movimiento</th>
                                            <th>Ciudad</th>
                                            <th>Oficina</th>
                                            <th>Guía</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historial-registros"></tbody>
                                </table>
                            </div>
                            <div id="historial-tarjetas" class="d-md-none p-2"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
    const activoSelect = document.getElementById('activo_id');
    const activoDetalles = document.getElementById('activo-detalles');
    const formMovimiento = activoSelect.form;
    const historialUrl = formMovimiento.dataset.assetHistoryUrl;
    const historialPanel = document.getElementById('historial-activo');
    const historialCargando = document.getElementById('historial-cargando');
    const historialError = document.getElementById('historial-error');
    const historialVacio = document.getElementById('historial-vacio');
    const historialTabla = document.getElementById('historial-tabla');
    const historialRegistros = document.getElementById('historial-registros');
    const historialTarjetas = document.getElementById('historial-tarjetas');
    let solicitudHistorial = 0;

    function mostrarDetallesActivo() {
        const selectedOption = activoSelect.selectedOptions[0];

        if (!selectedOption || !selectedOption.value) {
            activoDetalles.hidden = true;
            return;
        }

        document.getElementById('detalle-activo').textContent = selectedOption.dataset.tipo || '—';
        document.getElementById('detalle-marca').textContent = selectedOption.dataset.marca || '—';
        document.getElementById('detalle-serial').textContent = selectedOption.dataset.serial || '—';
        document.getElementById('detalle-modelo').textContent = selectedOption.dataset.modelo || '—';
        activoDetalles.hidden = false;
    }

    async function cargarHistorialActivo() {
        const activoId = activoSelect.value;
        const solicitudActual = ++solicitudHistorial;

        historialRegistros.replaceChildren();
        historialTarjetas.replaceChildren();

        if (!activoId) {
            historialPanel.hidden = true;
            return;
        }

        historialPanel.hidden = false;
        historialCargando.hidden = false;
        historialError.hidden = true;
        historialVacio.hidden = true;
        historialTabla.hidden = true;

        try {
            const url = new URL(historialUrl, window.location.origin);
            url.searchParams.set('activo_id', activoId);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('No se pudo consultar el historial.');
            }

            const data = await response.json();

            if (solicitudActual !== solicitudHistorial) {
                return;
            }

            historialCargando.hidden = true;

            if (data.registros.length === 0) {
                historialVacio.hidden = false;
                return;
            }

            data.registros.forEach((registro, index) => {
                const fila = document.createElement('tr');
                const valores = [
                    index + 1,
                    registro.fecha_movimiento,
                    registro.rpm,
                    registro.movimiento,
                    registro.ciudad,
                    registro.oficina,
                    registro.guia || '—'
                ];

                valores.forEach(valor => {
                    const celda = document.createElement('td');
                    celda.textContent = valor ?? '—';
                    fila.appendChild(celda);
                });

                historialRegistros.appendChild(fila);

                const tarjeta = document.createElement('div');
                tarjeta.className = 'card border-0 shadow-sm mb-2';

                const cuerpo = document.createElement('div');
                cuerpo.className = 'card-body p-3';

                const encabezado = document.createElement('div');
                encabezado.className = 'd-flex justify-content-between align-items-start gap-2 mb-2';

                const titulo = document.createElement('div');
                const numero = document.createElement('span');
                numero.className = 'badge rounded-pill bg-primary me-2';
                numero.textContent = `#${index + 1}`;

                const tipo = document.createElement('span');
                tipo.className = 'fw-semibold';
                tipo.textContent = registro.movimiento || 'Movimiento';
                titulo.append(numero, tipo);

                const fecha = document.createElement('small');
                fecha.className = 'text-muted text-end';
                fecha.textContent = registro.fecha_movimiento || '—';

                encabezado.append(titulo, fecha);
                cuerpo.appendChild(encabezado);

                const detalles = document.createElement('div');
                detalles.className = 'row g-2';

                [
                    ['RPM', registro.rpm],
                    ['Ciudad', registro.ciudad],
                    ['Oficina', registro.oficina],
                    ['Guía', registro.guia]
                ].forEach(([etiqueta, valor]) => {
                    const columna = document.createElement('div');
                    columna.className = 'col-6';

                    const nombre = document.createElement('small');
                    nombre.className = 'text-muted d-block';
                    nombre.textContent = etiqueta;

                    const contenido = document.createElement('div');
                    contenido.className = 'fw-medium text-break';
                    contenido.textContent = valor || '—';

                    columna.append(nombre, contenido);
                    detalles.appendChild(columna);
                });

                cuerpo.appendChild(detalles);
                tarjeta.appendChild(cuerpo);
                historialTarjetas.appendChild(tarjeta);
            });

            historialTabla.hidden = false;
        } catch (error) {
            if (solicitudActual !== solicitudHistorial) {
                return;
            }

            historialCargando.hidden = true;
            historialError.textContent = 'No fue posible cargar el historial. Inténtalo nuevamente.';
            historialError.hidden = false;
        }
    }

    const ciudadSelect = document.getElementById('ciudad');
    const oficinaSelect = document.getElementById('oficina');
    const oldCiudadValue = @json(old('ciudad'));
    const oldOficinaValue = @json(old('oficina'));
    const guiaInput = document.getElementById('guia');
    const tipoMovimientoSelect = document.getElementById('tipo_movimiento');
    const campoNombrere = document.getElementById('campo-nombrere');
    const campoGuia = document.getElementById('campo-guia');
    const nombrereInput = document.getElementById('nombrere');

    function permiteCambiarUbicacion() {
        const selectedOption = tipoMovimientoSelect.selectedOptions[0];
        const nombre = (selectedOption?.textContent || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim()
            .toUpperCase()
            .replace(/\s*\/\s*/g, '/');

        return [
            'ENTREGADO',
            'ENVIADO',
            'ENTREGADO/ENVIADO',
            'ENVIADO/ENTREGADO',
            'TRASLADO/ENVIADO'
        ].includes(nombre);
    }

    function actualizarCamposRecepcion() {
        const selectedOption = tipoMovimientoSelect.selectedOptions[0];
        const nombre = (selectedOption?.textContent || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim()
            .toUpperCase()
            .replace(/\s*\/\s*/g, '/');

        const mostrar = [
            'RECIBIDO',
            'TRASLADO/ENVIADO',
            'ENTREGADO',
            'ENTREGADO/ENVIADO',
            'ENVIADO/ENTREGADO',
            'ENVIADO'
        ].includes(nombre);

        campoNombrere.hidden = !mostrar;
        campoGuia.hidden = !mostrar;
        nombrereInput.disabled = !mostrar;
        nombrereInput.required = mostrar;
        guiaInput.disabled = !mostrar;
        guiaInput.required = mostrar;

        const ubicacionEditable = permiteCambiarUbicacion();
        ciudadSelect.disabled = !ubicacionEditable;
        ciudadSelect.required = ubicacionEditable;
        oficinaSelect.required = ubicacionEditable;
        filtrarOficinasPorCiudad();
    }

    function validarMovimientoDuplicado() {
        const activoSeleccionado = activoSelect.selectedOptions[0];
        const movimientoSeleccionado = tipoMovimientoSelect.selectedOptions[0];

        if (!activoSeleccionado?.value
            || !movimientoSeleccionado?.value
            || activoSeleccionado.dataset.ultimoMovimiento !== movimientoSeleccionado.value) {
            return true;
        }

        const nombreMovimiento = movimientoSeleccionado.textContent.trim();
        tipoMovimientoSelect.value = '';
        actualizarCamposRecepcion();

        Swal.fire({
            icon: 'warning',
            title: 'Movimiento ya registrado',
            text: `Este activo ya tiene registrado el movimiento ${nombreMovimiento}.`,
            confirmButtonText: 'Aceptar'
        });

        return false;
    }

    function cargarUbicacionActualActivo(usarValoresAntiguos = false) {
        const selectedOption = activoSelect.selectedOptions[0];
        if (!selectedOption || !selectedOption.value) {
            ciudadSelect.value = '';
            oficinaSelect.value = '';
            filtrarOficinasPorCiudad();
            return;
        }

        if (usarValoresAntiguos && oldCiudadValue) {
            ciudadSelect.value = oldCiudadValue;
            oficinaSelect.value = oldOficinaValue;
        } else {
            ciudadSelect.value = selectedOption.dataset.ciudad || '';
            oficinaSelect.value = selectedOption.dataset.oficina || '';
        }

        filtrarOficinasPorCiudad();
    }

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

        oficinaSelect.disabled = !ciudadId || !permiteCambiarUbicacion();
    }

    activoSelect.addEventListener('change', () => {
        mostrarDetallesActivo();
        cargarHistorialActivo();
        cargarUbicacionActualActivo();
        if (!validarMovimientoDuplicado()) {
            return;
        }
        actualizarCamposRecepcion();
    });
    mostrarDetallesActivo();
    cargarHistorialActivo();
    cargarUbicacionActualActivo(true);

    ciudadSelect.addEventListener('change', filtrarOficinasPorCiudad);
    filtrarOficinasPorCiudad();

    tipoMovimientoSelect.addEventListener('change', () => {
        validarMovimientoDuplicado();
        actualizarCamposRecepcion();
    });
    actualizarCamposRecepcion();

    guiaInput.addEventListener('input', () => {
        guiaInput.value = guiaInput.value.replace(/\D/g, '');
    });

</script>

@endsection
