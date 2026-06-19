<?php

namespace App\Http\Controllers;

use App\Models\Freezer;
use App\Models\Container;
use App\Models\Sample;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FreezerController extends Controller
{
    // Listar todas as geleiras (para a tabela principal)
    public function index()
    {
        return response()->json(Freezer::all());
    }

    public function listActive()
{
    return response()->json(
        // Forçamos o nome da coluna no JSON para 'name'
        Freezer::where('is_active', true)
            ->select('id', 'name', 'code') // Troque 'name' pelo nome real da coluna se for diferente
            ->get()
    );
}
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string',
            'code'        => 'required|unique:freezers',
            'temperature' => 'required|numeric',
            'type'        => 'required|in:processada,nao_processada',
            'location'    => 'required|string',
            'description' => 'nullable|string',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
        ]);

        $freezer = Freezer::create($data);
        AuditLogger::log(
            $request->user(),
            'created',
            "Geleira criada: {$freezer->code}",
            $freezer,
            ['type' => $freezer->type, 'temperature' => $freezer->temperature]
        );
        return response()->json($freezer, 201);
    }

    // Editar dados básicos da geleira
    public function update(Request $request, Freezer $freezer)
    {
        $data = $request->validate([
            'name'        => 'required|string',
            'code'        => "required|unique:freezers,code,{$freezer->id}",
            'temperature' => 'required|numeric',
            'type'        => 'required|in:processada,nao_processada',
            'location'    => 'required|string',
            'description' => 'nullable|string',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
        ]);

        $freezer->update($data);
        AuditLogger::log(
            $request->user(),
            'updated',
            "Geleira atualizada: {$freezer->code}",
            $freezer,
            ['type' => $freezer->type, 'temperature' => $freezer->temperature]
        );
        return response()->json(['message' => 'Geleira atualizada!', 'data' => $freezer]);
    }

    public function destroy(Request $request, Freezer $freezer)
    {
        DB::transaction(function () use ($request, $freezer) {
            $containerIds = Container::where('freezer_id', $freezer->id)->pluck('id');

            $detachedSamples = 0;
            if ($containerIds->isNotEmpty()) {
                $detachedSamples = Sample::whereIn('container_id', $containerIds)->update([
                    'container_id' => null,
                ]);
            }

            AuditLogger::log(
                $request->user(),
                'deleted',
                "Geleira eliminada: {$freezer->code}",
                $freezer,
                [
                    'containers_deleted' => $containerIds->count(),
                    'samples_detached' => $detachedSamples,
                ]
            );

            $freezer->delete();
        });

        return response()->json(['message' => 'Geleira eliminada com sucesso.']);
    }

    public function show(Freezer $freezer)
    {
        return response()->json($freezer->load('structure'));
    }

    // Ativar ou Desativar uma geleira
    public function toggleStatus(Request $request, Freezer $freezer)
    {
        $freezer->is_active = !$freezer->is_active;
        $freezer->save();

        AuditLogger::log(
            $request->user(),
            'updated',
            "Estado da geleira alterado: {$freezer->code}",
            $freezer,
            ['is_active' => $freezer->is_active]
        );

        return response()->json(['message' => 'Status alterado com sucesso!']);
    }

    public function generateContainers(Request $request, Freezer $freezer)
    {
        $request->validate([
            'parent_id' => 'nullable|exists:containers,id',
            'category' => 'required|string',
            'prefix' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);

        $newContainers = [];

        DB::transaction(function () use ($request, $freezer, &$newContainers) {
            for ($i = 1; $i <= $request->quantity; $i++) {
                $newContainers[] = Container::create([
                    'freezer_id' => $freezer->id,
                    'parent_id' => $request->parent_id,
                    'category' => $request->category,
                    'name' => $request->prefix . " " . str_pad($i, 2, '0', STR_PAD_LEFT)
                ]);
            }
        });

        AuditLogger::log(
            $request->user(),
            'created',
            "Estrutura gerada na geleira: {$freezer->code}",
            $freezer,
            ['category' => $request->category, 'quantity' => $request->quantity]
        );

        return response()->json(['message' => 'Estrutura gerada!', 'data' => $newContainers]);
    }
}