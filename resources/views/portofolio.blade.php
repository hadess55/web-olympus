@php
  $techMap = $techMap ?? \App\Models\Technology::fallbackMap();

  $itemsCollection = collect($portos->items());
  $techCounts = $itemsCollection
    ->flatMap(fn ($item) => is_array($item->technologies) ? $item->technologies : [])
    ->map(fn ($t) => strtolower(trim((string) $t)))
    ->filter()
    ->countBy();

  $availableTechs = $techCounts->keys()->values()->all();

  $clientProjectsIndex = $itemsCollection->map(fn ($item) => [
    'name' => strtolower((string) $item->name),
    'techs' => array_values(array_filter(array_map(fn ($t) => strtolower(trim((string) $t)), $item->technologies ?? []))),
  ])->values()->all();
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
      catalogIndex: @js($clientProjectsIndex),
      matchesFilter(name, techs) {
        const q = this.searchQuery.trim().toLowerCase();
        const matchSearch = !q || name.toLowerCase().includes(q);
        const matchTech = this.selectedTech === 'all' || techs.includes(this.selectedTech);
        return matchSearch && matchTech;
      },
      get visibleCount() {
        const q = this.searchQuery.trim().toLowerCase();
        return this.catalogIndex.filter((p) => {
          const matchSearch = !q || p.name.includes(q);
          const matchTech = this.selectedTech === 'all' || p.techs.includes(this.selectedTech);
          return matchSearch && matchTech;
        }).length;
      },
      resetFilters() {
        this.selectedTech = 'all';
        this.searchQuery = '';
      }
    }"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

      {{-- Page Header Banner --}}
      <div data-reveal="up" class="bento-card rounded-3xl p-7 sm:p-10 mb-10">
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

        {{-- Interactive Technology Filter Pills with Live Counter --}}
        @if(count($availableTechs) > 0)
          <div class="relative z-10 mt-7 pt-6 border-t border-white/[0.07] flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
              <button
                type="button"
                @click="selectedTech = 'all'"
                :class="selectedTech === 'all'
                  ? 'border-sky-400/55 bg-sky-400/20 text-sky-200 shadow-[0_0_18px_-6px_rgba(56,189,248,0.5)]'
                  : 'border-white/10 bg-white/[0.03] text-slate-400 hover:text-white'"
                class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer"
              >
                <span>Semua Teknologi</span>
                <span class="rounded-md bg-white/10 px-1.5 py-0.5 font-mono text-[10px]">{{ count($portos->items()) }}</span>
              </button>

              @foreach($availableTechs as $techKey)
                @php
                  $meta = $techMap[$techKey] ?? ['label' => ucfirst($techKey), 'logo_url' => null, 'iconify' => null, 'invert' => false];
                @endphp
                <button
                  type="button"
                  @click="selectedTech = '{{ $techKey }}'"
                  :class="selectedTech === '{{ $techKey }}'
                    ? 'border-sky-400/55 bg-sky-400/20 text-sky-200 shadow-[0_0_18px_-6px_rgba(56,189,248,0.5)]'
                    : 'border-white/10 bg-white/[0.03] text-slate-400 hover:text-white'"
                  class="inline-flex items-center gap-1.5 rounded-xl border px-3.5 py-1.5 text-xs font-medium transition cursor-pointer"
                >
                  <x-tech-icon
                    :logo="$meta['logo_url'] ?? null"
                    :iconify="$meta['iconify'] ?? null"
                    :alt="$meta['label']"
                    :invert="$meta['invert'] ?? false"
                    size-class="h-3.5 w-3.5"
                    text-class="text-sm"
                  />
                  <span>{{ $meta['label'] }}</span>
                  <span class="font-mono text-[10px] opacity-65">{{ $techCounts[$techKey] ?? 0 }}</span>
                </button>
              @endforeach
            </div>

            <div class="font-mono text-xs text-slate-400">
              Menampilkan <span class="text-sky-300 font-semibold" x-text="visibleCount">{{ count($portos->items()) }}</span> proyek
            </div>
          </div>
        @endif
      </div>

      {{-- Portfolio Grid --}}
      @if($portos->isEmpty())
        <div data-reveal="up" class="bento-card rounded-3xl p-14 text-center">
          <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-sky-400">
            <iconify-icon icon="tabler:folder-bolt" class="text-2xl"></iconify-icon>
          </div>
          <h2 class="mt-4 font-display text-xl font-bold text-white">Belum Ada Data Portofolio</h2>
          <p class="mt-2 text-sm text-slate-400 max-w-md mx-auto">
            Silakan hubungi tim kami untuk melihat demo proyek terbaru sesuai kebutuhan bisnis Anda.
          </p>
        </div>
      @else
        {{-- Empty Search / Filter Feedback --}}
        <div
          x-cloak
          x-show="visibleCount === 0"
          x-transition.opacity.duration.200ms
          class="bento-card rounded-3xl p-12 text-center mb-6"
        >
          <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl border border-white/10 bg-white/[0.04] text-sky-400">
            <iconify-icon icon="tabler:search-off" class="text-xl"></iconify-icon>
          </div>
          <h2 class="mt-4 font-display text-lg font-bold text-white">Tidak Ada Proyek yang Cocok</h2>
          <p class="mt-1.5 text-sm text-slate-400">Coba kata kunci lain atau reset filter teknologi.</p>
          <button
            type="button"
            @click="resetFilters()"
            class="mt-5 inline-flex items-center gap-1.5 rounded-xl border border-sky-400/40 bg-sky-400/15 px-4 py-2 text-xs font-semibold text-sky-200 transition hover:bg-sky-400 hover:text-slate-950 cursor-pointer"
          >
            <iconify-icon icon="tabler:refresh" class="text-sm"></iconify-icon>
            <span>Tampilkan Semua Proyek</span>
          </button>
        </div>

        <div data-stagger="75" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($portos as $p)
            @php
              $techs = array_values(array_filter(array_map(fn ($t) => strtolower(trim((string) $t)), $p->technologies ?? [])));
              $maxTech = 3;
            @endphp

            <article
              data-reveal="up"
              x-show="matchesFilter(@js($p->name), @js($techs))"
              x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 scale-95"
              x-transition:enter-end="opacity-100 scale-100"
              class="bento-card group flex flex-col rounded-3xl p-3.5"
            >
              {{-- Cover Image --}}
              <a href="{{ route('project.show', $p->slug) }}" class="relative block aspect-[16/10] overflow-hidden rounded-2xl bg-[#050914] ring-1 ring-white/10">
                <img
                  src="{{ $p->cover_url }}"
                  alt="{{ $p->name }}"
                  width="768"
                  height="480"
                  class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-107"
                  loading="lazy"
                  decoding="async"
                >
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050914]/85 via-transparent to-black/20"></div>

                <div class="absolute top-3 right-3 flex h-8 w-8 items-center justify-center rounded-full bg-black/75 ring-1 ring-white/20 backdrop-blur-md">
                  <img src="{{ asset('default/logo2.png') }}" alt="Olympus Project" class="h-6 w-6 rounded-full object-contain">
                </div>

                {{-- Hover Floating Pill --}}
                <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                  <span class="translate-y-3 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 inline-flex items-center gap-1.5 rounded-full border border-sky-300/40 bg-[#050914]/85 px-4 py-2 text-xs font-semibold text-sky-200 backdrop-blur-md shadow-xl">
                    <span>Buka Studi Kasus</span>
                    <iconify-icon icon="tabler:arrow-up-right" class="text-sm"></iconify-icon>
                  </span>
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
                          $m = $techMap[$key] ?? ['label' => ucfirst($key), 'logo_url' => null, 'iconify' => null, 'invert' => false, 'badge' => 'border-white/15 bg-white/5 text-slate-300'];
                        @endphp
                        <span class="inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 text-[11px] font-medium {{ $m['badge'] }}">
                          <x-tech-icon
                            :logo="$m['logo_url'] ?? null"
                            :iconify="$m['iconify'] ?? null"
                            :alt="$m['label']"
                            :invert="$m['invert'] ?? false"
                            size-class="h-3 w-3"
                            text-class="text-xs"
                          />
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
