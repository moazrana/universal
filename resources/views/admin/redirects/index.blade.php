<x-admin-layout title="Redirects">
    <p class="text-sm text-ink-500 mb-6">Manage 301/302 redirects for changed or removed URLs &mdash; never let a product/category URL 404, redirect it to its replacement or a relevant category instead.</p>

    <form method="POST" action="{{ route('admin.redirects.store') }}" class="card p-4 mb-6 flex flex-wrap items-end gap-3">
        @csrf
        <div class="flex-1 min-w-[200px]">
            <label class="field-label" for="from_path">From path</label>
            <input type="text" name="from_path" id="from_path" value="{{ old('from_path') }}" placeholder="/product/old-slug" class="field-input text-sm">
        </div>
        <div class="flex-1 min-w-[200px]">
            <label class="field-label" for="to_path">To path</label>
            <input type="text" name="to_path" id="to_path" value="{{ old('to_path') }}" placeholder="/product/new-slug" class="field-input text-sm">
        </div>
        <div>
            <label class="field-label" for="status_code">Type</label>
            <select name="status_code" id="status_code" class="field-input text-sm">
                <option value="301" @selected(old('status_code', 301) == 301)>301 (permanent)</option>
                <option value="302" @selected(old('status_code') == 302)>302 (temporary)</option>
            </select>
        </div>
        <button type="submit" class="btn-primary btn-sm">Add redirect</button>
    </form>

    <div class="table-wrap">
        <table class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th class="th-admin">From</th>
                    <th class="th-admin">To</th>
                    <th class="th-admin">Type</th>
                    <th class="th-admin"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse ($redirects as $redirect)
                    <tr class="hover:bg-ink-50">
                        <td class="td-admin font-mono text-xs text-ink-900">{{ $redirect->from_path }}</td>
                        <td class="td-admin font-mono text-xs text-ink-500">{{ $redirect->to_path }}</td>
                        <td class="td-admin"><span class="badge-neutral">{{ $redirect->status_code }}</span></td>
                        <td class="td-admin text-right">
                            <form method="POST" action="{{ route('admin.redirects.destroy', $redirect) }}" onsubmit="return confirm('Delete this redirect?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn-danger" title="Delete">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-ink-500">No redirects yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $redirects->links() }}</div>
</x-admin-layout>
