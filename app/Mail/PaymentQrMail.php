<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentQrMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $qrCodePng;

    public float $total;

    public string $sellerName;

    public string $verifyUrl;

    public function __construct(string $qrCodePng, float $total, string $sellerName, string $verifyUrl)
    {
        $this->qrCodePng = $qrCodePng;
        $this->total = $total;
        $this->sellerName = $sellerName;
        $this->verifyUrl = $verifyUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Payment QR Code - Blokees');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment_qr');
    }
}
