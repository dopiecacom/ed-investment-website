@php
    $fieldClass = 'w-full rounded-card border border-white/10 bg-navy px-4 py-3 text-sm text-ivory outline-none transition placeholder:text-slate focus:border-brand';
    $errorFieldClass = 'w-full rounded-card border border-red-500/60 bg-navy px-4 py-3 text-sm text-red-500 outline-none transition placeholder:text-red-500 focus:border-red-500';
@endphp

<form wire:submit="send" class="space-y-5" novalidate>
    @if ($sent)
        <p class="rounded-card border border-brand/40 bg-brand/10 px-4 py-3 text-sm text-brand" role="status">
            Dziękujemy. Twoja wiadomość została wysłana.
        </p>
    @endif

    <div>
        <label for="contact-name" class="mb-2 block text-[0.6875rem] font-medium tracking-[0.18em] text-slate uppercase">
            Imię i nazwisko
        </label>
        <input
            id="contact-name"
            type="text"
            wire:model="name"
            autocomplete="name"
            placeholder="{{ $errors->has('name') ? $errors->first('name') : 'Imię i nazwisko' }}"
            class="{{ $errors->has('name') ? $errorFieldClass : $fieldClass }}"
            @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror
        >
        @error('name')
            <span id="contact-name-error" class="sr-only">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="contact-email" class="mb-2 block text-[0.6875rem] font-medium tracking-[0.18em] text-slate uppercase">
            Adres e-mail
        </label>
        <input
            id="contact-email"
            type="email"
            wire:model="email"
            autocomplete="email"
            placeholder="{{ $errors->has('email') ? $errors->first('email') : 'adres@firma.pl' }}"
            class="{{ $errors->has('email') ? $errorFieldClass : $fieldClass }}"
            @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror
        >
        @error('email')
            <span id="contact-email-error" class="sr-only">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="contact-message" class="mb-2 block text-[0.6875rem] font-medium tracking-[0.18em] text-slate uppercase">
            Wiadomość
        </label>
        <textarea
            id="contact-message"
            wire:model="message"
            rows="6"
            placeholder="{{ $errors->has('message') ? $errors->first('message') : 'Opisz swoje potrzeby...' }}"
            class="{{ $errors->has('message') ? $errorFieldClass : $fieldClass }} min-h-[9rem] resize-y"
            @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror
        ></textarea>
        @error('message')
            <span id="contact-message-error" class="sr-only">{{ $message }}</span>
        @enderror
    </div>

    <button
        type="submit"
        class="inline-flex w-full items-center justify-center rounded-card bg-brand px-6 py-3.5 text-[11px] hover:text-xs font-semibold tracking-[0.14em] text-navy hover:text-white uppercase transition hover:bg-brand-dark disabled:opacity-60 cursor-pointer"
        wire:loading.attr="disabled"
    >
        <span wire:loading.remove wire:target="send">Wyślij wiadomość</span>
        <span wire:loading wire:target="send">Wysyłanie…</span>
    </button>
</form>
