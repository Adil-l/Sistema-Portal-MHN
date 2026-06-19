<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Support\AuditLogger;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        // Iniciamos a query apenas com equipamentos ativos
        $query = Equipment::where('is_active', true);

        // 1. Filtro de Pesquisa (Nome ou Número de Património)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('patrimony_id', 'like', "%{$search}%");
            });
        }

        // 2. Filtro por Tipo (Frigorífico, Arca, etc.)
        if ($request->has('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        // 3. Filtro por Estado (Operacional, Manutenção, etc.)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 4. Retornar os resultados (Pode usar paginate ou get)
        // Se no front você espera uma lista simples, use get(). 
        // Se quiser paginação como nas amostras, use paginate(10).
        return response()->json($query->latest()->get());
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'patrimony_id' => 'required|unique:equipment',
            'status' => 'required',
            'tech_doc_link' => 'nullable|url',
            'notes' => 'nullable|string'
        ]);

        $equipment = Equipment::create($validated);

        AuditLogger::log(
            $request->user(),
            'created',
            "Equipamento registado: {$equipment->patrimony_id}",
            $equipment,
            ['type' => $equipment->type, 'status' => $equipment->status]
        );

        return response()->json(['message' => 'Equipamento registado!', 'data' => $equipment], 201);
    }

    public function show(Equipment $equipment)
    {
        return response()->json($equipment);
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'patrimony_id' => "required|unique:equipment,patrimony_id,{$equipment->id}",
            'status' => 'required',
            'tech_doc_link' => 'nullable|url',
            'notes' => 'nullable|string'
        ]);

        $equipment->update($validated);

        AuditLogger::log(
            $request->user(),
            'updated',
            "Equipamento atualizado: {$equipment->patrimony_id}",
            $equipment,
            ['type' => $equipment->type, 'status' => $equipment->status]
        );

        return response()->json([
            'message' => 'Equipamento atualizado com sucesso!',
            'data' => $equipment
        ]);
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->is_active = false;
        $equipment->save();

        AuditLogger::log(
            request()->user(),
            'deleted',
            "Equipamento removido do ativo: {$equipment->patrimony_id}",
            $equipment,
            ['is_active' => $equipment->is_active]
        );

        return response()->json([
            'message' => 'Equipamento removido do sistema ativo.'
        ]);
    }
}
