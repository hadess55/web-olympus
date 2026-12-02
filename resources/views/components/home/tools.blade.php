@props([
    'technologies' => null,
])

@php
  $stackItems = $technologies ?? \App\Models\Technology::featuredStackItems();
@endphp

@if(count($stackItems) > 0)
  <section id="tools" data-reveal="up" class="relative py-10 border-y border-white/[0.06] bg-[#060a15]/75 backdrop-blur-sm scroll-mt-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-center gap-4">
        <span class="hidden sm:inline-block h-px w-12 bg-gradient-to-r from-transparent to-white/15"></span>
        <p class="text-center font-mono text-[11px] sm:text-xs uppercase tracking-[0.25em] text-slate-400">
          Ekosistem Teknologi Produksi yang Kami Kuasai
        </p>
        <span class="hidden sm:inline-block h-px w-12 bg-gradient-to-l from-transparent to-white/15"></span>
      </div>

      <div class="mt-7 overflow-hidden marquee-mask py-1">
        <ul class="flex w-max items-center gap-4 sm:gap-5 animate-olympus-marquee" aria-label="Teknologi andalan Olympus Project">
          @foreach ([$stackItems, $stackItems] as $setIndex => $group)
            @foreach ($group as $tech)
              <li class="shrink-0" @if($setIndex === 1) aria-hidden="true" @endif>
                <div class="group flex items-center gap-3 rounded-2xl border border-white/[0.08] bg-white/[0.03] px-5 py-3 transition-all duration-300 hover:-translate-y-1 hover:border-sky-400/45 hover:bg-sky-400/[0.08] hover:shadow-[0_12px_28px_-12px_rgba(56,189,248,0.4)] cursor-default">
                  <x-tech-icon
                    :logo="$tech['logo_url'] ?? null"
                    :iconify="$tech['iconify'] ?? null"
                    :alt="$tech['label']"
                    :invert="$tech['invert'] ?? false"
                    size-class="h-6 w-6 transition-transform duration-300 group-hover:scale-110"
                    text-class="text-2xl transition-transform duration-300 group-hover:scale-110"
                  />
                  <span class="text-sm font-medium text-slate-200 whitespace-nowrap transition-colors group-hover:text-white">
                    {{ $tech['label'] }}
                  </span>
                </div>
              </li>
            @endforeach
          @endforeach
        </ul>
      </div>
    </div>
  </section>
@endif
