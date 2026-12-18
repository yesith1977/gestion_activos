<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if (! Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ]))
        {
            return response()->json([
                'success' => false
            ],401);
        }

        $user = Auth::user();

        $token = $user->createToken('mov')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $user
        ]);
    }
}