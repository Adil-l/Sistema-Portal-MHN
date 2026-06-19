<?php

namespace App\Http\Controllers;

use App\Models\ContractTerm;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContractTermController extends Controller
{
    public function index()
    {
        return response()->json(
            ContractTerm::with(['creator', 'updater'])
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['content']) && !$request->hasFile('file')) {
            return response()->json([
                'message' => 'Adicione um ficheiro ou escreva os termos manualmente.',
            ], 422);
        }

        $contract = new ContractTerm();
        $contract->title = $validated['title'];
        $contract->content = $validated['content'] ?? null;
        $contract->is_active = $validated['is_active'] ?? true;
        $contract->created_by = $request->user()->id;
        $contract->updated_by = $request->user()->id;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $contract->file_path = $file->store('contracts', 'public');
            $contract->file_name = $file->getClientOriginalName();
            $contract->file_mime = $file->getMimeType();
        }

        $contract->save();
        $contract->load(['creator', 'updater']);

        AuditLogger::log(
            $request->user(),
            'created',
            'Termo/contrato criado',
            $contract,
            ['has_file' => $contract->has_file]
        );

        return response()->json([
            'message' => 'Termo guardado com sucesso!',
            'data' => $contract,
        ], 201);
    }

    public function update(Request $request, ContractTerm $contract)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
            'is_active' => 'nullable|boolean',
            'remove_file' => 'nullable|boolean',
        ]);

        $contract->title = $validated['title'];
        $contract->content = $validated['content'] ?? null;
        $contract->is_active = $validated['is_active'] ?? $contract->is_active;
        $contract->updated_by = $request->user()->id;

        if (!empty($validated['remove_file']) && $contract->file_path) {
            Storage::disk('public')->delete($contract->file_path);
            $contract->file_path = null;
            $contract->file_name = null;
            $contract->file_mime = null;
        }

        if ($request->hasFile('file')) {
            if ($contract->file_path) {
                Storage::disk('public')->delete($contract->file_path);
            }

            $file = $request->file('file');
            $contract->file_path = $file->store('contracts', 'public');
            $contract->file_name = $file->getClientOriginalName();
            $contract->file_mime = $file->getMimeType();
        }

        if (empty($contract->content) && empty($contract->file_path)) {
            return response()->json([
                'message' => 'O termo precisa de ficheiro ou conteúdo manual.',
            ], 422);
        }

        $contract->save();
        $contract->load(['creator', 'updater']);

        AuditLogger::log(
            $request->user(),
            'updated',
            'Termo/contrato atualizado',
            $contract,
            ['has_file' => $contract->has_file]
        );

        return response()->json([
            'message' => 'Termo atualizado com sucesso!',
            'data' => $contract,
        ]);
    }

    public function destroy(Request $request, ContractTerm $contract)
    {
        if ($contract->file_path) {
            Storage::disk('public')->delete($contract->file_path);
        }

        AuditLogger::log(
            $request->user(),
            'deleted',
            'Termo/contrato removido',
            $contract,
            ['title' => $contract->title]
        );

        $contract->delete();

        return response()->json(['message' => 'Termo removido com sucesso.']);
    }

    public function download(ContractTerm $contract)
    {
        if (!$contract->file_path || !Storage::disk('public')->exists($contract->file_path)) {
            abort(404, 'Ficheiro não encontrado.');
        }

        return Storage::disk('public')->download($contract->file_path, $contract->file_name ?? basename($contract->file_path));
    }
}
