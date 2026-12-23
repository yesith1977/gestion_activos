<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

	<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        @if (request()->routeIs('login'))
            <div class="guest-page">
                <main class="guest-shell">
                    <section class="guest-brand" aria-label="Gestión de Activos">
                        <a class="guest-brand__logo" href="/">
                            <span class="guest-brand__mark">
                                <x-application-logo />
                            </span>
                            <span>Gestión de Activos</span>
                        </a>

                        <div class="guest-brand__message">
                            <p class="guest-brand__eyebrow">Control inteligente de activos</p>
                            <h1>Todo lo que tu empresa tiene. En un solo lugar.</h1>
                            <p class="guest-brand__description">
                                Administra equipos, ubicaciones y movimientos con claridad.
                                Tu inventario, siempre bajo control.
                            </p>

                            <div class="guest-preview" aria-hidden="true">
                                <div class="guest-preview__top">
                                    <span><i></i>Inventario general</span>
                                    <span class="guest-preview__secure">Acceso protegido</span>
                                </div>
                                <div class="guest-preview__tiles">
                                    <div class="guest-preview__tile">
                                        <span class="guest-preview__icon">▦</span>
                                        <span><strong>Equipos</strong><small>Información organizada</small></span>
                                        <span class="guest-preview__arrow">↗</span>
                                    </div>
                                    <div class="guest-preview__tile">
                                        <span class="guest-preview__icon">⌖</span>
                                        <span><strong>Ubicaciones</strong><small>Todo en su lugar</small></span>
                                        <span class="guest-preview__arrow">↗</span>
                                    </div>
                                    <div class="guest-preview__tile">
                                        <span class="guest-preview__icon">⇄</span>
                                        <span><strong>Movimientos</strong><small>Trazabilidad clara</small></span>
                                        <span class="guest-preview__arrow">↗</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="guest-brand__footer">Plataforma de control interno · Acceso seguro</p>
                    </section>

                    <section class="guest-panel">
                        <div class="guest-card">
                            {{ $slot }}
                        </div>
                    </section>
                </main>
            </div>
        @else
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
                <div>
                    <a href="/">
                        <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>
            </div>
        @endif
    </body>
</html>
