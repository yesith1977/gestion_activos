@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header text-white d-flex justify-content-between align-items-center"
            style="background-color:#0f172a;">

            <h3 class="mb-0">
                <i class="bi bi-person-fill"></i>
                <a href="/usuarios"
                    class="btn btn-outline-light btn-sm">

                    <i class="bi bi-arrow-left"></i>
                    Volver

                </a> Usuarios
            </h3>



        </div>



        @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        @endif

        <table class="table table-striped">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Rol</th>
                    <th>Correo</th>
                </tr>

            </thead>

            <tbody>

                @foreach($usuarios as $usuario)

                <tr>

                    <td>{{ $usuario->id }}</td>

                    <td>{{ $usuario->name }}</td>

                    <td>{{ $usuario->cedula }}</td>

                    <td> {{ $usuario->roles->first()?->name }}</td>

                    <td class="d-none d-md-table-cell">
                        {{ $usuario->email }}
                    </td>
                    <td>
                        <a href="/usuarios/{{ $usuario->id }}/edit"
                            class="btn btn-warning btn-sm">
                            ✏
                        </a>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

        <div class="p-3 d-flex">

            <a href="/usuarios/create"
                class="btn btn-success">

                <i class="bi bi-plus-circle"></i>
                Nuevo Usuario

            </a>

        </div>
    </div>

</div>

</div>

{{ $usuarios->links() }}



@endsection