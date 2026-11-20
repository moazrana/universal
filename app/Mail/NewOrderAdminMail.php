<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells the shop owner a new order has arrived. Sent synchronously (not
 * queued): production runs on shared hosting with no queue worker.
 */
class NewOrderAdminMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing('items');
    }

    public function envelope(): Envelope
    {
        $email = $this->order->billing_address['email'] ?? null;

        return new Envelope(
            subject: "New order {$this->order->order_number} — {$this->order->currency} ".number_format((float) $this->order->total),
            replyTo: $email ? [new Address($email)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.new-order-admin',
            with: ['order' => $this->order],
        );
    }
}
