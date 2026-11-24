<x-admin-layout title="Message from {{ $message->name }}">
    <a href="{{ route('admin.contact-messages.index') }}" class="text-sm link-brand">&larr; All messages</a>

    <div class="card p-6 mt-4 max-w-3xl">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-ink-500">Name</dt><dd class="font-medium text-ink-900">{{ $message->name }}</dd></div>
            <div><dt class="text-ink-500">Email</dt><dd><a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.($message->subject ?: 'Your enquiry')) }}" class="link-brand">{{ $message->email }}</a></dd></div>
            <div><dt class="text-ink-500">Phone</dt><dd class="text-ink-900">{{ $message->phone ?: '—' }}</dd></div>
            <div><dt class="text-ink-500">Received</dt><dd class="text-ink-900">{{ $message->created_at->timezone('Asia/Karachi')->format('d M Y, g:i A') }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-ink-500">Subject</dt><dd class="text-ink-900">{{ $message->subject ?: '—' }}</dd></div>
        </dl>

        <div class="mt-6 border-t border-ink-100 pt-4 text-ink-800 whitespace-pre-line leading-relaxed">{{ $message->message }}</div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.($message->subject ?: 'Your enquiry')) }}" class="btn-primary btn-sm">Reply by email</a>
            @can('delete', $message)
                <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-secondary btn-sm">Delete</button>
                </form>
            @endcan
        </div>
    </div>
</x-admin-layout>
