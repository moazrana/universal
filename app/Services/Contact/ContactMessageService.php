<?php

namespace App\Services\Contact;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ContactMessageService
{
    /**
     * Store the message, then email it to the shop. Sent synchronously:
     * production has no queue worker. A mail failure is logged, never shown
     * to the customer, because the stored copy is still in /admin/messages.
     *
     * @param  array{name: string, email: string, phone?: ?string, subject?: ?string, message: string}  $data
     */
    public function submit(array $data, ?string $ip, ?string $userAgent): ContactMessage
    {
        $message = ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'ip_address' => $ip,
            'user_agent' => $userAgent ? Str::limit($userAgent, 250, '') : null,
        ]);

        $to = config('mail.contact_notification_address') ?: config('mail.order_notification_address');

        if ($to) {
            try {
                Mail::to($to)->send(new ContactMessageMail($message));
            } catch (Throwable $e) {
                Log::error('Contact form email failed', [
                    'contact_message_id' => $message->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $message;
    }
}
