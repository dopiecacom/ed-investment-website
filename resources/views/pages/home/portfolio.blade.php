@php
    $projects = [
        [
            'title' => 'GetInfo S.A.',
            'category' => 'Finanse',
            'description' => 'Od czerwca 2012 r. ED Investment Sp. z o.o. jest akcjonariuszem w GETINFO S.A., firmie zajmującej się dostarczaniem informacji gospodarczych oraz windykacją należności.',
        ],
        [
            'title' => 'SunCash',
            'category' => 'Investment Advisory',
            'description' => 'Kompleksowe poprowadzenie inwestycji związanych z instalacjami fotowoltaicznymi, produkującymi energię elektryczną pochodzącą z promieni słonecznych przy zastosowaniu nowoczesnych technologii.',
        ],
        [
            'title' => 'Energo Eko I S.A.',
            'category' => 'Waste Management',
            'description' => 'Spółka, której celem jest budowa instalacji do niskotemperaturowej, suchej destylacji odpadów komunalnych i przemysłowych.',
        ],
        [
            'title' => 'Waste Management Systems',
            'category' => 'Eco Odpady',
            'description' => 'Przedsięwzięcie powstało jako projekt mający na celu szeroko pojęte zarządzanie gospodarką odpadami komunalnymi.',
        ],
        [
            'title' => 'Concreate Sp. z o.o.',
            'category' => 'Budownictwo',
            'description' => 'ED Investment Sp. z o.o. jest udziałowcem w firmie zajmującej się produkcją oraz dystrybucją betonu architektonicznego.',
        ],
        [
            'title' => 'Spectraling Sp. z o.o.',
            'category' => 'Usługi',
            'description' => 'Biuro tłumaczeń specjalizujące się w projektach dotyczących zarządzania informacją wielojęzyczną.',
        ],
        [
            'title' => 'Summa Lingua S.A.',
            'category' => 'Usługi',
            'description' => 'Spółka akcyjna powstała w wyniku fuzji warszawskiego biura tłumaczeń Busy B Translations i Spectraling Sp. z o.o.',
        ],
    ];
@endphp

<section id="portfolio" class="bg-ivory" aria-labelledby="portfolio-heading">
    <div class="mx-auto max-w-[1200px] px-5 py-16 md:px-8 md:py-20 lg:px-10 lg:py-24 2xl:max-w-[1320px] 2xl:py-28">
        <div class="max-w-xl">
            <p class="mb-3 text-[0.6875rem] font-medium tracking-[0.22em] text-brand uppercase md:mb-4 md:text-xs">
                Portfolio
            </p>

            <h2
                id="portfolio-heading"
                class="font-serif text-[1.875rem] leading-tight text-ink md:text-[2.25rem] lg:text-[2.75rem] 2xl:text-[3.25rem]"
            >
                Wybrane projekty
            </h2>
        </div>

        <div class="mt-10 grid gap-4 md:mt-12 md:grid-cols-2 md:gap-5 lg:mt-14 lg:gap-6 2xl:grid-cols-3">
            @foreach ($projects as $project)
                <article class="rounded-card border border-line bg-surface p-6 md:p-7 lg:p-8">
                    <h3 class="font-serif text-xl leading-snug text-ink md:text-[1.375rem] lg:text-[1.5rem]">
                        {{ $project['title'] }}
                    </h3>

                    <p class="mt-2 text-[0.6875rem] font-medium tracking-[0.18em] text-brand uppercase">
                        {{ $project['category'] }}
                    </p>

                    <p class="mt-3 text-sm leading-relaxed text-muted md:text-[0.9375rem] md:leading-6">
                        {{ $project['description'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>
