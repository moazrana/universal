<x-admin-layout title="Payment Settings">
    <div class="max-w-2xl">
        <p class="text-sm text-ink-500 mb-6">Cash on Delivery is always available. Enable Safepay below to accept cards, JazzCash, and EasyPaisa at checkout. Keys are encrypted at rest and never shown back here once saved.</p>

        <form method="POST" action="{{ route('admin.settings.payments.update') }}" class="card p-6 space-y-5">
            @csrf
            @method('PATCH')

            <div class="flex items-center gap-2">
                <input type="checkbox" name="safepay_enabled" id="safepay_enabled" value="1" @checked($safepay['enabled']) class="checkbox-input">
                <label for="safepay_enabled" class="text-sm font-medium text-ink-800">Enable Safepay at checkout</label>
            </div>

            <div>
                <label class="field-label" for="safepay_environment">Environment</label>
                <select name="safepay_environment" id="safepay_environment" class="field-input text-sm">
                    <option value="sandbox" @selected($safepay['environment'] === 'sandbox')>Sandbox</option>
                    <option value="production" @selected($safepay['environment'] === 'production')>Production</option>
                </select>
            </div>

            <div>
                <label class="field-label" for="safepay_api_key">API key</label>
                <input type="password" name="safepay_api_key" id="safepay_api_key" autocomplete="off"
                       placeholder="{{ $safepay['has_api_key'] ? '•••••••••••• (set — leave blank to keep)' : 'Not set' }}"
                       class="field-input text-sm">
            </div>

            <div>
                <label class="field-label" for="safepay_v1_secret">V1 secret</label>
                <input type="password" name="safepay_v1_secret" id="safepay_v1_secret" autocomplete="off"
                       placeholder="{{ $safepay['has_v1_secret'] ? '•••••••••••• (set — leave blank to keep)' : 'Not set' }}"
                       class="field-input text-sm">
            </div>

            <div>
                <label class="field-label" for="safepay_webhook_secret">Webhook secret</label>
                <input type="password" name="safepay_webhook_secret" id="safepay_webhook_secret" autocomplete="off"
                       placeholder="{{ $safepay['has_webhook_secret'] ? '•••••••••••• (set — leave blank to keep)' : 'Not set' }}"
                       class="field-input text-sm">
                <p class="field-hint mt-1">Register this same secret in your Safepay dashboard for the <code class="text-ink-700">{{ url('/webhooks/safepay') }}</code> webhook endpoint.</p>
            </div>

            @if ($safepay['enabled'] && (! $safepay['has_api_key'] || ! $safepay['has_v1_secret'] || ! $safepay['has_webhook_secret']))
                <div class="rounded-xl bg-amber-50 ring-1 ring-amber-200 text-amber-800 px-4 py-2.5 text-sm flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    Safepay is enabled but missing one or more keys — checkout will fail until all three are set.
                </div>
            @endif

            <button type="submit" class="btn-primary">Save</button>
        </form>
    </div>
</x-admin-layout>
