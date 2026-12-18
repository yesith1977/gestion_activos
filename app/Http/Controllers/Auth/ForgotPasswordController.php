<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

public function store(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    if ($status === Password::RESET_LINK_SENT) {

        return back()->with(
            'status',
            '✅ Correo enviado correctamente. Revisa tu bandeja de entrada o la carpeta de spam.'
        );
    }

    return back()->withErrors([
        'email' => '❌ No fue posible enviar el correo o el email no existe.'
    ]);
}
}