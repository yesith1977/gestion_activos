@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-person-gear"></i>
                Editar Usuario
            </h3>

            <a href="/usuarios"
                class="btn btn-outline-light btn-sm">

                <i class="bi bi-arrow-left"></i>
                Volver

            </a>

        </div>

        <div class="card-body">

            <form method="POST"
                action="/usuarios/{{ $usuario->id }}">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label>Cédula</label>

                    <input
                        type="text"
                        name="cedula"
                        class="form-control"
                        value="{{ $usuario->cedula }}">

                </div>

                <div class="mb-3">

                    <label>Nombre</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ $usuario->name }}">

                </div>

                <div class="mb-3">

                    <label>Correo</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ $usuario->email }}">

                </div>

                <div class="mb-3">

                    <label>Rol</label>

                    <select
                        name="rol"
                        class="form-select">

                        @foreach($roles as $rol)

                        <option
                            value="{{ $rol->name }}"

                            {{ $usuario->hasRole($rol->name) ? 'selected' : '' }}>

                            {{ $rol->name }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <button
                    class="btn btn-success">

                    Guardar Cambios

                </button>

            </form>

        </div>

    </div>

</div>

@endsection