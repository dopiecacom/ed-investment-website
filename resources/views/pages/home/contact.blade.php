@php
    $details = [
        ['label' => 'Firma', 'value' => 'ED Investment Sp. z o.o.'],
        ['label' => 'Adres', 'value' => 'ul. Przykładowa 1, 00-001 Warszawa'],
        ['label' => 'E-mail', 'value' => 'info@ed-investment.pl', 'href' => 'mailto:info@ed-investment.pl'],
        ['label' => 'Telefon', 'value' => '+48 607 679 317', 'href' => 'tel:+48607679317'],
    ];
@endphp

<section id="kontakt" class="bg-contact text-ivory" aria-labelledby="contact-heading">
    <div class="mx-auto max-w-[1200px] px-5 py-16 md:px-8 md:py-20 lg:px-10 lg:py-24 2xl:max-w-[1320px] 2xl:py-28">
        <div class="grid gap-12 lg:grid-cols-2 lg:gap-16 xl:gap-24">
            <div>
                <p class="mb-3 text-[0.6875rem] font-medium tracking-[0.22em] text-brand uppercase md:mb-4 md:text-xs">
                    Kontakt
                </p>

                <h2
                    id="contact-heading"
                    class="max-w-[12ch] font-serif text-[1.875rem] leading-tight text-ivory md:text-[2.25rem] lg:text-[2.75rem] 2xl:text-[3.25rem]"
                >
                    Skontaktuj się z nami
                </h2>

                <dl class="mt-10 space-y-6 md:mt-12">
                    @foreach ($details as $detail)
                        <div>
                            <dt class="text-[0.6875rem] font-medium tracking-[0.18em] text-brand uppercase">
                                {{ $detail['label'] }}
                            </dt>
                            <dd class="mt-1.5 text-sm text-slate md:text-[0.9375rem]">
                                @if (! empty($detail['href']))
                                    <a href="{{ $detail['href'] }}" class="transition hover:text-ivory">
                                        {{ $detail['value'] }}
                                    </a>
                                @else
                                    {{ $detail['value'] }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div>
                <livewire:contact-form />
            </div>
        </div>
    </div>
</section>
