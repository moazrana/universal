<x-admin-layout title="Messages">
    <p class="text-sm text-ink-500 mb-6">Messages sent through the contact form on the homepage. Each one is also emailed to the shop; this list keeps a copy in case an email doesn't arrive.</p>

    <div class="table-wrap">
        <table class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th class="th-admin">From</th>
                    <th class="th-admin">Subject / message</th>
                    <th class="th-admin">Received</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse ($messages as $message)
                    <tr class="hover:bg-ink-50">
                        <td class="td-admin">
                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="{{ $message->isUnread() ? 'font-semibold text-ink-900' : 'text-ink-700' }} hover:text-brand-700">{{ $message->name }}</a>
                            @if ($message->isUnread())<span class="badge-brand ml-1">New</span>@endif
                            <div class="text-xs text-ink-500">{{ $message->email }}</div>
                        </td>
                        <td class="td-admin">
                            <a href="{{ route('admin.contact-messages.show', $message) }}" class="block hover:text-brand-700">
                                @if ($message->subject)<span class="font-medium text-ink-900">{{ $message->subject }}</span> &middot; @endif
                                <span class="text-ink-500">{{ \Illuminate\Support\Str::limit($message->message, 90) }}</span>
                            </a>
                        </td>
                        <td class="td-admin text-xs text-ink-500 whitespace-nowrap">{{ $message->created_at->timezone('Asia/Karachi')->format('d M Y, g:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-ink-500">No messages yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $messages->links() }}</div>
</x-admin-layout>
