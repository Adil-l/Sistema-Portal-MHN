<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $query = User::with('permissions')->where('id', '!=', auth()->id());

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('login', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('profile') && $request->profile != '') {
            $query->where('profile', $request->profile);
        }

        $status = $request->input('status', $request->input('is_active'));
        if ($status !== null && $status !== '') {
            $isActive = ($status === 'active' || $status == '1');
            $query->where('is_active', $isActive);
        }

        $perPage = min(max((int) $request->input('per_page', 15), 1), 100);

        return response()->json($query->latest()->paginate($perPage));
    }
    public function store(Request $request)
    {
        // 1. Validação dos dados baseada no seu print
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'login' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'profile' => 'required',
            'expires_at' => 'nullable|date',
            'permissions' => 'array' // As checkboxes do formulário
        ]);

        // 2. Criar o Utilizador
        $user = User::create([
            'name' => $validated['name'],
            'login' => $validated['login'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profile' => $validated['profile'],
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        // 3. Atribuir as permissões selecionadas (Spatie Permission)
        if ($request->has('permissions')) {
            $user->givePermissionTo($request->permissions);
        }

        AuditLogger::log(
            $request->user(),
            'created',
            "Utilizador criado: {$user->login}",
            $user,
            ['profile' => $user->profile]
        );

        return response()->json([
            'message' => 'Utilizador criado com sucesso!',
            'user' => $user
        ], 201);
    }

    // 1. Ver dados de um utilizador específico (para carregar no Modal de Edição)
    public function show(User $user)
    {
        return response()->json([
            'user' => $user,
            'permissions' => $user->getPermissionNames() // Retorna as permissões atuais
        ]);
    }

    // 2. Editar Utilizador
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'login' => "required|string|unique:users,login,{$user->id}",
            'email' => "required|email|unique:users,email,{$user->id}",
            'password' => 'nullable|min:6', // Senha é opcional na edição
            'profile' => 'required',
            'expires_at' => 'nullable|date',
            'permissions' => 'array'
        ]);

        $user->update([
            'name' => $validated['name'],
            'login' => $validated['login'],
            'email' => $validated['email'],
            'profile' => $validated['profile'],
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        // Sincroniza as permissões (remove as antigas e coloca as novas marcadas no print)
        if ($request->has('permissions')) {
            $user->syncPermissions($validated['permissions']);
        }

        AuditLogger::log(
            $request->user(),
            'updated',
            "Utilizador atualizado: {$user->login}",
            $user,
            ['profile' => $user->profile]
        );

        return response()->json(['message' => 'Utilizador atualizado com sucesso!']);
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => 'required|min:6',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        AuditLogger::log(
            $request->user(),
            'updated',
            "Senha redefinida para o utilizador: {$user->login}",
            $user,
            ['password_reset' => true]
        );

        return response()->json(['message' => 'Senha redefinida com sucesso!']);
    }

    // 3. Ativar/Desativar (O substituto do Delete)
    public function toggleStatus(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'ativado' : 'desativado';
        AuditLogger::log(
            auth()->user(),
            'updated',
            "Estado do utilizador alterado: {$user->login}",
            $user,
            ['is_active' => $user->is_active]
        );
        return response()->json(['message' => "Utilizador {$status} com sucesso!"]);
    }
}
