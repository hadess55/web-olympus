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

  $availableTechs = collect($portos->items())
    ->flatMap(fn ($item) => is_array($item->technologies) ? $item->technologies : [])
    ->map(fn ($t) => strtolower(trim((string) $t)))
    ->filter()
    ->unique()
    ->values()
    ->all();
@endphp

<x-layout
  title="Katalog Portofolio"
  description="Jelajahi karya website bisnis, aplikasi web kustom, dan sistem digital yang telah dibangun oleh Tim Olympus Project."
>
  <section
    class="relative py-10 lg:py-14"
    x-data="{
      selectedTech: 'all',
      searchQuery: '',
      matchesFilter(name, techs) {
        const q = this.searchQuery.trim().toLowerCase();
        const matchSearch = !q || name.toLowerCase().includes(q);
        const matchTech = this.selectedTech === 'all' || techs.includes(this.selectedTech);
        return matchSearch && matchTech;
      }
    }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

      {{-- Page Header Banner --}}
      <div class="bento-card rounded-3xl p-7 sm:p-10 mb-10">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
          <div class="max-w-2xl">
            <nav class="flex items-center gap-2 text-xs font-mono text-slate-400 mb-4" aria-label="Breadcrumb">
              <a href="{{ route('home') }}" class="hover:text-sky-300 transition">Beranda</a>
              <span>/</span>
              <span class="text-sky-300">Katalog Portofolio</span>
            </nav>

            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white">
              Arsip Karya &amp; Studi Kasus
            </h1>
            <p class="mt-3 text-sm sm:text-base text-slate-400 leading-relaxed">
              Kumpulan proyek website korporat, aplikasi bisnis, serta platform kustom yang telah kami rancang dan kembangkan untuk berbagai kebutuhan klien.
            </p>
          </div>

          {{-- Search Input --}}
          @if($portos->isNotEmpty())
            <div class="w-full lg:w-72 shrink-0">
              <div class="relative">
                <iconify-icon icon="tabler:search" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></iconify-icon>
                <input
                  type="search"
                  x-model="searchQuery"
                  placeholder="Cari nama proyek..."
                  class="w-full rounded-xl border border-white/10 bg-[#050914]/90 pl-10 pr-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-400/15"
                >
              </div>
            </div>
          @endif
        </div>

        {{-- Technology Filter Pills --}}
        @if(count($availableTechs) > 0)
          <div class="relative z-10 mt-7 pt-6 border-t border-white/[0.07] flex flex-wrap items-center gap-2">
            <button
              type="button"
              @click="selectedTech = 'all'"
              :class="selectedTech === 'all'
                ? 'border-sky-400/50 bg-sky-400/20 text-sky-200'
                : 'border-white/10 bg-white/[0.03] text-slate-400 hover:text-white'"
              class="rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer"
            >
              Semua Teknologi
            </button>

            @foreach($availableTechs as $techKey)
              @php
                $meta = $techMap[$techKey] ?? ['label' => ucfirst($techKey), 'icon' => null, 'invert' => false];
              @endphp
              <button
                type="button"
                @click="selectedTech = '{{ $techKey }}'"
                :class="selectedTech === '{{ $techKey }}'
                  ? 'border-sky-400/50 bg-sky-400/20 text-sky-200'
                  : 'border-white/10 bg-white/[0.03] text-slate-400 hover:text-white'"
                class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-1.5 text-xs font-medium transition cursor-pointer"
              >
                @if($meta['icon'])
                  <img
                    src="{{ asset('tech-icons/'.$meta['icon'].'.svg') }}"
                    alt="{{ $meta['label'] }}"
                    class="h-3.5 w-3.5 object-contain {{ $meta['invert'] ? 'invert brightness-200' : '' }}"
                  >
                @endif
                <span>{{ $meta['label'] }}</span>
              </button>
            @endforeach
          </div>
        @endif
      </div>

      {{-- Portfolio Grid --}}
      @if($portos->isEmpty())
        <div class="bento-card rounded-3xl p-14 text-center">
          <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-sky-400">
            <iconify-icon icon="tabler:folder-bolt" class="text-2xl"></iconify-icon>
          </div>
          <h2 class="mt-4 font-display text-xl font-bold text-white">Belum Ada Data Portofolio</h2>
          <p class="mt-2 text-sm text-slate-400 max-w-md mx-auto">
            Silakan hubungi tim kami untuk melihat demo proyek terbaru sesuai kebutuhan bisnis Anda.
          </p>
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($portos as $p)
            @php
              $techs = array_values(array_filter(array_map(fn ($t) => strtolower(trim((string) $t)), $p->technologies ?? [])));
              $maxTech = 3;
            @endphp

            <article
              x-show="matchesFilter(@js($p->name), @js($techs))"
              x-transition.opacity.duration.200ms
              class="bento-card group flex flex-col rounded-3xl p-3.5"
            >
              {{-- Cover Image --}}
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

              {{-- Body --}}
              <div class="relative z-10 flex flex-1 flex-col justify-between px-2.5 pt-5 pb-2">
                <div>
                  <h2 class="font-display text-xl font-bold text-white line-clamp-1 group-hover:text-sky-300 transition-colors">
                    <a href="{{ route('project.show', $p->slug) }}">{{ $p->name }}</a>
                  </h2>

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
                          +{{ count($techs) - $maxTech }} lainnya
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
          @endforeach
        </div>

        {{-- Pagination --}}
        @if($portos->hasPages())
          <div class="mt-12">
            {{ $portos->onEachSide(1)->links() }}
          </div>
        @endif
      @endif
    </div>
  </section>
</x-layout>
