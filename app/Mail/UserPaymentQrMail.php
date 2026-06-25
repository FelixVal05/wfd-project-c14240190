<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserPaymentQrMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $qrCodePng;

    public float $total;

    public string $userName;

    public string $verifyUrl;

    public function __construct(string $qrCodePng, float $total, string $userName, string $verifyUrl)
    {
        $this->qrCodePng = $qrCodePng;
        $this->total = $total;
        $this->userName = $userName;
        $this->verifyUrl = $verifyUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Payment QR Code - Blokees');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.user_payment_qr');
    }
}
