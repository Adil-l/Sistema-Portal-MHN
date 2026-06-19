<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\Freezer;
use App\Models\Processing;
use App\Models\ProblemReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStats()
    {
        $hotFreezers = Freezer::where('temperature', '>', -20)->get();
        $openProblems = ProblemReport::with('reporter')
            ->where('status', 'open')
            ->latest()
            ->get();

        $alertItems = $hotFreezers->map(function ($freezer) {
            return [
                'kind' => 'freezer',
                'title' => "Temperatura crítica em {$freezer->code}",
                'message' => "{$freezer->name} reporta {$freezer->temperature}°C.",
            ];
        })->values()->all();

        foreach ($openProblems as $problem) {
            $alertItems[] = [
                'kind' => 'problem',
                'title' => $problem->type ?: 'Problema técnico',
                'message' => $problem->description,
            ];
        }

        // SQLite compatible monthly growth
        $monthlyGrowth = Sample::select(
            DB::raw("DATE_FORMAT(collected_at, '%m') as month_num"),
            DB::raw("count(*) as count")
        )
            ->whereNotNull('collected_at')
            ->groupBy('month_num')
            ->orderBy('month_num', 'asc')
            ->get()
            ->map(function ($item) {
                $months = [
                    '01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr',
                    '05' => 'Mai', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
                    '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez'
                ];
                return [
                    'month' => $months[$item->month_num] ?? $item->month_num,
                    'count' => $item->count
                ];
            });

        return response()->json([
            // 1. Cards de Topo (KPIs)
            'total_samples' => Sample::count(),
            'total_species' => Sample::distinct('species')->count(),
            'active_freezers' => Freezer::where('is_active', true)->count(),
            'open_problem_reports' => $openProblems->count(),

            // 2. Alertas Reais
            'critical_alerts' => [
                'count' => count($alertItems),
                'message' => count($alertItems)
                    ? collect($alertItems)->pluck('message')->take(3)->implode(' | ')
                    : 'Monitorização estável.',
                'items' => $alertItems,
            ],

            // 3. Gráfico de Barras: Distribuição por Tipo de Amostra
            'sample_types_chart' => Sample::select('sample_type as name', DB::raw('count(*) as value'))
                ->groupBy('sample_type')
                ->get(),

            // 4. Evolução de Recolhas
            'monthly_growth' => $monthlyGrowth,

            // 5. Atividade Recente
            'recent_activity' => Sample::with(['container.freezer'])
                ->latest()
                ->limit(4)
                ->get()
                ->map(function ($sample) {
                    return [
                        'description' => "Nova amostra registada: {$sample->lab_code}",
                        'time' => $sample->created_at->diffForHumans(),
                        'type' => 'addition',
                        'sort_at' => $sample->created_at?->timestamp,
                    ];
                })
                ->concat(
                    $openProblems->take(2)->map(function ($problem) {
                        return [
                            'description' => 'Problema reportado: ' . ($problem->type ?: 'Ocorrência técnica'),
                            'time' => $problem->created_at->diffForHumans(),
                            'type' => 'issue',
                            'sort_at' => $problem->created_at?->timestamp,
                        ];
                    })
                )
                ->sortByDesc('sort_at')
                ->values()
                ->take(6),

            // 6. Estado das Geleiras e Ocupação
            'freezer_status' => Freezer::all()->map(function ($f) {
                // Cálculo de ocupação simplificado: total de amostras nesta geleira vs capacidade fixa (ex: 500)
                $sampleCount = Sample::whereHas('container', function($q) use ($f) {
                    $q->where('freezer_id', $f->id);
                })->count();
                $occupancy = min(100, round(($sampleCount / 500) * 100));

                return [
                    'name' => $f->name,
                    'code' => $f->code,
                    'temperature' => (float) $f->temperature,
                    'is_active' => (bool) $f->is_active,
                    'occupancy' => $occupancy,
                    'alert' => $f->temperature > -20
                ];
            }),

            // 7. Avaliação das Amostras
            'sample_evaluations' => Sample::select('evaluation as name', DB::raw('count(*) as value'))
                ->whereNotNull('evaluation')
                ->groupBy('evaluation')
                ->get(),

            // 8. Distribuição Taxonómica (Por Classe)
            'taxonomic_distribution' => Sample::select('species_class as name', DB::raw('count(*) as value'))
                ->whereNotNull('species_class')
                ->groupBy('species_class')
                ->get(),
        ]);
    }

    private function calculateOccupancy()
    {
        // Exemplo: Percentagem de slots ocupados em todas as geleiras
        // No teu print aparece "78% GL-02 Cheia"
        return 78;
    }

    private function getAlertCount()
    {
        // Conta alertas críticos como o de temperatura (-18°C) que aparece no print
        return 3;
    }

    private function getTaxonomicData()
    {
        // Agrupa por classe para o gráfico de barras (Mammalia, Aves, etc.)
        return Sample::select('species_class as name', DB::raw('count(*) as value'))
            ->groupBy('species_class')
            ->get();
    }
}
