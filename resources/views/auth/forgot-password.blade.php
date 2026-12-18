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
            RECUPERAR ACCESO
        </div>

        <h1 style="
            color:#0B1F4D;
            font-size:42px;
            margin-bottom:20px;
        ">
            ¿Olvidaste tu contraseña?
        </h1>

        <p style="
            color:#6B7280;
            margin-bottom:30px;
        ">
            Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.
        </p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label>
                Correo electrónico
            </label>

            <input
                type="email"
                name="email"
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
                Enviar enlace
            </button>

            <div style="text-align:center;margin-top:20px;">
                <a href="{{ route('login') }}">
                    Volver al inicio de sesión
                </a>
            </div>
@if(session('status'))
    <div style="
        background:#DCFCE7;
        color:#166534;
        border:1px solid #86EFAC;
        padding:15px;
        border-radius:10px;
        margin-bottom:20px;
        text-align:center;
    ">
        {{ session('status') }}
    </div>
@endif

@error('email')
    <div style="
        background:#FEE2E2;
        color:#991B1B;
        border:1px solid #FCA5A5;
        padding:15px;
        border-radius:10px;
        margin-bottom:20px;
        text-align:center;
    ">
        {{ $message }}
    </div>
@enderror

        </form>

    </div>

</div>

@endsection