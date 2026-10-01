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

<section id="projekty" class="bg-sand" aria-labelledby="timeline-heading">
  <div class="site-container section-y">
    <h2
      id="timeline-heading"
      class="font-fraunces max-w-2xl font-serif text-[1.375rem] leading-tight text-ink md:text-[1.625rem] lg:text-[1.875rem] 2xl:text-2xl"
    >
      Wybrane zrealizowane projekty i transakcje
    </h2>

    <ul class="mt-10 grid grid-cols-[max-content_minmax(0,1fr)] border-t border-line md:mt-12 lg:mt-14">
      @foreach ($milestones as $milestone)
        <li class="col-span-2 grid grid-cols-subgrid items-start gap-x-6 border-b border-line py-5 md:gap-x-10 md:py-6 lg:gap-x-12 lg:py-7">
          <span class="text-right text-sm font-semibold tabular-nums text-brand md:text-sm">
            {{ $milestone['year'] }}
          </span>

          <p class="text-sm leading-relaxed text-ink/85 md:text-[0.9375rem] md:leading-6 lg:text-sm lg:leading-7">
            {{ $milestone['description'] }}
          </p>
        </li>
      @endforeach
    </ul>
  </div>
</section>
