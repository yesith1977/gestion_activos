<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1">

    <title>Gestión de Activos</title>

	<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="{{ asset('css/mov.css') }}?v={{ filemtime(public_path('css/mov.css')) }}">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>


<body>

    <div class="d-flex">

        <!-- SIDEBAR -->

        <div id="sidebar"
            class="sidebar text-white p-3">

		<div class="logo-container d-flex flex-column align-items-center text-center mb-4">

    <img src="{{ asset('favicon.png') }}"
         alt="MOV"
         style="width: 100px; height: 100px; object-fit: contain; display: block;">

    <small class="text-secondary mt-2 d-block">
        Gestión de Activos
    </small>

</div>

            @auth

            <div class="user-panel text-center">

                <div class="">

                    <i class="bi bi-person-circle"></i>

                    {{ Auth::user()->name }}

                </div>

                <div class="text-center mt-2">

                    <small class="text-light">

                        <i class="bi bi-calendar-event"></i>

                        {{ now()->format('d/m/Y') }}

                    </small>

                </div>

            </div>

            @endauth

            <div class="sidebar-menu">

                <a href="/dashboard">

                    <i class="bi bi-speedometer2"></i>

                    Dashboard

                </a>

                <a href="/activos">

                    <i class="bi bi-hdd-rack-fill"></i>

                    Activos

                </a>

                <a href="/ciudades">

                    <i class="bi bi-geo-alt-fill"></i>

                    Ciudades

                </a>

                <a href="/oficinas">

                    <i class="bi bi-building-fill"></i>

                    Oficinas

                </a>

                <a href="{{ route('movimientos.create') }}">

                    <i class="bi bi-arrow-left-right"></i>

                    Movimientos

                </a>

                <a href="#">

                    <i class="bi bi-file-earmark-text"></i>

                    Protocolos

                </a>

                <a href="#">

                    <i class="bi bi-graph-up"></i>

                    Reportes

                </a>
                @role('Administrador')
                <a href="/usuarios">

                    <i class="bi bi-people-fill"></i>

                    Usuarios

                </a>

                <a href="/roles">

                    <i class="bi bi-shield-lock-fill"></i>

                    Roles

                </a>
                @endrole
            </div>

            @auth

            <hr>

            <form method="POST"
                action="{{ route('logout') }}">

                @csrf

                <button class="btn btn-danger w-100">

                    <i class="bi bi-box-arrow-right"></i>

                    Cerrar Sesión

                </button>

            </form>

            @endauth

        </div>

        <div id="sidebarOverlay"></div>
        <!-- CONTENIDO -->

        <div class="content-area">

            <!-- BARRA SUPERIOR -->

            <div class="bg-white border-bottom p-2 d-flex align-items-center">

                <button
                    type="button"
                    id="toggleSidebar"
                    style="border:none;background:none;box-shadow:none">

                    <i class="bi bi-list -list"></i>

                </button>

            </div>


            <!-- CONTENIDO -->

            <div class="p-3">

                @yield('content')

            </div>

        </div>

    </div>
<script src="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.umd.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Movimiento guardado',
            text: @json(session('success')),
            confirmButtonText: 'Aceptar'
        });
    </script>
    @elseif(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'No se pudo guardar',
            text: @json(session('error')),
            confirmButtonText: 'Aceptar'
        });
    </script>
    @elseif($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Datos inválidos',
            text: @json($errors->first()),
            confirmButtonText: 'Aceptar'
        });
    </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const btn = document.getElementById('toggleSidebar');

            btn.addEventListener('click', function() {

                if (window.innerWidth <= 768) {

                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('show');

                } else {

                    sidebar.classList.toggle('sidebar-collapsed');

                }

            });

            overlay.addEventListener('click', function() {

                sidebar.classList.remove('show');
                overlay.classList.remove('show');

            });

        });
    </script>



</body>

</html>
