<?php

namespace App\Http\Controllers;

use App\Models\ProblemReport;
use App\Support\AuditLogger;
use Illuminate\Http\Request;

class ProblemReportController extends Controller
{
    public function index(Request $request)
    {
        $query = ProblemReport::with(['reporter', 'resolver'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'nullable|string|max:100',
            'description' => 'required|string|max:2000',
        ]);

        $validated['reported_by'] = $request->user()->id;

        $problem = ProblemReport::create($validated)->load('reporter');

        AuditLogger::log(
            $request->user(),
            'created',
            'Problema técnico reportado',
            $problem,
            ['type' => $problem->type, 'status' => $problem->status]
        );

        return response()->json([
            'message' => 'Problema registado com sucesso!',
            'data' => $problem,
        ], 201);
    }

    public function updateStatus(Request $request, ProblemReport $problem)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,resolved',
        ]);

        $problem->status = $validated['status'];

        if ($validated['status'] === 'resolved') {
            $problem->resolved_at = now();
            $problem->resolved_by = $request->user()->id;
        } else {
            $problem->resolved_at = null;
            $problem->resolved_by = null;
        }

        $problem->save();
        $problem->load(['reporter', 'resolver']);

        AuditLogger::log(
            $request->user(),
            'updated',
            'Estado de problema técnico atualizado',
            $problem,
            ['status' => $problem->status]
        );

        return response()->json([
            'message' => 'Estado do problema atualizado!',
            'data' => $problem,
        ]);
    }
}
