<x-admin-layout title="Payment Settings">
    <div class="max-w-2xl">
        <p class="text-sm text-gray-500 mb-6">Cash on Delivery is always available. Enable Safepay below to accept cards, JazzCash, and EasyPaisa at checkout. Keys are encrypted at rest and never shown back here once saved.</p>

        <form method="POST" action="{{ route('admin.settings.payments.update') }}" class="bg-white rounded border border-gray-200 p-6 space-y-5">
            @csrf
            @method('PATCH')

            <div class="flex items-center gap-2">
                <input type="checkbox" name="safepay_enabled" id="safepay_enabled" value="1" @checked($safepay['enabled']) class="rounded border-gray-300">
                <label for="safepay_enabled" class="text-sm font-medium">Enable Safepay at checkout</label>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" for="safepay_environment">Environment</label>
                <select name="safepay_environment" id="safepay_environment" class="w-full rounded border-gray-300 text-sm">
                    <option value="sandbox" @selected($safepay['environment'] === 'sandbox')>Sandbox</option>
                    <option value="production" @selected($safepay['environment'] === 'production')>Production</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" for="safepay_api_key">API key</label>
                <input type="password" name="safepay_api_key" id="safepay_api_key" autocomplete="off"
                       placeholder="{{ $safepay['has_api_key'] ? '•••••••••••• (set — leave blank to keep)' : 'Not set' }}"
                       class="w-full rounded border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" for="safepay_v1_secret">V1 secret</label>
                <input type="password" name="safepay_v1_secret" id="safepay_v1_secret" autocomplete="off"
                       placeholder="{{ $safepay['has_v1_secret'] ? '•••••••••••• (set — leave blank to keep)' : 'Not set' }}"
                       class="w-full rounded border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1" for="safepay_webhook_secret">Webhook secret</label>
                <input type="password" name="safepay_webhook_secret" id="safepay_webhook_secret" autocomplete="off"
                       placeholder="{{ $safepay['has_webhook_secret'] ? '•••••••••••• (set — leave blank to keep)' : 'Not set' }}"
                       class="w-full rounded border-gray-300 text-sm">
                <p class="text-xs text-gray-400 mt-1">Register this same secret in your Safepay dashboard for the <code>{{ url('/webhooks/safepay') }}</code> webhook endpoint.</p>
            </div>

            @if ($safepay['enabled'] && (! $safepay['has_api_key'] || ! $safepay['has_v1_secret'] || ! $safepay['has_webhook_secret']))
                <div class="rounded bg-amber-50 border border-amber-200 text-amber-800 px-4 py-2 text-sm">
                    Safepay is enabled but missing one or more keys — checkout will fail until all three are set.
                </div>
            @endif

            <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded">Save</button>
        </form>
    </div>
</x-admin-layout>
