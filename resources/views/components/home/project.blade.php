@php
  $techMap = [
    'tailwind'   => ['label' => 'Tailwind CSS', 'icon' => 'tailwind',   'invert' => false, 'badge' => 'border-sky-400/25 bg-sky-400/10 text-sky-300'],
    'bootstrap'  => ['label' => 'Bootstrap',    'icon' => 'bootstrap',  'invert' => false, 'badge' => 'border-purple-400/25 bg-purple-400/10 text-purple-300'],
    'react'      => ['label' => 'React',        'icon' => 'react',      'invert' => false, 'badge' => 'border-cyan-400/25 bg-cyan-400/10 text-cyan-300'],
    'flutter'    => ['label' => 'Flutter',      'icon' => 'flutter',    'invert' => false, 'badge' => 'border-blue-400/25 bg-blue-400/10 text-blue-300'],
    'wordpress'  => ['label' => 'WordPress',    'icon' => 'wordpress',  'invert' => false, 'badge' => 'border-sky-400/25 bg-sky-400/10 text-sky-200'],
    'alpine'     => ['label' => 'Alpine.js',    'icon' => 'alpine',     'invert' => false, 'badge' => 'border-indigo-400/25 bg-indigo-400/10 text-indigo-300'],
    'laravel'    => ['label' => 'Laravel',      'icon' => 'laravel',    'invert' => false, 'badge' => 'border-rose-400/25 bg-rose-400/10 text-rose-300'],
    'javascript' => ['label' => 'JavaScript',   'icon' => 'javascript', 'invert' => false, 'badge' => 'border-amber-400/25 bg-amber-400/10 text-amber-300'],
    'nextjs'     => ['label' => 'Next.js',      'icon' => 'nextjs',     'invert' => true,  'badge' => 'border-slate-400/25 bg-white/10 text-slate-200'],
  ];
  $swiperId = $swiperId ?? 'portfolio-swiper';
  $canLoop = isset($portos) && $portos->count() > 3;
@endphp

<section id="portfolio" class="relative py-24 lg:py-28 scroll-mt-24">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    {{-- Header + Carousel Controls --}}
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
      <div class="max-w-2xl">
        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-3.5 py-1 font-mono text-xs uppercase tracking-[0.2em] text-sky-300">
          <iconify-icon icon="tabler:briefcase" class="text-sm"></iconify-icon>
          Portofolio Terpilih
        </div>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">
          Karya Nyata yang Telah Kami Bangun
        </h2>
        <p class="mt-3 text-base text-slate-400">
          Setiap proyek dirancang dengan fokus pada keandalan sistem, estetika visual, dan kemudahan penggunaan.
        </p>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        @if(isset($portos) && $portos->isNotEmpty())
          <div class="hidden sm:flex items-center gap-2 mr-2">
            <button
              type="button"
              id="{{ $swiperId }}-prev"
              aria-label="Slide sebelumnya"
              class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/[0.04] text-slate-300 transition hover:border-sky-400/40 hover:bg-white/10 hover:text-white"
            >
              <iconify-icon icon="tabler:chevron-left" class="text-xl"></iconify-icon>
            </button>
            <button
              type="button"
              id="{{ $swiperId }}-next"
              aria-label="Slide berikutnya"
              class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/[0.04] text-slate-300 transition hover:border-sky-400/40 hover:bg-white/10 hover:text-white"
            >
              <iconify-icon icon="tabler:chevron-right" class="text-xl"></iconify-icon>
            </button>
          </div>
        @endif

        <a
          href="{{ $seeAllUrl ?? route('project') }}"
          class="inline-flex items-center gap-2 rounded-xl border border-sky-400/30 bg-sky-400/10 px-5 py-3 text-sm font-semibold text-sky-300 transition hover:bg-sky-400 hover:text-slate-950"
        >
          <span>Lihat Semua Project</span>
          <iconify-icon icon="tabler:arrow-up-right" class="text-base"></iconify-icon>
        </a>
      </div>
    </div>

    @if(!isset($portos) || $portos->isEmpty())
      <div class="bento-card rounded-3xl p-12 text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-sky-400">
          <iconify-icon icon="tabler:folder-bolt" class="text-2xl"></iconify-icon>
        </div>
        <h3 class="mt-4 font-display text-lg font-semibold text-white">Portofolio Sedang Diperbarui</h3>
        <p class="mt-2 text-sm text-slate-400 max-w-md mx-auto">
          Hubungi tim kami untuk melihat demo studi kasus terbaru yang relevan dengan industri bisnis Anda.
        </p>
      </div>
    @else
      <div class="swiper olympus-swiper pb-12!" id="{{ $swiperId }}">
        <div class="swiper-wrapper">
          @foreach($portos as $p)
            @php
              $rawTechs = is_array($p->technologies)
                ? $p->technologies
                : (is_string($p->technologies) ? array_filter(array_map('trim', explode(',', $p->technologies))) : []);
              $techs = array_values(array_filter(array_map(fn ($t) => strtolower(trim((string) $t)), $rawTechs)));
              $maxTech = 3;
            @endphp

            <div class="swiper-slide h-auto!">
              <article class="bento-card group flex h-full flex-col rounded-3xl p-3.5">
                {{-- Framed Cover Preview --}}
                <a href="{{ route('project.show', $p->slug) }}" class="relative block aspect-[16/10] overflow-hidden rounded-2xl bg-[#050914] ring-1 ring-white/10">
                  <img
                    src="{{ $p->cover_url }}"
                    alt="{{ $p->name }}"
                    width="768"
                    height="480"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    loading="lazy"
                    decoding="async"
                  >
                  <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050914]/80 via-transparent to-black/20"></div>

                  {{-- Brand Stamp --}}
                  <div class="absolute top-3 right-3 flex h-8 w-8 items-center justify-center rounded-full bg-black/75 ring-1 ring-white/20 backdrop-blur-md">
                    <img src="{{ asset('default/logo2.png') }}" alt="Olympus Project" class="h-6 w-6 rounded-full object-contain">
                  </div>

                  @if($p->formatted_date)
                    <div class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-black/65 px-2.5 py-1 font-mono text-[11px] text-slate-200 backdrop-blur-md">
                      <iconify-icon icon="tabler:calendar-event" class="text-sky-400"></iconify-icon>
                      <span>{{ $p->formatted_date }}</span>
                    </div>
                  @endif
                </a>

                {{-- Card Body --}}
                <div class="relative z-10 flex flex-1 flex-col justify-between px-2.5 pt-5 pb-2">
                  <div>
                    <h3 class="font-display text-xl font-bold text-white line-clamp-1 group-hover:text-sky-300 transition-colors">
                      <a href="{{ route('project.show', $p->slug) }}">{{ $p->name }}</a>
                    </h3>

                    @if(count($techs) > 0)
                      <div class="mt-3 flex flex-wrap gap-1.5">
                        @foreach(array_slice($techs, 0, $maxTech) as $key)
                          @php
                            $m = $techMap[$key] ?? ['label' => ucfirst($key), 'icon' => null, 'invert' => false, 'badge' => 'border-white/15 bg-white/5 text-slate-300'];
                          @endphp
                          <span class="inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $m['badge'] }}">
                            @if($m['icon'])
                              <img
                                src="{{ asset('tech-icons/'.$m['icon'].'.svg') }}"
                                alt="{{ $m['label'] }}"
                                class="h-3 w-3 shrink-0 object-contain {{ $m['invert'] ? 'invert brightness-200' : '' }}"
                                loading="lazy"
                                decoding="async"
                              >
                            @endif
                            {{ $m['label'] }}
                          </span>
                        @endforeach

                        @if(count($techs) > $maxTech)
                          <span class="rounded-md border border-white/10 bg-white/[0.04] px-2 py-0.5 font-mono text-[11px] text-slate-400">
                            +{{ count($techs) - $maxTech }}
                          </span>
                        @endif
                      </div>
                    @endif

                    @if($p->excerpt)
                      <p class="mt-3.5 text-sm leading-relaxed text-slate-400 line-clamp-2">
                        {{ $p->excerpt }}
                      </p>
                    @endif
                  </div>

                  <div class="mt-6 pt-4 border-t border-white/[0.07]">
                    <a
                      href="{{ route('project.show', $p->slug) }}"
                      class="inline-flex w-full items-center justify-between rounded-xl border border-white/10 bg-white/[0.03] px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white transition group-hover:border-sky-400/40 group-hover:bg-sky-400/15 group-hover:text-sky-200"
                    >
                      <span>Lihat Studi Kasus</span>
                      <iconify-icon icon="tabler:arrow-right" class="text-base transition-transform duration-200 group-hover:translate-x-1"></iconify-icon>
                    </a>
                  </div>
                </div>
              </article>
            </div>
          @endforeach
        </div>

        <div class="swiper-pagination bottom-0!"></div>
      </div>

      @pushOnce('scripts')
        <script>
          document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swiper === 'undefined') return;
            new Swiper('#{{ $swiperId }}', {
              loop: {{ $canLoop ? 'true' : 'false' }},
              speed: 650,
              grabCursor: true,
              autoplay: { delay: 3800, disableOnInteraction: false, pauseOnMouseEnter: true },
              spaceBetween: 24,
              pagination: {
                el: '#{{ $swiperId }} .swiper-pagination',
                clickable: true,
              },
              navigation: {
                prevEl: '#{{ $swiperId }}-prev',
                nextEl: '#{{ $swiperId }}-next',
              },
              breakpoints: {
                0: { slidesPerView: 1, spaceBetween: 16 },
                768: { slidesPerView: 2, spaceBetween: 20 },
                1200: { slidesPerView: 3, spaceBetween: 24 },
              },
            });
          });
        </script>
      @endPushOnce
    @endif
  </div>
</section>
