@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-person-fill-add"></i>
                Crear Usuario
            </h3>

            <a href="/usuarios"
                class="btn btn-outline-light btn-sm">

                <i class="bi bi-arrow-left"></i>
                Volver

            </a>

        </div>
        @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif
        <div class="card-body">
            <form method="POST"
                action="/usuarios">

                @csrf

                <div class="mb-3">

                    <label>Nombre</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">
                    <label>Cedula</label>
                    <input
                        type="text"
                        name="cedula"
                        class="form-control"
                        value="{{ old('cedula') }}">

                    @error('cedula')

                    <small class="text-danger">
                        {{ $message }}
                    </small>

                    @enderror

                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control">

                    @error('email')

                    <small class="text-danger">
                        {{ $message }}
                    </small>

                    @enderror

                </div>

                <div class="mb-3">

                    <label>Contraseña</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">
                    <label>Rol</label>

                    <select
                        name="rol"
                        class="form-select"
                        required>

                        <option value="">
                            Seleccione un rol
                        </option>

                        @foreach($roles as $rol)

                        <option value="{{ $rol->name }}">
                            {{ $rol->name }}
                        </option>

                        @endforeach

                    </select>
                </div>

                <button
                    class="btn btn-success">

                    Guardar

                </button>


            </form>


        </div>

    </div>

</div>


@endsection