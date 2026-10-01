@php
  $services = [
      [
          'icon' => 'dollar.svg',
          'label' => 'Financing',
          'title' => 'Pozyskiwanie Finansowania',
          'description' => 'Proponujemy finansowanie w formie kapitału własnego wnoszonego przez zewnętrznych inwestorów oraz finansowania dłużnego. Oferujemy pozyskiwanie kapitału na transakcje z wielu źródeł — inwestorów prywatnych, instytucjonalnych oraz banków.',
          'items' => [
              'Finansowanie kapitałowe',
              'Finansowanie dłużne',
              'Modele PPP i koncesje',
              'Monitoring źródeł finansowania',
          ],
      ],
      [
          'icon' => 'arrow.svg',
          'label' => 'Investment Advisory',
          'title' => 'Doradztwo Inwestycyjne',
          'description' => 'Ocena inwestycji, wybór właściwej techniki inwestowania, przygotowanie i realizacja przedsięwzięcia. Rozwój strategii rynkowej, wycena przedsiębiorstw, zarządzanie ryzykiem finansowym i wierzytelnościami.',
          'items' => [
              'Ocena i wycena inwestycji',
              'Fuzje i przejęcia (M&A)',
              'Zarządzanie ryzykiem',
              'Strategia rynkowa',
          ],
      ],
      [
          'icon' => 'trash.svg',
          'label' => 'Waste Management',
          'title' => 'Doradztwo w Zarządzaniu Gospodarką Odpadami',
          'description' => 'Doświadczenie i wiedza pozwoliły na stworzenie oferty w zakresie rozwiązań organizacyjnych, administracyjnych i technicznych związanych z gospodarką odpadami komunalnymi dla jednostek samorządu terytorialnego.',
          'items' => [
              'Rozwiązania organizacyjne',
              'Systemy zarządzania odpadami',
              'Dostosowanie do prawa UE',
              'Wsparcie JST',
          ],
      ],
  ];
@endphp

<section id="uslugi" class="relative overflow-hidden bg-navy text-ivory" aria-labelledby="services-heading">
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute inset-0 bg-navy"></div>
    <div class="bg-soft-photo">
      <img src="{{ asset('images/background.webp') }}" alt="">
    </div>
  </div>

  <div class="site-container section-y relative">
    <div class="max-w-2xl">
      <p class="mb-3 text-[0.6875rem] font-medium tracking-[0.22em] text-brand uppercase md:mb-4 md:text-xs">
        Usługi
      </p>

      <h2
        id="services-heading"
        class="font-serif text-[1.875rem] leading-tight text-ivory md:text-[2.25rem] lg:text-[2.75rem] 2xl:text-[3.25rem]"
      >
        Co oferujemy
      </h2>

      <p class="mt-4 text-[0.9375rem] leading-relaxed text-slate md:mt-5 md:text-base md:leading-7">
        Nasze doświadczenie oraz stale podnoszone kwalifikacje zespołu pozwalają na oferowanie specjalistycznych usług
        dostosowanych ściśle do potrzeb naszych klientów.
      </p>
    </div>

    <div class="mt-10 grid gap-5 md:mt-12 md:gap-6 lg:mt-14 lg:grid-cols-2 2xl:grid-cols-3">
      @foreach ($services as $service)
        <article class="flex flex-col rounded-card border border-[#0E4052] bg-contact p-6 md:p-7 lg:p-8">
          <div
            class="mb-5 flex size-14 items-center justify-center rounded-card bg-[#0C2E41] text-brand"
            aria-hidden="true"
          >
            <img src="{{ asset('images/' . $service['icon']) }}" alt="" class="size-6">
          </div>

          <p class="text-xs font-medium tracking-[0.18em] text-brand uppercase">
            {{ $service['label'] }}
          </p>

          <h3 class="mt-2 font-fraunces text-xl leading-snug text-ivory md:text-[1.375rem] lg:text-xl">
            {{ $service['title'] }}
          </h3>

          <p class="mt-3 text-sm leading-relaxed text-slate md:text-sm md:leading-6">
            {{ $service['description'] }}
          </p>

          <ul class="mt-5 space-y-2.5 text-sm text-slate md:mt-6 md:text-sm">
            @foreach ($service['items'] as $item)
              <li class="flex items-start gap-2.5">
                <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-brand" aria-hidden="true"></span>
                <span>{{ $item }}</span>
              </li>
            @endforeach
          </ul>
        </article>
      @endforeach
    </div>
  </div>
</section>
