<?php

namespace App\Mail;

use App\Models\ContactRequest;
use App\Models\ContactRequestReply;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InboxReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactRequest $contact,
        public ContactRequestReply $reply,
        public string $repliedByName
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->reply->subject ?: 'Resposta ao seu contacto',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.inbox_reply',
            with: [
                'contact' => $this->contact,
                'reply' => $this->reply,
                'repliedByName' => $this->repliedByName,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
