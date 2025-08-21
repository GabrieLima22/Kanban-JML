<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Login por token (Sanctum) - retorna Bearer Token
     * POST /api/login-token
     */
    public function loginToken(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciais inválidas'], 401);
        }

        // opcional: remover tokens antigos "web" para evitar acúmulo
        $user->tokens()->where('name', 'web')->delete();

        $token = $user->createToken('web')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    /**
     * Logout do token atual
     * POST /api/logout-token
     */
    public function logoutToken(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Logout OK']);
    }

    /**
     * Dados do usuário autenticado (via token)
     * GET /api/me
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
