<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Services\Contact\ContactMessageService;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request, ContactMessageService $contact): RedirectResponse
    {
        // Spam gets the same success response so bots can't tell they were caught.
        if (! $request->looksLikeSpam()) {
            $contact->submit(
                $request->safe()->only(['name', 'email', 'phone', 'subject', 'message']),
                $request->ip(),
                $request->userAgent(),
            );
        }

        return redirect()->to(route('home').'#contact')
            ->with('contact_status', 'Thank you! Your message has been sent. Our team will get back to you shortly.');
    }
}
