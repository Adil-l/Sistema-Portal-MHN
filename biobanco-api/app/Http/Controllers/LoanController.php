<?php

namespace App\Http\Controllers;

use App\Mail\LoanReminderMail;
use App\Models\Loan;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class LoanController extends Controller
{
    private const FILE_MAX_KB = 20480; // 20 MB

    /**
     * GET /loans
     * Returns all loans with their associated samples and creator/updater info.
     * The front-end uses `sample_ids` (appended) to restore multiselect state,
     * and `samples` (relationship) to render badges.
     */
    public function index()
    {
        $loans = Loan::with(['samples:id,lab_code,field_code,species', 'creator:id,name', 'updater:id,name'])
            ->latest()
            ->get();

        return response()->json($loans);
    }

    /**
     * POST /loans
     * Fields: title?, borrowed_to, loan_date, due_date, notes?,
     *         contact_name?, contact_email?, contact_phone?,
     *         is_active, has_publication, sample_ids[], file?
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'nullable|string|max:255',
            'borrowed_to'     => 'required|string|max:255',
            'loan_date'       => 'required|date',
            'due_date'        => 'required|date|after_or_equal:loan_date',
            'notes'           => 'nullable|string',
            'contact_name'    => 'nullable|string|max:255',
            'contact_email'   => 'nullable|email|max:255',
            'contact_phone'   => 'nullable|string|max:50',
            'is_active'       => 'nullable|boolean',
            'has_publication' => 'nullable|boolean',
            'dna_sequence'    => 'nullable|string|max:255',
            'sample_ids'      => 'nullable|array',
            'sample_ids.*'    => 'integer|exists:samples,id',
            'file'            => 'nullable|file|mimes:pdf,doc,docx|max:' . self::FILE_MAX_KB,
        ]);

        $loan = Loan::create([
            'title'           => $validated['title'] ?? null,
            'borrowed_to'     => $validated['borrowed_to'],
            'loan_date'       => $validated['loan_date'],
            'due_date'        => $validated['due_date'],
            'notes'           => $validated['notes'] ?? null,
            'contact_name'    => $validated['contact_name'] ?? null,
            'contact_email'   => $validated['contact_email'] ?? null,
            'contact_phone'   => $validated['contact_phone'] ?? null,
            'is_active'       => $validated['is_active'] ?? true,
            'has_publication' => $validated['has_publication'] ?? false,
            'dna_sequence'    => $validated['dna_sequence'] ?? null,
            'created_by'      => $request->user()->id,
            'updated_by'      => $request->user()->id,
        ]);

        if (!empty($validated['sample_ids'])) {
            $loan->samples()->sync($validated['sample_ids']);
        }

        $this->handleFileUpload($request, $loan);

        $loan->load(['samples:id,lab_code,field_code,species', 'creator:id,name', 'updater:id,name']);

        AuditLogger::log(
            $request->user(),
            'created',
            "Empréstimo registado: {$loan->title} → {$loan->borrowed_to}",
            $loan,
            ['sample_count' => $loan->samples->count()]
        );

        return response()->json([
            'message' => 'Empréstimo registado com sucesso!',
            'data'    => $loan,
        ], 201);
    }

    /**
     * GET /loans/{loan}
     */
    public function show(Loan $loan)
    {
        return response()->json(
            $loan->load(['samples:id,lab_code,field_code,species', 'creator:id,name', 'updater:id,name'])
        );
    }

    /**
     * PUT /loans/{loan}
     * Same fields as store, plus remove_file?.
     */
    public function update(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'title'           => 'nullable|string|max:255',
            'borrowed_to'     => 'required|string|max:255',
            'loan_date'       => 'required|date',
            'due_date'        => 'required|date|after_or_equal:loan_date',
            'notes'           => 'nullable|string',
            'contact_name'    => 'nullable|string|max:255',
            'contact_email'   => 'nullable|email|max:255',
            'contact_phone'   => 'nullable|string|max:50',
            'is_active'       => 'nullable|boolean',
            'has_publication' => 'nullable|boolean',
            'dna_sequence'    => 'nullable|string|max:255',
            'sample_ids'      => 'nullable|array',
            'sample_ids.*'    => 'integer|exists:samples,id',
            'file'            => 'nullable|file|mimes:pdf,doc,docx|max:' . self::FILE_MAX_KB,
            'remove_file'     => 'nullable|boolean',
        ]);

        $loan->update([
            'title'           => $validated['title'] ?? null,
            'borrowed_to'     => $validated['borrowed_to'],
            'loan_date'       => $validated['loan_date'],
            'due_date'        => $validated['due_date'],
            'notes'           => $validated['notes'] ?? null,
            'contact_name'    => $validated['contact_name'] ?? null,
            'contact_email'   => $validated['contact_email'] ?? null,
            'contact_phone'   => $validated['contact_phone'] ?? null,
            'is_active'       => $validated['is_active'] ?? $loan->is_active,
            'has_publication' => $validated['has_publication'] ?? $loan->has_publication,
            'dna_sequence'    => $validated['dna_sequence'] ?? $loan->dna_sequence,
            'updated_by'      => $request->user()->id,
        ]);

        // Remove existing file if requested
        if (!empty($validated['remove_file']) && $loan->file_path) {
            Storage::disk('public')->delete($loan->file_path);
            $loan->file_path = null;
            $loan->file_name = null;
            $loan->file_mime = null;
        }

        $this->handleFileUpload($request, $loan);

        // sync() removes old pivots and inserts new ones atomically
        $loan->samples()->sync($validated['sample_ids'] ?? []);
        $loan->save();

        $loan->load(['samples:id,lab_code,field_code,species', 'creator:id,name', 'updater:id,name']);

        AuditLogger::log(
            $request->user(),
            'updated',
            "Empréstimo atualizado: {$loan->borrowed_to}",
            $loan,
            ['sample_count' => $loan->samples->count()]
        );

        return response()->json([
            'message' => 'Empréstimo atualizado com sucesso!',
            'data'    => $loan,
        ]);
    }

    /**
     * DELETE /loans/{loan}
     */
    public function destroy(Request $request, Loan $loan)
    {
        AuditLogger::log(
            $request->user(),
            'deleted',
            "Empréstimo removido: {$loan->borrowed_to}",
            $loan,
            ['title' => $loan->title]
        );

        if ($loan->file_path) {
            Storage::disk('public')->delete($loan->file_path);
        }

        // Detach pivot rows before hard delete
        $loan->samples()->detach();
        $loan->delete();

        return response()->json(['message' => 'Empréstimo eliminado com sucesso.']);
    }

    /**
     * POST /loans/{loan}/return
     * Registers the physical return of loaned samples.
     * Fields: returned_at (date), return_notes?
     */
    public function registerReturn(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'returned_at'  => 'required|date',
            'return_notes' => 'nullable|string',
        ]);

        $loan->update([
            'returned_at'  => $validated['returned_at'],
            'return_notes' => $validated['return_notes'] ?? null,
            'is_active'    => false,
            'updated_by'   => $request->user()->id,
        ]);

        $loan->load(['samples:id,lab_code,field_code,species', 'creator:id,name', 'updater:id,name']);

        AuditLogger::log(
            $request->user(),
            'updated',
            "Devolução registada para empréstimo: {$loan->borrowed_to}",
            $loan,
            ['returned_at' => $validated['returned_at']]
        );

        return response()->json([
            'message' => 'Devolução registada com sucesso!',
            'data'    => $loan,
        ]);
    }

    /**
     * GET /loans/{loan}/download
     */
    public function download(Loan $loan)
    {
        if (!$loan->file_path || !Storage::disk('public')->exists($loan->file_path)) {
            abort(404, 'Ficheiro não encontrado.');
        }

        return Storage::disk('public')->download(
            $loan->file_path,
            $loan->file_name ?? basename($loan->file_path)
        );
    }

    /**
     * POST /loans/{loan}/notify
     * Sends automatic e-mail reminder (up to 3 days before due date) or overdue alert.
     */
    public function notify(Request $request, Loan $loan)
    {
        $email = $loan->contact_email;
        if (empty($email)) {
            return response()->json(['message' => 'Este empréstimo não tem e-mail de contacto.'], 422);
        }

        $today = now()->startOfDay();
        $due   = $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->startOfDay() : null;

        if (!$due) {
            return response()->json(['message' => 'Empréstimo sem data de devolução definida.'], 422);
        }

        // Cálculo independente da versão do Carbon (v2/v3, que mudaram o sinal/tipo de diffInDays):
        // positivo = ainda faltam X dias; negativo = atrasado há X dias.
        $magnitude = (int) $today->diffInDays($due); // valor absoluto (>= 0)
        $diff = $due->greaterThanOrEqualTo($today) ? $magnitude : -$magnitude;

        // Only allow if overdue OR up to 3 days before deadline
        if ($diff > 3) {
            return response()->json([
                'message' => 'Não há necessidade de envio de aviso nesta data. O prazo só termina daqui a ' . $diff . ' dias.',
            ], 422);
        }

        $loan->load('samples:id,lab_code');

        Mail::to($email)->send(new LoanReminderMail($loan, $diff));

        AuditLogger::log(
            $request->user(),
            'notified',
            "E-mail de aviso enviado para {$email} (empréstimo #{$loan->id})",
            $loan,
            [
                'due_date'  => $loan->due_date,
                'days_diff' => $diff,
                'type'      => $diff < 0 ? 'overdue' : 'reminder',
            ]
        );

        $typeLabel = $diff < 0 ? 'aviso de atraso' : 'aviso de prazo';

        return response()->json([
            'message' => "E-mail de {$typeLabel} enviado com sucesso para {$email}.",
        ]);
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function handleFileUpload(Request $request, Loan $loan): void
    {
        if ($request->hasFile('file')) {
            if ($loan->file_path) {
                Storage::disk('public')->delete($loan->file_path);
            }

            $file = $request->file('file');
            $loan->file_path = $file->store('loans', 'public');
            $loan->file_name = $file->getClientOriginalName();
            $loan->file_mime = $file->getMimeType();
            $loan->save();
        }
    }
}