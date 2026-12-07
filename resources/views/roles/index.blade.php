@extends('layouts.app')

@section('content')

<h2>Roles del Sistema</h2>

<table class="table table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Rol</th>
        </tr>
    </thead>

    <tbody>

    @foreach($roles as $rol)

        <tr>
            <td>{{ $rol->id }}</td>
            <td>{{ $rol->name }}</td>
        </tr>

    @endforeach

    </tbody>

</table>

@endsection