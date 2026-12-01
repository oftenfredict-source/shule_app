<?php

namespace App\Mail;

use App\Models\SubscriptionInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SubscriptionInvoice $invoice)
    {
        $this->invoice->loadMissing(['school', 'contract']);
    }

    public function envelope(): Envelope
    {
        $school = $this->invoice->school?->school_name ?? ('School #' . $this->invoice->schoolID);
        $month = $this->invoice->period_end?->format('F Y') ?? '';

        return new Envelope(
            subject: 'ShuleXpert Subscription Invoice ' . $this->invoice->invoice_number . ' — ' . $school . ($month ? ' (' . $month . ')' : ''),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.subscription_invoice',
            with: [
                'invoice' => $this->invoice,
                'school' => $this->invoice->school,
                'totalStudents' => (int) $this->invoice->billable_students,
                'activeStudents' => (int) $this->invoice->active_students,
                'totalPayment' => (int) $this->invoice->amount_due,
            ],
        );
    }
}
