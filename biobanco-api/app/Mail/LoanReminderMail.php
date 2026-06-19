<?php

namespace App\Mail;

use App\Models\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoanReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Loan $loan;
    public int $daysDiff;
    public bool $isOverdue;

    /**
     * @param Loan $loan
     * @param int $daysDiff  Negativo = atrasado, 0-3 = aviso prévio
     */
    public function __construct(Loan $loan, int $daysDiff)
    {
        $this->loan = $loan;
        $this->daysDiff = $daysDiff;
        $this->isOverdue = $daysDiff < 0;
    }

    public function envelope(): Envelope
    {
        $subject = $this->isOverdue
            ? "Aviso: Empréstimo em atraso – {$this->loan->borrowed_to}"
            : "Aviso: Prazo de devolução – {$this->loan->borrowed_to}";

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        $view = $this->isOverdue ? 'mail.loan_overdue' : 'mail.loan_reminder';

        return new Content(
            view: $view,
            with: [
                'loan' => $this->loan,
                'daysDiff' => abs($this->daysDiff),
                'dueDateFormatted' => $this->loan->due_date?->format('d/m/Y') ?? '—',
                'contactName' => $this->loan->contact_name ?: $this->loan->borrowed_to,
                'samplesList' => $this->loan->samples->map(fn($s) => $s->lab_code)->implode(', ') ?: 'N/A',
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}