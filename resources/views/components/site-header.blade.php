@php
    $navItems = [
        ['label' => 'O nas', 'href' => '#o-nas'],
        ['label' => 'Usługi', 'href' => '#uslugi'],
        ['label' => 'Portfolio', 'href' => '#portfolio'],
        ['label' => 'Kontakt', 'href' => '#kontakt'],
    ];
@endphp

<header class="absolute inset-x-0 top-0 z-40">
    <div class="mx-auto flex max-w-[1600px] items-center justify-between gap-6 px-5 py-5 md:px-8 lg:px-10 2xl:px-14 2xl:py-7">
        <a href="{{ url('/') }}" class="group flex shrink-0 items-center gap-2.5" aria-label="ED Investment — strona główna">
            <span class="flex size-8 items-center justify-center bg-brand text-[0.8125rem] font-semibold lowercase leading-none text-ivory transition group-hover:bg-brand-dark md:size-9 md:text-sm">
                ed
            </span>
            <span class="text-[0.6875rem] font-semibold tracking-[0.18em] text-ivory uppercase md:text-xs">
                Investment
            </span>
        </a>

        <nav class="hidden items-center gap-7 md:flex lg:gap-9" aria-label="Główne">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="text-[0.6875rem] font-medium tracking-[0.14em] text-ivory/90 uppercase transition hover:text-brand lg:text-xs"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <a
                href="tel:+48000000000"
                class="inline-flex items-center gap-2 border border-brand px-3.5 py-2 text-[0.6875rem] font-medium tracking-[0.08em] text-brand transition hover:bg-brand hover:text-navy lg:px-4 lg:text-xs"
            >
                <svg class="size-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path
                        d="M14.5 11.2v1.7a1.4 1.4 0 0 1-1.5 1.4 12.3 12.3 0 0 1-5.4-1.9 12 12 0 0 1-3.7-3.7A12.3 12.3 0 0 1 2 3.3 1.4 1.4 0 0 1 3.4 1.8h1.7a1.4 1.4 0 0 1 1.4 1.2c.1.7.3 1.4.5 2a1.4 1.4 0 0 1-.3 1.5L5.9 7.3a11.2 11.2 0 0 0 3.7 3.7l.8-.8a1.4 1.4 0 0 1 1.5-.3c.6.2 1.3.4 2 .5a1.4 1.4 0 0 1 1.2 1.4Z"
                        stroke="currentColor"
                        stroke-width="1.25"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
                +48 000 000 000
            </a>
        </nav>

        <button
            type="button"
            class="inline-flex size-10 items-center justify-center text-brand md:hidden"
            data-mobile-nav-toggle
            aria-controls="mobile-nav"
            aria-expanded="false"
            aria-label="Otwórz menu"
        >
            <span class="flex w-6 flex-col gap-1.5" aria-hidden="true">
                <span class="h-0.5 w-full bg-current"></span>
                <span class="h-0.5 w-full bg-current"></span>
                <span class="h-0.5 w-full bg-current"></span>
            </span>
        </button>
    </div>
</header>

{{-- Mobile drawer --}}
<div
    class="fixed inset-0 z-50 hidden md:hidden"
    data-mobile-nav
    id="mobile-nav"
    aria-hidden="true"
>
    <div class="absolute inset-0 bg-navy/70" data-mobile-nav-overlay></div>

    <div
        class="absolute inset-y-0 left-0 flex w-[min(18.5rem,78vw)] -translate-x-full flex-col border-r border-brand bg-navy pt-10 pl-8 pr-6 transition-transform duration-300 ease-out"
        data-mobile-nav-panel
    >
        <nav class="flex flex-col gap-5" aria-label="Menu mobilne">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="text-base font-medium tracking-[0.16em] text-slate uppercase transition hover:text-brand"
                    data-mobile-nav-link
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <button
        type="button"
        class="absolute top-5 right-5 z-10 inline-flex size-11 items-center justify-center text-brand"
        data-mobile-nav-close
        aria-label="Zamknij menu"
    >
        <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
        </svg>
    </button>
</div>
