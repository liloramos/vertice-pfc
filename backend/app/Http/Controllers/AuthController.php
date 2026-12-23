<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class AuthController
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:255'],
            'company_id' => ['missing'],
        ]);

        $user = User::whereRaw('lower(email) = lower(?)', [$data['email']])->first();

        if (! $user || ! Hash::check($data['password'], $user->password_hash) || ! $user->canAccessCrm()) {
            return response()->json(['message' => 'Credenciais inválidas ou acesso indisponível.'], 401);
        }

        $expiresAt = now()->addHours(2);
        $token = $user->createToken('crm', ['company:'.$user->company_id], $expiresAt);

        return response()->json([
            'access_token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
        ])->header('Cache-Control', 'no-store');
    }

    public function me(Request $request): array
    {
        $user = $request->user();

        return $user->only(['id', 'name', 'email', 'role', 'company_id'])
            + ['company' => $user->company->only(['id', 'name'])];
    }

    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
