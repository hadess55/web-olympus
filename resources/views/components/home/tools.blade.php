@php
  $stackItems = [
    ['img' => 'tech-icons/laravel.svg',    'label' => 'Laravel',      'invert' => false],
    ['img' => 'tech-icons/tailwind.svg',   'label' => 'Tailwind CSS', 'invert' => false],
    ['img' => 'tech-icons/react.svg',      'label' => 'React',        'invert' => false],
    ['img' => 'tech-icons/nextjs.svg',     'label' => 'Next.js',      'invert' => true],
    ['img' => 'tech-icons/flutter.svg',    'label' => 'Flutter',      'invert' => false],
    ['img' => 'tech-icons/alpine.svg',     'label' => 'Alpine.js',    'invert' => false],
    ['img' => 'tech-icons/javascript.svg', 'label' => 'JavaScript',   'invert' => false],
    ['img' => 'images/tools/figma.svg',    'label' => 'Figma UI/UX',  'invert' => false],
    ['img' => 'images/tools/hostinger.svg','label' => 'Cloud Deploy', 'invert' => false],
  ];
@endphp

<section id="tools" class="relative py-10 border-y border-white/[0.06] bg-[#060a15]/70 backdrop-blur-sm scroll-mt-28">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <p class="text-center font-mono text-xs uppercase tracking-[0.25em] text-slate-400">
      Ditenagai Ekosistem Teknologi Modern &amp; Standar Industri
    </p>

    <div class="mt-7 overflow-hidden marquee-mask">
      <ul class="flex w-max items-center gap-4 sm:gap-5 animate-olympus-marquee" aria-label="Teknologi andalan Olympus Project">
        @foreach ([$stackItems, $stackItems] as $setIndex => $group)
          @foreach ($group as $tech)
            <li class="shrink-0" @if($setIndex === 1) aria-hidden="true" @endif>
              <div class="flex items-center gap-3 rounded-2xl border border-white/[0.08] bg-white/[0.03] px-5 py-3 transition duration-300 hover:border-sky-400/35 hover:bg-white/[0.06]">
                <img
                  src="{{ asset($tech['img']) }}"
                  alt="{{ $tech['label'] }}"
                  width="28"
                  height="28"
                  class="h-6 w-6 object-contain {{ $tech['invert'] ? 'invert brightness-200' : '' }}"
                  loading="lazy"
                  decoding="async"
                >
                <span class="text-sm font-medium text-slate-200 whitespace-nowrap">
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
