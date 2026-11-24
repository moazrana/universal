<x-mail::message>
# New message from the website

**From:** {{ $contactMessage->name }} &lt;{{ $contactMessage->email }}&gt;<br>
@if ($contactMessage->phone)
**Phone:** {{ $contactMessage->phone }}<br>
@endif
@if ($contactMessage->subject)
**Subject:** {{ $contactMessage->subject }}<br>
@endif
**Received:** {{ $contactMessage->created_at?->timezone('Asia/Karachi')->format('d M Y, g:i A') }}

<x-mail::panel>
{!! nl2br(e($contactMessage->message)) !!}
</x-mail::panel>

Reply to this email to answer {{ $contactMessage->name }} directly.

<x-mail::button :url="route('admin.contact-messages.index')">
Open messages in admin
</x-mail::button>
</x-mail::message>
