<section class="relative flex min-h-dvh flex-col overflow-hidden text-ivory" aria-labelledby="hero-heading">
    <div class="pointer-events-none absolute inset-0" aria-hidden="true">
        <img
            src="{{ asset('images/background.webp') }}"
            alt=""
            class="absolute inset-0 size-full object-cover"
        >
        <div class="absolute inset-0 bg-navy/80"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-navy/40 via-navy/70 to-navy"></div>
    </div>

    <x-site-header />

    <div class="relative z-10 flex flex-1 flex-col items-center justify-center px-5 pb-16 pt-28 text-center md:px-8 md:pb-20 md:pt-32 lg:px-10 lg:pb-24 lg:pt-36 2xl:pb-28 2xl:pt-40">
        <p class="mb-5 text-[0.625rem] font-medium tracking-[0.28em] text-brand uppercase md:mb-6 md:text-[0.6875rem] lg:tracking-[0.32em]">
            ED Investment Sp. z o.o.
        </p>

        <h1 id="hero-heading" class="font-serif leading-[1.05]">
            <span class="block text-[clamp(1.75rem,5vw,2.75rem)] font-normal text-slate md:text-[2.75rem] lg:text-[3.25rem] 2xl:text-[3.75rem]">
                Doradztwo
            </span>
            <span class="mt-1 block text-[clamp(2.5rem,8vw,4.5rem)] font-medium text-ivory md:mt-1.5 md:text-[4.25rem] lg:text-[5rem] 2xl:text-[5.75rem]">
                Inwestycje
            </span>
            <span class="mt-1 block text-[clamp(2rem,6.5vw,3.5rem)] font-normal italic text-brand md:mt-1.5 md:text-[3.25rem] lg:text-[3.75rem] 2xl:text-[4.25rem]">
                Finanse
            </span>
        </h1>

        <p class="mt-6 max-w-[20rem] text-sm leading-relaxed text-slate md:mt-8 md:max-w-md md:text-base lg:max-w-lg lg:text-[1.0625rem] lg:leading-7">
            Ponad 20 lat doświadczenia w prowadzeniu biznesu na rynku polskim oraz międzynarodowym.
        </p>

        <div class="mt-8 flex w-full max-w-[17.5rem] flex-col gap-3 md:mt-10 md:max-w-none md:w-auto md:flex-row md:gap-4">
            <a
                href="#uslugi"
                class="inline-flex items-center justify-center bg-brand px-7 py-3.5 text-[0.6875rem] font-semibold tracking-[0.14em] text-navy hover:text-white uppercase transition hover:bg-brand-dark md:min-w-[11.5rem] md:px-8 md:text-xs"
            >
                Nasze usługi
            </a>
            <a
                href="#o-nas"
                class="inline-flex items-center justify-center border border-ivory/80 px-7 py-3.5 text-[0.6875rem] font-semibold tracking-[0.14em] text-ivory uppercase transition hover:border-ivory hover:bg-ivory/5 md:min-w-[11.5rem] md:px-8 md:text-xs"
            >
                O nas
            </a>
        </div>
    </div>
</section>
