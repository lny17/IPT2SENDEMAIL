<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Car;

class CarEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $car;
    public $subject;
    public $customMessage;

    public function __construct(Car $car, $subject, $message)
    {
        $this->car = $car;
        $this->subject = $subject;
        $this->customMessage = $message;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), config('mail.from.name')),
            subject: $this->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.car',
            with: [
                'car' => $this->car,
                'emailSubject' => $this->subject,
                'emailBody' => $this->customMessage,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int,
     */
    public function attachments(): array
    {
        return [];
    }
}
