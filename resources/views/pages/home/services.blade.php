@php
  $services = [
      [
          'icon' => 'financing',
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
          'icon' => 'advisory',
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
          'icon' => 'waste',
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
    <img
      src="{{ asset('images/background.webp') }}"
      alt=""
      class="absolute inset-0 size-full object-cover opacity-40"
    >
    <div class="absolute inset-0 bg-navy/75"></div>
  </div>

  <div
    class="relative mx-auto max-w-[1200px] px-5 py-16 md:px-8 md:py-20 lg:px-10 lg:py-24 2xl:max-w-[1320px] 2xl:py-28">
    <div class="mx-auto max-w-xl text-center md:mx-0 md:max-w-2xl md:text-left">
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

    <div class="mt-10 grid gap-5 md:mt-12 md:gap-6 lg:mt-14 lg:grid-cols-2 lg:gap-6 2xl:grid-cols-3 2xl:gap-7">
      @foreach ($services as $service)
        <article class="flex flex-col rounded-2xl border border-white/10 bg-navy/80 p-6 backdrop-blur-sm md:p-7 lg:p-8">
          <div class="mb-5 flex size-11 items-center justify-center rounded-lg bg-brand/15 text-brand md:size-12"
               aria-hidden="true"
          >
            @if ($service['icon'] === 'financing')
              <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 3v18M16.5 7.5c0-1.7-2-3-4.5-3s-4.5 1.3-4.5 3 2 3 4.5 3 4.5 1.3 4.5 3-2 3-4.5 3-4.5-1.3-4.5-3"
                />
              </svg>
            @elseif ($service['icon'] === 'advisory')
              <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5M4 19h16M8 15l3.5-4.5L15 13l5-7"/>
              </svg>
            @else
              <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 4h6l1 2h4v2H4V6h4l1-2ZM6 8h12l-1 12H7L6 8Z"/>
              </svg>
            @endif
          </div>

          <p class="text-[0.6875rem] font-medium tracking-[0.18em] text-brand uppercase">
            {{ $service['label'] }}
          </p>

          <h3 class="mt-2 font-serif text-xl leading-snug text-ivory md:text-[1.375rem] lg:text-[1.5rem]">
            {{ $service['title'] }}
          </h3>

          <p class="mt-3 text-sm leading-relaxed text-slate md:text-[0.9375rem] md:leading-6">
            {{ $service['description'] }}
          </p>

          <ul class="mt-5 space-y-2.5 text-sm text-slate md:mt-6 md:text-[0.9375rem]">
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
