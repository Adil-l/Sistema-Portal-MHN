<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Processing;
use App\Models\Sample;
use App\Support\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function export(Request $request, string $resource)
    {
        $format = $request->string('format', 'csv')->toString();

        if (!in_array($format, ['csv', 'pdf'])) {
            abort(422, 'Formato não suportado. Use CSV ou PDF.');
        }

        [$rows, $filename, $title] = match ($resource) {
            'samples' => [$this->samplesRows($request), "biobanco_samples.{$format}", 'Relatório de Amostras'],
            'processings' => [$this->processingsRows($request), "biobanco_processings.{$format}", 'Relatório de Processamentos'],
            'equipment' => [$this->equipmentRows($request), "biobanco_equipment.{$format}", 'Relatório de Equipamentos'],
            'audit' => [$this->auditRows($request), "biobanco_auditoria.{$format}", 'Relatório de Auditoria'],
            default => abort(404, 'Recurso de relatório não encontrado.'),
        };

        AuditLogger::log(
            $request->user(),
            'report_exported',
            "Relatório exportado: {$resource} ({$format})",
            null,
            ['resource' => $resource, 'format' => $format]
        );

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('reports.generic', [
                'title' => $title,
                'rows' => $rows,
                'headers' => !empty($rows) ? array_keys($rows[0]) : [],
            ]);

            return $pdf->download($filename);
        }

        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output', 'w');

            if (empty($rows)) {
                fputcsv($output, ['Sem dados']);
                fclose($output);
                return;
            }

            fputcsv($output, array_keys($rows[0]));

            foreach ($rows as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function samplesRows(Request $request): array
    {
        $query = Sample::with(['collector', 'container.parent', 'container.freezer'])->latest();

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        return $query->get()->map(function (Sample $sample) {
            return [
                'id' => $sample->id,
                'lab_code' => $sample->lab_code,
                'field_code' => $sample->field_code,
                'species' => $sample->species,
                'sample_type' => $sample->sample_type_label,
                'origin' => $sample->origin,
                'location' => $sample->full_location,
                'status' => $sample->status,
                'collector' => $sample->collector?->name,
                'created_at' => optional($sample->created_at)->format('Y-m-d H:i:s'),
            ];
        })->all();
    }

    private function processingsRows(Request $request): array
    {
        $query = Processing::with(['sample', 'technician'])->latest();

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        return $query->get()->map(function (Processing $processing) {
            return [
                'id' => $processing->id,
                'sample_lab_code' => $processing->sample?->lab_code,
                'extraction_type' => $processing->extraction_type,
                'protocol' => $processing->protocol,
                'volume' => $processing->volume,
                'concentration' => $processing->concentration,
                'ratio_260_280' => $processing->ratio_260_280,
                'technician' => $processing->technician?->name,
                'created_at' => optional($processing->created_at)->format('Y-m-d H:i:s'),
            ];
        })->all();
    }

    private function equipmentRows(Request $request): array
    {
        $query = Equipment::query()->latest();

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        return $query->get()->map(function (Equipment $equipment) {
            return [
                'id' => $equipment->id,
                'name' => $equipment->name,
                'type' => $equipment->type,
                'patrimony_id' => $equipment->patrimony_id,
                'status' => $equipment->status,
                'is_active' => $equipment->is_active ? 'Sim' : 'Não',
                'created_at' => optional($equipment->created_at)->format('Y-m-d H:i:s'),
            ];
        })->all();
    }

    private function auditRows(Request $request): array
    {
        $query = \App\Models\AuditLog::with('causer')->latest();

        if ($request->filled('event')) {
            $query->where('event', $request->string('event'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date('date'));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        return $query->get()->map(function (\App\Models\AuditLog $log) {
            return [
                'id' => $log->id,
                'event' => $log->event,
                'description' => $log->description,
                'user' => $log->causer?->name,
                'subject_type' => class_basename($log->subject_type ?? ''),
                'subject_id' => $log->subject_id,
                'created_at' => optional($log->created_at)->format('Y-m-d H:i:s'),
            ];
        })->all();
    }
}
