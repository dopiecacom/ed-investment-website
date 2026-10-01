<section class="relative flex min-h-dvh flex-col overflow-hidden text-ivory" aria-labelledby="hero-heading" data-hero>
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute inset-0 bg-navy"></div>
    <div class="bg-soft-photo">
      <img src="{{ asset('images/background.webp') }}" alt="">
    </div>
  </div>

  <x-site-header/>

  <div
    class="site-container relative z-10 flex flex-1 flex-col items-center justify-center pb-16 pt-28 text-center md:pb-20 md:pt-32 lg:pb-24 lg:pt-36">
    <p
      class="reveal-fade mb-5 text-[0.625rem] font-medium tracking-[0.28em] text-brand uppercase md:mb-6 md:text-[0.6875rem]"
      data-hero-reveal>
      ED Investment Sp. z o.o.
    </p>

    <h1 id="hero-heading" class="font-serif leading-[1.05]">
      <span
        class="reveal-fade block text-[1.75rem] font-normal text-slate md:text-[2.75rem] lg:text-[3.25rem] 2xl:text-[3.75rem]"
        data-hero-reveal>
        Doradztwo
      </span>
      <span
        class="reveal-fade mt-1 block text-[2.5rem] font-medium text-ivory md:mt-1.5 md:text-[4.25rem] lg:text-[5rem] 2xl:text-[5.75rem]"
        data-hero-reveal>
        Inwestycje
      </span>
      <span
        class="reveal-fade mt-1 block text-[2rem] font-normal italic text-brand md:mt-1.5 md:text-[3.25rem] lg:text-[3.75rem] 2xl:text-[4.25rem]"
        data-hero-reveal>
        Finanse
      </span>
    </h1>

    <p
      class="reveal-fade mt-6 max-w-[20rem] text-sm leading-relaxed text-slate md:mt-8 md:max-w-md md:text-base lg:max-w-lg lg:text-[1.0625rem] lg:leading-7"
      data-hero-reveal>
      Ponad 20 lat doświadczenia w prowadzeniu biznesu na rynku polskim oraz międzynarodowym.
    </p>

    <div class="mt-8 flex w-full max-w-[17.5rem] flex-col gap-4 md:mt-10 md:max-w-none md:w-auto md:flex-row md:gap-5">
      <a href="#uslugi" class="btn-brand reveal-fade md:min-w-[11.5rem]" data-hero-reveal data-hero-btn>
        <span>Nasze usługi</span>
      </a>

      <a href="#o-nas" class="btn-ghost reveal-fade md:min-w-[11.5rem]" data-hero-reveal data-hero-btn>
        <span>O nas</span>
      </a>
    </div>
  </div>
</section>
