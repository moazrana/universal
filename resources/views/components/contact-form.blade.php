{{-- Homepage contact form. Posts to ContactController@store; spam traps are a
     hidden honeypot field ("website") and an encrypted render timestamp. --}}
<section id="contact" class="scroll-mt-24 bg-white border-t border-ink-100">
    <div class="mx-auto max-w-7xl px-4 py-16 grid grid-cols-1 lg:grid-cols-5 gap-10">
        <div class="lg:col-span-2">
            <span class="section-eyebrow">Contact us</span>
            <h2 class="text-2xl font-bold text-ink-900 mt-1">Send us a message</h2>
            <p class="mt-3 text-ink-600 leading-relaxed">
                Ask about a product, request a quote for a bulk or institutional order, or check availability.
                Write to us here and our team will reply by email or phone.
            </p>
            <div class="mt-6 space-y-3 text-sm text-ink-700">
                <p class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-brand-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                    <a href="tel:{{ config('business.phone.e164') }}" class="hover:text-brand-700">{{ config('business.phone.display') }}</a>
                </p>
                @if (\App\Support\StructuredData::hasWhatsApp())
                <p class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-brand-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Z"/></svg>
                    <a href="{{ \App\Support\StructuredData::whatsAppUrl() }}" target="_blank" rel="noopener" class="hover:text-brand-700">WhatsApp {{ config('business.whatsapp.display') }}</a>
                </p>
                @endif
                <p class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-brand-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                    <a href="mailto:{{ config('business.email') }}" class="hover:text-brand-700">{{ config('business.email') }}</a>
                </p>
                <p class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-brand-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    {{ \App\Support\StructuredData::addressLine() }}
                </p>
            </div>
        </div>

        <div class="lg:col-span-3">
            @if (session('contact_status'))
                <div class="card p-6 flex items-start gap-3" role="status">
                    <svg class="h-6 w-6 text-sage-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <div>
                        <p class="font-semibold text-ink-900">Message sent</p>
                        <p class="mt-1 text-sm text-ink-600">{{ session('contact_status') }}</p>
                    </div>
                </div>
            @else
                <form method="POST" action="{{ route('contact.store') }}" class="card p-6 grid grid-cols-1 sm:grid-cols-2 gap-4" novalidate>
                    @csrf
                    <input type="hidden" name="form_token" value="{{ encrypt(now()->timestamp) }}">

                    {{-- Honeypot: hidden from people, bots tend to fill it. --}}
                    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                        <label for="contact_website">Leave this field empty</label>
                        <input type="text" name="website" id="contact_website" tabindex="-1" autocomplete="off">
                    </div>

                    @if ($errors->any())
                        <div class="sm:col-span-2 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-2.5 text-sm" role="alert">
                            Please fix the highlighted fields and try again.
                        </div>
                    @endif

                    <div>
                        <label class="field-label" for="contact_name">Your name <span class="text-red-600">*</span></label>
                        <input type="text" name="name" id="contact_name" value="{{ old('name', auth()->user()?->name) }}" required maxlength="100" autocomplete="name" class="field-input">
                        @error('name')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label" for="contact_email">Email <span class="text-red-600">*</span></label>
                        <input type="email" name="email" id="contact_email" value="{{ old('email', auth()->user()?->email) }}" required maxlength="150" autocomplete="email" class="field-input">
                        @error('email')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label" for="contact_phone">Phone <span class="field-hint">(optional)</span></label>
                        <input type="tel" name="phone" id="contact_phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" placeholder="03XX XXXXXXX" class="field-input">
                        @error('phone')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="field-label" for="contact_subject">Subject <span class="field-hint">(optional)</span></label>
                        <input type="text" name="subject" id="contact_subject" value="{{ old('subject', \Illuminate\Support\Str::limit((string) request()->query('subject', ''), 150, '')) }}" maxlength="150" placeholder="e.g. Bulk order quote" class="field-input">
                        @error('subject')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="field-label" for="contact_message">Message <span class="text-red-600">*</span></label>
                        <textarea name="message" id="contact_message" rows="5" required minlength="10" maxlength="5000" class="field-input" placeholder="Tell us what you need: products, quantities, delivery city...">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3">
                        <p class="field-hint">We only use your details to reply to this message.</p>
                        <button type="submit" class="btn-primary">
                            Send message
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
