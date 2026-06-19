<?php

namespace App\Http\Controllers;

use App\Models\Processing;
use App\Models\Sample;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProcessingController extends Controller
{
    // 1. Listar Histórico de Extrações (Tabela Inferior)
    public function index()
    {
        return response()->json(
            Processing::with(['sample', 'technician'])->orderBy('created_at', 'desc')->get()
        );
    }

    // 2. Estatísticas para os Cards de Topo
    public function getStats()
    {
        $total = Processing::count();
        if ($total == 0) {
            return response()->json([
                'avg_purity' => 0,
                'avg_concentration' => 0,
                'success_rate' => 0
            ]);
        }

        return response()->json([
            'avg_purity' => round(Processing::avg('ratio_260_280'), 2),
            'avg_concentration' => round(Processing::avg('concentration'), 2),
            // Taxa de sucesso: Pureza entre 1.7 e 2.0 (padrão laboratorial)
            'success_rate' => round((Processing::whereBetween('ratio_260_280', [1.7, 2.0])->count() / $total) * 100, 1)
        ]);
    }

    // 3. Registar Novo Processamento (Botão Roxo)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sample_id'       => 'required|exists:samples,id',
            'extraction_type' => 'required|string',
            'protocol'        => 'required|string',
            'volume'          => 'required|numeric',
            'concentration'   => 'required|numeric',
            'ratio_260_280'   => 'required|numeric',
            'lab_notes'       => 'nullable|string'
        ]);

        $validated['user_id'] = Auth::id(); // Dr. Marci (Utilizador Logado)

        $processing = DB::transaction(function () use ($validated) {
            $proc = Processing::create($validated);
            
            // Atualiza o status da amostra original automaticamente
            Sample::where('id', $validated['sample_id'])->update(['status' => 'processada']);
            
            return $proc;
        });

        AuditLogger::log(
            $request->user(),
            'created',
            'Processamento registado',
            $processing,
            [
                'sample_id' => $processing->sample_id,
                'extraction_type' => $processing->extraction_type,
            ]
        );

        return response()->json([
            'message' => 'Processamento registado e status da amostra atualizado!',
            'data' => $processing->load('sample')
        ], 201);
    }

    // 4. Detalhes de uma extração
    public function show(Processing $processing)
    {
        return response()->json($processing->load(['sample', 'technician']));
    }

    // 5. Editar Notas (Botão "Gerir" na tabela)
    public function update(Request $request, Processing $processing)
    {
        $validated = $request->validate([
            'lab_notes' => 'nullable|string',
            // Podes permitir editar outros campos se necessário
        ]);

        $processing->update($validated);
        AuditLogger::log(
            $request->user(),
            'updated',
            'Notas de processamento atualizadas',
            $processing
        );
        return response()->json(['message' => 'Notas atualizadas!']);
    }
}
