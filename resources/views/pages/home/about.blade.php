@php
  $stats = [
      ['value' => '20+', 'label' => 'lat doświadczenia'],
      ['value' => '50+', 'label' => 'zrealizowanych projektów'],
      ['value' => '3', 'label' => 'obszary usług'],
  ];

  $paragraphs = [
      'ED Investment jest spółką doradczo inwestycyjną bazującą na ponad 20 letnim doświadczeniu w prowadzeniu biznesu na rynku polskim oraz międzynarodowym.',
      'Nasza działalność obejmuje głównie usługi doradcze w zakresie doradztwa inwestycyjnego, pozyskiwania finansowania oraz zarządzania gospodarką odpadami komunalnymi.',
      'Skupiamy się na zapewnieniu kompleksowych usług doradczych dla klientów prywatnych, korporacyjnych oraz klientów instytucjonalnych. Nasze usługi oparte są na partnerstwie i indywidualnym podejściu do każdego klienta.',
      'Naszym celem jest świadczenie kompleksowych rozwiązań zarówno dla przedsiębiorstw jak i organów administracji samorządowej. Zespół wykwalifikowanych i doświadczonych specjalistów zapewnia wysoką jakość wykonywanych usług.',
  ];
@endphp

<section id="o-nas" class="bg-cream" aria-labelledby="about-heading">
  <div class="site-container section-y">
    <div class="grid gap-10 md:grid-cols-2 md:gap-12 lg:gap-16 xl:gap-24">
      <div class="flex flex-col">
        <p class="mb-3 text-[0.6875rem] font-medium tracking-[0.22em] text-brand uppercase md:mb-4 md:text-xs">
          O nas
        </p>

        <h2
          id="about-heading"
          class="font-serif text-[1.875rem] leading-[1.15] text-ink md:text-[2.25rem] lg:text-[2.75rem] 2xl:text-[3.25rem]"
          data-about-heading
        >
          <span class="reveal-up block">Kompleksowe</span>
          <span class="reveal-up reveal-delay-1 block italic">rozwiązania</span>
          <span class="reveal-up reveal-delay-2 block">dla biznesu</span>
        </h2>

        <dl class="mt-10 flex flex-col gap-7 md:mt-12 lg:mt-auto lg:flex-row lg:gap-10 xl:gap-14 lg:pt-16">
          @foreach ($stats as $stat)
            <div>
              <dt class="sr-only">{{ $stat['label'] }}</dt>
              <dd>
                <p
                  class="font-serif text-[2.25rem] font-medium leading-none text-brand md:text-[2.5rem] lg:text-[2.75rem] 2xl:text-[3rem]">
                  {{ $stat['value'] }}
                </p>
                <p class="mt-2 text-sm text-muted md:text-[0.9375rem]">
                  {{ $stat['label'] }}
                </p>
              </dd>
            </div>
          @endforeach
        </dl>
      </div>

      <div class="space-y-5 text-[0.9375rem] leading-relaxed text-ink/85 md:text-base md:leading-7 lg:pt-1">
        @foreach ($paragraphs as $paragraph)
          <p>{{ $paragraph }}</p>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section id="zarzad" class="bg-sand" aria-labelledby="board-heading">
  <div class="site-container section-y">
    <p class="mb-3 text-[0.6875rem] font-medium tracking-[0.22em] text-brand uppercase md:mb-4 md:text-xs">
      Zarząd
    </p>

    <h2
      id="board-heading"
      class="font-serif text-[1.5rem] leading-tight text-ink md:text-[1.75rem] lg:text-[2rem]"
    >
      Kierownictwo
    </h2>

    <div class="mt-8 flex items-center gap-5 md:mt-10 md:gap-6">
      <img
        src="{{ asset('images/damian_gorzawski.webp') }}"
        alt="Damian Gorzawski"
        width="120"
        height="120"
        class="size-26 shrink-0 border-2 border-brand object-cover object-top md:size-28 lg:size-30"
        loading="lazy"
      >

      <div>
        <p class="text-lg font-semibold text-ink md:text-xl">
          Damian Gorzawski
        </p>
        <p class="mt-1 text-sm italic text-muted md:text-[0.9375rem]">
          Prezes Zarządu
        </p>
      </div>
    </div>
  </div>
</section>
