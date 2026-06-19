<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\Freezer;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function globalSearch(Request $request)
    {
        $term = (string) ($request->query('query') ?? $request->query('q') ?? '');

        if (strlen($term) < 2) {
            return response()->json([]);
        }

        // 1. Buscar em Amostras (Cód. Campo, Cód. Lab ou Espécie)
        $samples = Sample::where('field_code', 'LIKE', "%{$term}%")
            ->orWhere('lab_code', 'LIKE', "%{$term}%")
            ->orWhere('species', 'LIKE', "%{$term}%")
            ->limit(5)
            ->get(['id', 'lab_code', 'species', 'status'])
            ->map(function($item) {
                $item->type = 'Amostra';
                $item->icon = 'beaker'; // Para o front saber qual ícone usar
                return $item;
            });

        // 2. Buscar em Geleiras
        $freezers = Freezer::where('name', 'LIKE', "%{$term}%")
            ->orWhere('code', 'LIKE', "%{$term}%")
            ->limit(3)
            ->get(['id', 'name', 'code', 'location'])
            ->map(function($item) {
                $item->type = 'Geleira';
                $item->icon = 'snowflake';
                return $item;
            });

        // 3. Buscar em Utilizadores
        $users = User::where('name', 'LIKE', "%{$term}%")
            ->limit(3)
            ->get(['id', 'name', 'login'])
            ->map(function($item) {
                $item->type = 'Utilizador';
                $item->icon = 'user';
                return $item;
            });

        // Junta tudo num único resultado organizado
        return response()->json($samples->concat($freezers)->concat($users));
    }
}