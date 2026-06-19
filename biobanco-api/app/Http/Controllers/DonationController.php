<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    private const FILE_MAX_KB = 20480; // 20 MB

    /**
     * GET /donations
     */
    public function index()
    {
        return response()->json(
            Donation::with(['creator:id,name', 'updater:id,name'])
                ->latest()
                ->get()
        );
    }

    /**
     * POST /donations
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'donated_to'    => 'required|string|max:255',
            'donation_date' => 'required|date',
            'description'   => 'required|string',
            'contact_name'  => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'file'          => 'nullable|file|mimes:pdf,doc,docx|max:' . self::FILE_MAX_KB,
        ]);

        $donation = Donation::create([
            ...$validated,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        $this->handleFileUpload($request, $donation);

        $donation->load(['creator:id,name', 'updater:id,name']);

        AuditLogger::log(
            $request->user(),
            'created',
            "Doação registada para: {$donation->donated_to}",
            $donation,
            ['donation_date' => $donation->donation_date]
        );

        return response()->json([
            'message' => 'Doação registada com sucesso!',
            'data'    => $donation,
        ], 201);
    }

    /**
     * GET /donations/{donation}
     */
    public function show(Donation $donation)
    {
        return response()->json(
            $donation->load(['creator:id,name', 'updater:id,name'])
        );
    }

    /**
     * PUT /donations/{donation}
     */
    public function update(Request $request, Donation $donation)
    {
        $validated = $request->validate([
            'donated_to'    => 'required|string|max:255',
            'donation_date' => 'required|date',
            'description'   => 'required|string',
            'contact_name'  => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'file'          => 'nullable|file|mimes:pdf,doc,docx|max:' . self::FILE_MAX_KB,
            'remove_file'   => 'nullable|boolean',
        ]);

        $donation->update([
            ...$validated,
            'updated_by' => $request->user()->id,
        ]);

        if (!empty($validated['remove_file']) && $donation->file_path) {
            Storage::disk('public')->delete($donation->file_path);
            $donation->file_path = null;
            $donation->file_name = null;
            $donation->file_mime = null;
        }

        $this->handleFileUpload($request, $donation);
        $donation->save();
        $donation->load(['creator:id,name', 'updater:id,name']);

        AuditLogger::log(
            $request->user(),
            'updated',
            "Doação atualizada para: {$donation->donated_to}",
            $donation,
            ['donation_date' => $donation->donation_date]
        );

        return response()->json([
            'message' => 'Doação atualizada com sucesso!',
            'data'    => $donation,
        ]);
    }

    /**
     * DELETE /donations/{donation}
     */
    public function destroy(Request $request, Donation $donation)
    {
        if ($donation->file_path) {
            Storage::disk('public')->delete($donation->file_path);
        }

        AuditLogger::log(
            $request->user(),
            'deleted',
            "Doação removida para: {$donation->donated_to}",
            $donation,
            ['donated_to' => $donation->donated_to]
        );

        $donation->delete();

        return response()->json(['message' => 'Doação eliminada com sucesso.']);
    }

    /**
     * GET /donations/{donation}/download
     */
    public function download(Donation $donation)
    {
        if (!$donation->file_path || !Storage::disk('public')->exists($donation->file_path)) {
            abort(404, 'Ficheiro não encontrado.');
        }

        return Storage::disk('public')->download(
            $donation->file_path,
            $donation->file_name ?? basename($donation->file_path)
        );
    }

    // ── Helpers ──────────────────────────────────────────────────────

    private function handleFileUpload(Request $request, Donation $donation): void
    {
        if ($request->hasFile('file')) {
            if ($donation->file_path) {
                Storage::disk('public')->delete($donation->file_path);
            }

            $file = $request->file('file');
            $donation->file_path = $file->store('donations', 'public');
            $donation->file_name = $file->getClientOriginalName();
            $donation->file_mime = $file->getMimeType();
            $donation->save();
        }
    }
}