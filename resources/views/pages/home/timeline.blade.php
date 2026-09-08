@php
    $milestones = [
        [
            'year' => '2001',
            'description' => 'Analiza rynku oraz doradztwo w akwizycji klientów dla Algorithmics (Toronto, Kanada) — systemy analizy ryzyka dla banków i instytucji finansowych.',
        ],
        [
            'year' => '2002',
            'description' => 'Doradztwo w zakresie pozyskiwania partnerów technologicznych na terenie Polski dla Sungard — producenta systemów business intelligence.',
        ],
        [
            'year' => '2003',
            'description' => 'Założenie i wsparcie w rozpoczęciu działań dla Infostore AG (Baden-Baden, Niemcy) — branża pozyskiwania informacji gospodarczych.',
        ],
        [
            'year' => '2004',
            'description' => 'Doradztwo oraz wsparcie operacyjne w sprzedaży oprogramowania dla EMAX S.A. (Poznań).',
        ],
        [
            'year' => '2005',
            'description' => 'Wprowadzenie na rynek oraz doradztwo dla Altor Group GmbH&KG (Heidelberg, Niemcy) — branża zarządzania nieruchomościami.',
        ],
        [
            'year' => '2006 – 2008',
            'description' => 'Doradztwo strategiczne dla Kaczmarski Altor Asset Management Sp. z o.o. — fundusz sekurytyzacyjny, koordynacja struktury organizacyjnej.',
        ],
        [
            'year' => '2006 –',
            'description' => 'Inwestycja w projekt Energo Eko I — budowa zakładu termicznego przekształcania odpadów komunalnych (ZTPO).',
        ],
        [
            'year' => '2007',
            'description' => 'Pozyskanie strategicznego inwestora finansowego dla projektu Energo Eko I, funduszu Foksal NFI S.A. (obecnie Zenrein NFI S.A.).',
        ],
        [
            'year' => '2008',
            'description' => 'Pozyskanie inwestora strategicznego dla projektu budowy Autocentrum AutoKlimat Sp. z o.o. — grupa Koch Automobile A.G. (Berlin).',
        ],
        [
            'year' => '2009 – 2012',
            'description' => 'Inwestycja i doradztwo w prowadzeniu działalności dla Concreate Sp. z o.o. — producent betonu architektonicznego (Kraków).',
        ],
        [
            'year' => '2011 –',
            'description' => 'Rozpoczęcie projektu Waste Management Systems — inwestycje w zakresie gospodarki odpadami komunalnymi.',
        ],
        [
            'year' => '2012 –',
            'description' => 'Założenie Spółki Suncash Sp. z o.o. — modele finansowania inwestycji, głównie LED dla Sektora Publicznego.',
        ],
    ];
@endphp

<section id="projekty" class="bg-surface" aria-labelledby="timeline-heading">
    <div class="mx-auto max-w-[1200px] px-5 py-16 md:px-8 md:py-20 lg:px-10 lg:py-24 2xl:max-w-[1320px] 2xl:py-28">
        <h2
            id="timeline-heading"
            class="max-w-3xl font-serif text-[1.625rem] leading-tight text-ink md:text-[2rem] lg:text-[2.5rem] 2xl:text-[2.75rem]"
        >
            Wybrane zrealizowane projekty i transakcje
        </h2>

        <ul class="mt-10 border-t border-line md:mt-12 lg:mt-14">
            @foreach ($milestones as $milestone)
                <li class="grid grid-cols-[4.5rem_1fr] gap-4 border-b border-line py-5 md:grid-cols-[7.5rem_1fr] md:gap-8 md:py-6 lg:grid-cols-[9rem_1fr] lg:gap-12 lg:py-7">
                    <span class="shrink-0 text-sm font-semibold text-brand md:text-base">
                        {{ $milestone['year'] }}
                    </span>
                    <p class="text-sm leading-relaxed text-ink/85 md:text-[0.9375rem] md:leading-6 lg:text-base lg:leading-7">
                        {{ $milestone['description'] }}
                    </p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
