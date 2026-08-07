<?php

namespace App\Mail;

use App\Models\Merchant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MerchantApplicationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Merchant $merchant;

    public function __construct(Merchant $merchant)
    {
        $this->merchant = $merchant;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'মার্চেন্ট আবেদন প্রাপ্ত হয়েছে - Zila Seba BD',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.merchant-application-received',
        );
    }
}
