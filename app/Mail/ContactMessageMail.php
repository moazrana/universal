<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Forwards a storefront contact-form message to the shop. Reply-To is the
 * customer, so hitting Reply answers them directly. Sent synchronously.
 */
class ContactMessageMail extends Mailable
{
    use SerializesModels;

    public function __construct(public ContactMessage $contactMessage) {}

    public function envelope(): Envelope
    {
        $subject = $this->contactMessage->subject ?: 'New website enquiry';

        return new Envelope(
            subject: "{$subject} — from {$this->contactMessage->name}",
            replyTo: [new Address($this->contactMessage->email, $this->contactMessage->name)],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact-message',
            with: ['contactMessage' => $this->contactMessage],
        );
    }
}
