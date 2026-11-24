<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    /** Humans take at least this long to fill the form; bots usually don't. */
    public const MIN_SECONDS_TO_SUBMIT = 3;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            // Spam traps, checked in looksLikeSpam() rather than as rules so a
            // bot gets the same "thanks" a person does and learns nothing.
            'website' => ['nullable'],
            'form_token' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number (digits, spaces, + and - only).',
            'message.min' => 'Please write a little more so we can help (at least 10 characters).',
        ];
    }

    /**
     * Honeypot field filled in, or the form was submitted implausibly fast /
     * with a missing or tampered timing token.
     */
    public function looksLikeSpam(): bool
    {
        if (filled($this->input('website'))) {
            return true;
        }

        try {
            $renderedAt = (int) decrypt((string) $this->input('form_token'));
        } catch (DecryptException) {
            return true;
        }

        $elapsed = now()->timestamp - $renderedAt;

        return $elapsed < self::MIN_SECONDS_TO_SUBMIT || $elapsed > 86400;
    }

    /** Send validation errors back to the form, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        return strtok(url()->previous(), '#').'#contact';
    }
}
