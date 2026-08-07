<?php

namespace App\Mail;

use App\Models\Merchant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MerchantApprovedMail extends Mailable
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
            subject: 'অভিনন্দন!জেলা সেবা বাংলাদেশ এ আপনার মার্চেন্ট আবেদন অনুমোদিত হয়েছে 🎉',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.merchant-approved',
        );
    }
}
