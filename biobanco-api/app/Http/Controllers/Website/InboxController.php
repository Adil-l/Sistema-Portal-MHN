<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Mail\InboxReplyMail;
use App\Models\ContactRequest;
use App\Models\ContactRequestReply;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class InboxController extends Controller
{
    public function agendamentos(Request $request): JsonResponse
    {
        return $this->indexByType($request, 'agendamento');
    }

    public function pedidos(Request $request): JsonResponse
    {
        return $this->indexByType($request, 'pedido');
    }

    public function amostras(Request $request): JsonResponse
    {
        return $this->indexByType($request, 'amostra');
    }

    public function show(ContactRequest $contact): JsonResponse
    {
        $contact->loadMissing([
            'replies.user:id,name,email',
            'answeredBy:id,name,email',
            'archivedBy:id,name,email',
        ]);

        return response()->json($this->serializeContact($contact, true));
    }

    public function markAsRead(Request $request, ContactRequest $contact): JsonResponse
    {
        $status = $contact->normalizedStatus();

        $contact->forceFill([
            'is_read' => true,
            'status' => $status === ContactRequest::STATUS_NEW ? ContactRequest::STATUS_READ : $status,
        ])->save();

        $contact->loadMissing([
            'replies.user:id,name,email',
            'answeredBy:id,name,email',
            'archivedBy:id,name,email',
        ]);

        return response()->json([
            'message' => 'Marcado como lido.',
            'contact' => $this->serializeContact($contact, true),
        ]);
    }

    public function destroy(Request $request, ContactRequest $contact): JsonResponse
    {
        if ($contact->archived_at !== null) {
            $contact->loadMissing([
                'replies.user:id,name,email',
                'answeredBy:id,name,email',
                'archivedBy:id,name,email',
            ]);

            return response()->json([
                'message' => 'Mensagem já estava arquivada.',
                'contact' => $this->serializeContact($contact, true),
            ]);
        }

        $contact->forceFill([
            'is_read' => true,
            'status' => ContactRequest::STATUS_ARCHIVED,
            'archived_at' => now(),
            'archived_by' => $request->user()?->id,
        ])->save();

        $contact->loadMissing([
            'replies.user:id,name,email',
            'answeredBy:id,name,email',
            'archivedBy:id,name,email',
        ]);

        return response()->json([
            'message' => 'Mensagem arquivada.',
            'contact' => $this->serializeContact($contact, true),
        ]);
    }

    public function restore(Request $request, ContactRequest $contact): JsonResponse
    {
        if ($contact->archived_at === null) {
            $contact->loadMissing([
                'replies.user:id,name,email',
                'answeredBy:id,name,email',
                'archivedBy:id,name,email',
            ]);

            return response()->json([
                'message' => 'Mensagem já estava activa.',
                'contact' => $this->serializeContact($contact, true),
            ]);
        }

        $contact->loadMissing('replies');
        $restoredStatus = $this->determineRestoredStatus($contact);

        $contact->forceFill([
            'is_read' => true,
            'status' => $restoredStatus,
            'archived_at' => null,
            'archived_by' => null,
        ])->save();

        $contact->loadMissing([
            'replies.user:id,name,email',
            'answeredBy:id,name,email',
            'archivedBy:id,name,email',
        ]);

        return response()->json([
            'message' => 'Mensagem restaurada.',
            'contact' => $this->serializeContact($contact, true),
        ]);
    }

    public function reply(Request $request, ContactRequest $contact): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
            'subject' => 'nullable|string|max:255',
        ]);

        $actor = $request->user();
        $replyMessage = trim((string) $validated['message']);
        $replySubject = trim((string) ($validated['subject'] ?? ''));

        if ($replySubject === '') {
            $replySubject = $this->defaultReplySubject($contact);
        }

        $reply = DB::transaction(function () use ($contact, $actor, $replyMessage, $replySubject): ContactRequestReply {
            $contact->forceFill([
                'is_read' => true,
                'status' => ContactRequest::STATUS_ANSWERED,
                'answered_at' => now(),
                'answered_by' => $actor?->id,
                'archived_at' => null,
                'archived_by' => null,
            ])->save();

            return $contact->replies()->create([
                'user_id' => $actor?->id,
                'subject' => $replySubject,
                'message' => $replyMessage,
                'sent_to' => $contact->email,
                'delivery_status' => ContactRequestReply::DELIVERY_PENDING,
            ]);
        });

        try {
            Mail::to($contact->email)->send(
                new InboxReplyMail(
                    $contact->fresh(),
                    $reply->fresh(),
                    $actor?->name ?: 'Equipa do Biobanco'
                )
            );

            $reply->forceFill([
                'delivery_status' => config('mail.default') === 'log'
                    ? ContactRequestReply::DELIVERY_LOGGED
                    : ContactRequestReply::DELIVERY_SENT,
                'mailed_at' => now(),
            ])->save();
        } catch (\Throwable $exception) {
            report($exception);

            $reply->forceFill([
                'delivery_status' => ContactRequestReply::DELIVERY_FAILED,
            ])->save();

            $contact->loadMissing([
                'replies.user:id,name,email',
                'answeredBy:id,name,email',
                'archivedBy:id,name,email',
            ]);

            return response()->json([
                'message' => 'A resposta foi guardada, mas o envio do e-mail falhou. Verifique a configuração de mail.',
                'contact' => $this->serializeContact($contact, true),
            ], 500);
        }

        $contact->load([
            'replies.user:id,name,email',
            'answeredBy:id,name,email',
            'archivedBy:id,name,email',
        ]);

        return response()->json([
            'message' => config('mail.default') === 'log'
                ? 'Resposta registada e encaminhada para o mailer de log.'
                : 'Resposta enviada com sucesso.',
            'contact' => $this->serializeContact($contact, true),
        ]);
    }

    private function indexByType(Request $request, string $type): JsonResponse
    {
        $includeArchived = $this->shouldIncludeArchived($request);
        $status = $this->normalizeStatusFilter((string) $request->string('status'));
        $search = trim((string) $request->string('search'));

        $contacts = ContactRequest::query()
            ->withCount('replies')
            ->with(['answeredBy:id,name,email', 'archivedBy:id,name,email'])
            ->where('type', $type)
            ->when(!$includeArchived, fn ($query) => $query->whereNull('archived_at'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('subject', 'like', '%' . $search . '%')
                        ->orWhere('message', 'like', '%' . $search . '%');
                });
            })
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->latest('created_at')
            ->get();

        return response()->json(
            $contacts->map(fn (ContactRequest $contact) => $this->serializeContact($contact))->values()
        );
    }

    private function shouldIncludeArchived(Request $request): bool
    {
        $status = $this->normalizeStatusFilter((string) $request->string('status'));

        return $status === ContactRequest::STATUS_ARCHIVED || $request->boolean('include_archived');
    }

    private function normalizeStatusFilter(?string $status): ?string
    {
        $value = trim((string) $status);

        if ($value === '' || $value === 'all') {
            return null;
        }

        return in_array($value, ContactRequest::availableStatuses(), true) ? $value : null;
    }

    private function defaultReplySubject(ContactRequest $contact): string
    {
        $baseSubject = trim((string) ($contact->subject ?? ''));

        if ($baseSubject === '') {
            $baseSubject = $contact->type === 'agendamento'
                ? 'Agendamento de Visita'
                : 'Pedido de Informação';
        }

        return 'Resposta: ' . $baseSubject;
    }

    private function determineRestoredStatus(ContactRequest $contact): string
    {
        if ($contact->answered_at !== null || $contact->replies->isNotEmpty()) {
            return ContactRequest::STATUS_ANSWERED;
        }

        return $contact->is_read ? ContactRequest::STATUS_READ : ContactRequest::STATUS_NEW;
    }

    private function serializeContact(ContactRequest $contact, bool $withReplies = false): array
    {
        $status = $contact->normalizedStatus();
        $answeredBy = $contact->relationLoaded('answeredBy') ? $contact->answeredBy : null;
        $archivedBy = $contact->relationLoaded('archivedBy') ? $contact->archivedBy : null;

        $payload = [
            'id' => $contact->id,
            'type' => $contact->type,
            'name' => $contact->name,
            'email' => $contact->email,
            'phone' => $contact->phone,
            'preferred_date' => $contact->preferred_date,
            'subject' => $contact->subject,
            'message' => $contact->message,
            'source' => $contact->source,
            'status' => $status,
            'status_label' => $contact->statusLabel(),
            'is_read' => (bool) $contact->is_read,
            'is_answered' => $status === ContactRequest::STATUS_ANSWERED,
            'is_archived' => $status === ContactRequest::STATUS_ARCHIVED,
            'reply_count' => $contact->replies_count ?? ($contact->relationLoaded('replies') ? $contact->replies->count() : 0),
            'answered_at' => $contact->answered_at,
            'answered_by_name' => $answeredBy?->name,
            'archived_at' => $contact->archived_at,
            'archived_by_name' => $archivedBy?->name,
            'created_at' => $contact->created_at,
            'updated_at' => $contact->updated_at,
        ];

        if (!$withReplies) {
            return $payload;
        }

        $replies = $contact->relationLoaded('replies') ? $contact->replies : $contact->replies()->with('user:id,name,email')->latest('created_at')->get();

        $payload['replies'] = $replies
            ->sortBy('created_at')
            ->values()
            ->map(fn (ContactRequestReply $reply) => [
                'id' => $reply->id,
                'subject' => $reply->subject,
                'message' => $reply->message,
                'sent_to' => $reply->sent_to,
                'delivery_status' => $reply->delivery_status,
                'mailed_at' => $reply->mailed_at,
                'created_at' => $reply->created_at,
                'user_name' => $reply->relationLoaded('user') ? $reply->user?->name : $reply->user()->value('name'),
            ])
            ->all();

        return $payload;
    }
}
