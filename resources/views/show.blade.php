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

  $allPreviewImages = array_values(array_unique(array_filter([$coverUrl, ...($gallery ?? [])])));
  $waInquiryUrl = 'https://wa.me/6285947582570?text=' . urlencode("Halo Tim Olympus Project, saya tertarik mendiskusikan pembuatan project serupa dengan: {$portofolio->name}");
@endphp

<x-layout
  :title="$portofolio->name"
  :description="$portofolio->excerpt"
>
  <section
    class="relative py-10 lg:py-14"
    x-data="{
      lightboxOpen: false,
      activeIndex: 0,
      images: @js($allPreviewImages),
      openLightbox(index) {
        this.activeIndex = index;
        this.lightboxOpen = true;
        document.body.style.overflow = 'hidden';
      },
      closeLightbox() {
        this.lightboxOpen = false;
        document.body.style.overflow = '';
      },
      nextImage() {
        if (!this.images.length) return;
        this.activeIndex = (this.activeIndex + 1) % this.images.length;
      },
      prevImage() {
        if (!this.images.length) return;
        this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
      }
    }"
    @keydown.escape.window="if (lightboxOpen) closeLightbox()"
    @keydown.arrow-right.window="if (lightboxOpen) nextImage()"
    @keydown.arrow-left.window="if (lightboxOpen) prevImage()"
  >
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

      {{-- Top Breadcrumb & Back Link --}}
      <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <nav class="flex items-center gap-2 text-xs font-mono text-slate-400" aria-label="Breadcrumb">
          <a href="{{ route('home') }}" class="hover:text-sky-300 transition">Beranda</a>
          <span>/</span>
          <a href="{{ route('project') }}" class="hover:text-sky-300 transition">Portofolio</a>
          <span>/</span>
          <span class="text-sky-300 truncate max-w-[220px] sm:max-w-sm">{{ $portofolio->name }}</span>
        </nav>

        <a
          href="{{ route('project') }}"
          class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-semibold text-slate-200 transition hover:border-sky-400/40 hover:text-white"
        >
          <iconify-icon icon="tabler:arrow-left" class="text-sky-400 text-sm"></iconify-icon>
          <span>Kembali ke Katalog</span>
        </a>
      </div>

      {{-- Main Two-Column Layout --}}
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- LEFT: Primary Case Study Content --}}
        <div class="lg:col-span-8 space-y-6">
          <div class="glass-panel rounded-3xl p-4 sm:p-6">
            {{-- Hero Cover Image --}}
            <div
              class="group relative overflow-hidden rounded-2xl bg-[#050914] ring-1 ring-white/10 cursor-zoom-in"
              @click="openLightbox(0)"
            >
              <div class="aspect-[16/10] max-h-[460px] w-full">
                <img
                  src="{{ $coverUrl }}"
                  alt="{{ $portofolio->name }}"
                  class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.02]"
                  loading="eager"
                  decoding="async"
                >
              </div>
              <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050914]/70 via-transparent to-transparent"></div>

              <div class="absolute bottom-3.5 right-3.5 inline-flex items-center gap-1.5 rounded-xl border border-white/15 bg-black/70 px-3 py-1.5 text-xs font-medium text-slate-200 backdrop-blur-md">
                <iconify-icon icon="tabler:zoom-in" class="text-sky-400"></iconify-icon>
                <span>Perbesar Gambar</span>
              </div>
            </div>

            {{-- Title & Tech Stack --}}
            <div class="mt-6 px-1 sm:px-2">
              <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-slate-400">
                <span class="inline-flex items-center gap-1.5 rounded-md border border-sky-400/25 bg-sky-400/10 px-2.5 py-1 text-sky-300">
                  <iconify-icon icon="tabler:verified" class="text-sm"></iconify-icon>
                  Olympus Case Study
                </span>
                @if(!empty($dateText))
                  <span class="inline-flex items-center gap-1.5">
                    <iconify-icon icon="tabler:calendar-event" class="text-sky-400"></iconify-icon>
                    {{ $dateText }}
                  </span>
                @endif
              </div>

              <h1 class="mt-3.5 font-display text-2xl sm:text-3xl lg:text-4xl font-bold text-white leading-tight">
                {{ $portofolio->name }}
              </h1>

              @if(!empty($technologies))
                <div class="mt-5 flex flex-wrap gap-2">
                  @foreach($technologies as $key)
                    @php
                      $m = $techMap[$key] ?? ['label' => ucfirst($key), 'icon' => null, 'invert' => false, 'badge' => 'border-white/15 bg-white/5 text-slate-300'];
                    @endphp
                    <span class="inline-flex items-center gap-2 rounded-lg border px-3 py-1.5 text-xs font-medium {{ $m['badge'] }}">
                      @if($m['icon'])
                        <img
                          src="{{ asset('tech-icons/'.$m['icon'].'.svg') }}"
                          alt="{{ $m['label'] }}"
                          class="h-3.5 w-3.5 object-contain {{ $m['invert'] ? 'invert brightness-200' : '' }}"
                        >
                      @endif
                      {{ $m['label'] }}
                    </span>
                  @endforeach
                </div>
              @endif

              {{-- Project Description --}}
              @if(!empty($portofolio->description))
                <div class="mt-7 pt-7 border-t border-white/10">
                  <h2 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-sky-300 mb-3">
                    Tentang Proyek
                  </h2>
                  <div class="text-sm sm:text-base text-slate-300 leading-relaxed space-y-4">
                    {!! nl2br(e($portofolio->description)) !!}
                  </div>
                </div>
              @endif

              {{-- Project Gallery Thumbnails --}}
              @if(!empty($gallery) && count($gallery) > 0)
                <div class="mt-8 pt-7 border-t border-white/10">
                  <div class="flex items-center justify-between mb-4">
                    <h2 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-sky-300">
                      Galeri Tangkapan Layar ({{ count($gallery) }})
                    </h2>
                    <span class="text-xs text-slate-500">Klik gambar untuk pratinjau penuh</span>
                  </div>

                  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                    @foreach($gallery as $gUrl)
                      @php
                        $lightboxIdx = array_search($gUrl, $allPreviewImages, true);
                        $targetIdx = $lightboxIdx !== false ? $lightboxIdx : 0;
                      @endphp
                      <button
                        type="button"
                        @click="openLightbox({{ $targetIdx }})"
                        class="group relative aspect-[4/3] overflow-hidden rounded-xl border border-white/10 bg-[#050914] focus:outline-none focus:ring-2 focus:ring-sky-400 cursor-zoom-in"
                      >
                        <img
                          src="{{ $gUrl }}"
                          alt="Dokumentasi {{ $portofolio->name }}"
                          class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110"
                          loading="lazy"
                          decoding="async"
                        >
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-sky-950/35 transition flex items-center justify-center">
                          <iconify-icon icon="tabler:arrows-maximize" class="text-white text-xl opacity-0 group-hover:opacity-100 transition"></iconify-icon>
                        </div>
                      </button>
                    @endforeach
                  </div>
                </div>
              @endif
            </div>
          </div>
        </div>

        {{-- RIGHT: Conversion Card + Other Projects Sidebar --}}
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
          {{-- Direct Project Inquiry Card --}}
          <div class="bento-card rounded-3xl p-6">
            <div class="relative z-10">
              <div class="flex items-center gap-3">
                <img src="{{ asset('default/logo2.png') }}" alt="Olympus Project" class="h-10 w-10 rounded-full ring-1 ring-white/20">
                <div>
                  <h3 class="font-display text-base font-bold text-white">Tertarik Sistem Serupa?</h3>
                  <p class="text-xs text-slate-400">Konsultasi langsung dengan Tim Olympus</p>
                </div>
              </div>

              <p class="mt-4 text-xs sm:text-sm text-slate-300 leading-relaxed">
                Kami dapat menyesuaikan desain, fitur, dan integrasi seperti proyek <span class="text-white font-medium">{{ $portofolio->name }}</span> sesuai kebutuhan spesifik bisnis Anda.
              </p>

              <div class="mt-5 space-y-2.5">
                <a
                  href="{{ $waInquiryUrl }}"
                  target="_blank"
                  rel="noopener"
                  class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-sky-400 via-cyan-400 to-indigo-500 px-5 py-3 text-sm font-bold text-slate-950 shadow-[0_0_25px_-5px_rgba(56,189,248,0.55)] transition hover:-translate-y-0.5"
                >
                  <iconify-icon icon="tabler:brand-whatsapp" class="text-lg"></iconify-icon>
                  <span>Tanyakan Estimasi Proyek</span>
                </a>
                <a
                  href="{{ route('home') }}#contact"
                  class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/[0.04] px-5 py-2.5 text-xs font-semibold text-slate-200 transition hover:bg-white/10"
                >
                  <span>Kirim Brief via Formulir</span>
                </a>
              </div>
            </div>
          </div>

          {{-- Other Projects Card --}}
          <div class="glass-panel rounded-3xl p-6">
            <div class="flex items-center justify-between mb-4">
              <h3 class="font-display text-base font-bold text-white">Proyek Lainnya</h3>
              <a href="{{ route('project') }}" class="text-xs font-semibold text-sky-300 hover:text-sky-200">
                Lihat semua
              </a>
            </div>

            @if($others->isEmpty())
              <p class="text-sm text-slate-500">Belum ada proyek lainnya.</p>
            @else
              <ul class="space-y-3">
                @foreach($others as $o)
                  <li>
                    <a
                      href="{{ route('project.show', $o->slug ?: $o->id) }}"
                      class="group flex items-center gap-3.5 rounded-2xl border border-white/[0.07] bg-white/[0.02] p-2.5 transition hover:border-sky-400/35 hover:bg-white/[0.05]"
                    >
                      <div class="h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-[#050914] ring-1 ring-white/10">
                        <img
                          src="{{ $o->cover_url }}"
                          alt="{{ $o->name }}"
                          class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                          loading="lazy"
                          decoding="async"
                        >
                      </div>
                      <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-white line-clamp-2 group-hover:text-sky-300 transition-colors">
                          {{ $o->name }}
                        </p>
                        @if($o->formatted_date)
                          <span class="mt-1 inline-block font-mono text-[11px] text-slate-400">
                            {{ $o->formatted_date }}
                          </span>
                        @endif
                      </div>
                    </a>
                  </li>
                @endforeach
              </ul>
            @endif
          </div>
        </aside>

      </div>
    </div>

    {{-- Interactive Fullscreen Lightbox Modal --}}
    <div
      x-cloak
      x-show="lightboxOpen"
      x-transition.opacity.duration.200ms
      class="fixed inset-0 z-[80] flex items-center justify-center bg-black/90 backdrop-blur-xl p-4"
      @click.self="closeLightbox()"
    >
      {{-- Top Bar --}}
      <div class="absolute inset-x-0 top-0 flex items-center justify-between px-6 py-4">
        <span class="rounded-full border border-white/15 bg-white/10 px-3.5 py-1 font-mono text-xs text-slate-200" x-text="(activeIndex + 1) + ' / ' + images.length"></span>
        <button
          type="button"
          @click="closeLightbox()"
          aria-label="Tutup pratinjau"
          class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:bg-white/20 cursor-pointer"
        >
          <iconify-icon icon="tabler:x" class="text-xl"></iconify-icon>
        </button>
      </div>

      {{-- Prev Button --}}
      <template x-if="images.length > 1">
        <button
          type="button"
          @click.stop="prevImage()"
          aria-label="Gambar sebelumnya"
          class="absolute left-4 sm:left-6 z-10 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white transition hover:border-sky-400/50 hover:bg-black cursor-pointer"
        >
          <iconify-icon icon="tabler:chevron-left" class="text-2xl"></iconify-icon>
        </button>
      </template>

      {{-- Active Image --}}
      <div class="max-h-[85vh] max-w-[90vw] overflow-hidden rounded-2xl ring-1 ring-white/15 shadow-2xl">
        <img
          :src="images[activeIndex] || ''"
          alt="Pratinjau gambar proyek"
          class="max-h-[85vh] max-w-[90vw] object-contain"
        >
      </div>

      {{-- Next Button --}}
      <template x-if="images.length > 1">
        <button
          type="button"
          @click.stop="nextImage()"
          aria-label="Gambar berikutnya"
          class="absolute right-4 sm:right-6 z-10 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white transition hover:border-sky-400/50 hover:bg-black cursor-pointer"
        >
          <iconify-icon icon="tabler:chevron-right" class="text-2xl"></iconify-icon>
        </button>
      </template>
    </div>
  </section>
</x-layout>
