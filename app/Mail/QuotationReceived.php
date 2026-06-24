<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\Quotation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuotationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quotation $quotation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Quotation Request - '.$this->quotation->reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.quotation-received',
        );
    }
}
