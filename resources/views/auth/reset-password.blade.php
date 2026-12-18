@extends('layouts.guestreset')

@section('content')

<div style="
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f3f4f6;
">

    <div style="
        width:600px;
        background:white;
        padding:50px;
        border-radius:20px;
        box-shadow:0 0 20px rgba(0,0,0,.10);
    ">

        <div style="
            color:#10B981;
            font-weight:bold;
            letter-spacing:3px;
            margin-bottom:20px;
        ">
            NUEVA CONTRASEÑA
        </div>

        <h1 style="
            color:#0B1F4D;
            font-size:42px;
            margin-bottom:20px;
        ">
            Restablecer contraseña
        </h1>

        <p style="
            color:#6B7280;
            margin-bottom:30px;
        ">
            Ingresa tu nueva contraseña para acceder nuevamente al sistema.
        </p>

        <form method="POST" action="{{ url('/reset-password') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <label>Correo electrónico</label>

            <input
                type="email"
                name="email"
                value="{{ old('email', request()->email) }}"
                required
                style="
                    width:100%;
                    padding:15px;
                    border:1px solid #ddd;
                    border-radius:10px;
                    margin-top:8px;
                    margin-bottom:20px;
                ">

            <label>Nueva contraseña</label>

            <input
                type="password"
                name="password"
                required
                style="
                    width:100%;
                    padding:15px;
                    border:1px solid #ddd;
                    border-radius:10px;
                    margin-top:8px;
                    margin-bottom:20px;
                ">

            <label>Confirmar contraseña</label>

            <input
                type="password"
                name="password_confirmation"
                required
                style="
                    width:100%;
                    padding:15px;
                    border:1px solid #ddd;
                    border-radius:10px;
                    margin-top:8px;
                    margin-bottom:30px;
                ">

            <button
                type="submit"
                style="
                    width:100%;
                    background:#10B981;
                    color:white;
                    border:none;
                    padding:16px;
                    border-radius:10px;
                    font-weight:bold;
                    cursor:pointer;
                ">
                Cambiar contraseña
            </button>

        </form>

    </div>

</div>

@endsection