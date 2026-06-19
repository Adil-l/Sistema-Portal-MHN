<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Support\AuditLogger;
use Spatie\Permission\Models\Permission;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required',
        ]);

        $user = User::where('login', $credentials['login'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password) || !$user->is_active) {
            return response()->json(['message' => 'Credenciais inválidas ou conta inativa.'], 401);
        }

        // 1. Gera o token de acesso
        $token = $user->createToken('auth_token')->plainTextToken;
        $permissions = $user->getAllPermissions()->pluck('name')->values();

        if ($this->isAdminProfile($user->profile) && $permissions->isEmpty()) {
            $permissions = Permission::pluck('name')->values();
        }

        AuditLogger::log(
            $user,
            'login',
            "Sessão iniciada: {$user->login}",
            $user,
            ['profile' => $user->profile]
        );

        // 2. RETORNO ATUALIZADO: Enviamos as permissões para o Frontend
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'login' => $user->login,
                'profile' => $user->profile,
                // Aqui extraímos apenas os nomes das permissões: ["samples.view", "users.manage", ...]
                'permissions' => $permissions
            ]
        ]);
    }

    private function isAdminProfile(?string $profile): bool
    {
        return in_array(strtolower((string) $profile), ['admin', 'administrador'], true);
    }

    public function logout(Request $request)
    {
        AuditLogger::log(
            $request->user(),
            'logout',
            "Sessão encerrada: {$request->user()->login}",
            $request->user()
        );

        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sessão encerrada.']);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Senha atual incorreta.'], 422);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        AuditLogger::log(
            $user,
            'updated',
            'Senha atualizada',
            $user
        );

        return response()->json(['message' => 'Senha alterada com sucesso!']);
    }
}
