@php
  $navItems = $headerData ?? [
    ['label' => 'Beranda',    'href' => '#home'],
    ['label' => 'Layanan',    'href' => '#services'],
    ['label' => 'Alur Kerja', 'href' => '#workflow'],
    ['label' => 'Portofolio', 'href' => '#portfolio'],
    ['label' => 'FAQ',        'href' => '#faq'],
    ['label' => 'Kontak',     'href' => '#contact'],
  ];
  $isProjectPage = request()->routeIs('project*');
@endphp

<header
  x-data="{
    navbarOpen: false,
    scrolled: false,
    activeSection: '{{ $isProjectPage ? '' : '#home' }}',
    init() {
      const sectionIds = ['#home', '#services', '#workflow', '#portfolio', '#faq', '#contact'];
      const onScroll = () => {
        this.scrolled = window.scrollY > 24;
        if ({{ $isProjectPage ? 'true' : 'false' }}) return;
        const probe = window.scrollY + 180;
        for (let i = sectionIds.length - 1; i >= 0; i--) {
          const el = document.querySelector(sectionIds[i]);
          if (el && el.offsetTop <= probe) {
            this.activeSection = sectionIds[i];
            break;
          }
        }
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
      this.$watch('navbarOpen', (val) => {
        document.body.style.overflow = val ? 'hidden' : '';
      });
      if (location.hash && document.querySelector(location.hash)) {
        setTimeout(() => this.scrollTo(location.hash), 50);
      }
    },
    handleNav(e, href) {
      if (!href || !href.startsWith('#')) return;
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        this.activeSection = href;
        this.scrollTo(href);
        return;
      }
      e.preventDefault();
      window.location.href = '{{ url('/') }}' + href;
    },
    scrollTo(sel) {
      const el = document.querySelector(sel);
      if (!el) return;
      const offset = 96;
      const y = el.getBoundingClientRect().top + window.scrollY - offset;
      window.scrollTo({ top: y, behavior: 'smooth' });
      this.navbarOpen = false;
    }
  }"
  class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
  :class="scrolled ? 'py-2.5' : 'py-4 lg:py-5'"
>
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div
      class="flex items-center justify-between rounded-2xl px-4 py-2.5 sm:px-5 transition-all duration-300"
      :class="scrolled
        ? 'bg-[#070b17]/88 backdrop-blur-xl border border-white/12 shadow-[0_20px_50px_-20px_rgba(0,0,0,0.92)]'
        : 'bg-[#080d1a]/55 backdrop-blur-md border border-white/[0.07]'"
    >
      {{-- Brand Identity Lockup --}}
      <a href="{{ route('home') }}" class="group flex items-center gap-3 focus:outline-none">
        <div class="relative flex h-10 w-10 items-center justify-center rounded-full bg-black ring-1 ring-white/20 shadow-[0_0_20px_rgba(56,189,248,0.18)] transition duration-300 group-hover:scale-105 group-hover:ring-sky-400/60">
          <img
            src="{{ asset('default/logo2.png') }}"
            alt="Olympus Project Logo"
            class="h-9 w-9 rounded-full object-contain"
          >
        </div>
        <div class="flex flex-col">
          <span class="font-display text-base font-bold tracking-[0.14em] text-white leading-none">
            OLYMPUS
          </span>
          <span class="mt-1 font-mono text-[10px] font-medium tracking-[0.28em] text-sky-400 leading-none">
            PROJECT
          </span>
        </div>
      </a>

      {{-- Center Navigation (Desktop with Live Scroll-Spy) --}}
      <nav class="hidden lg:flex items-center gap-1 rounded-full border border-white/[0.07] bg-white/[0.02] p-1">
        @foreach($navItems as $item)
          <a
            href="{{ $item['href'] }}"
            @click="handleNav($event, '{{ $item['href'] }}')"
            :class="activeSection === '{{ $item['href'] }}'
              ? 'bg-sky-400/15 text-sky-200 border-sky-400/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.12)]'
              : 'border-transparent text-slate-300 hover:bg-white/[0.06] hover:text-white'"
            class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-sm font-medium transition-all duration-200"
          >
            <span
              x-cloak
              x-show="activeSection === '{{ $item['href'] }}'"
              class="h-1.5 w-1.5 rounded-full bg-sky-400"
            ></span>
            <span>{{ $item['label'] }}</span>
          </a>
        @endforeach
      </nav>

      {{-- Right Actions --}}
      <div class="hidden md:flex items-center gap-2.5">
        <a
          href="{{ route('project') }}"
          class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm font-medium transition-all duration-200 {{ $isProjectPage ? 'bg-sky-400/15 text-sky-200 ring-1 ring-sky-400/40' : 'text-slate-300 hover:bg-white/[0.06] hover:text-white ring-1 ring-white/10' }}"
        >
          <iconify-icon icon="tabler:layout-grid" class="text-base text-sky-400"></iconify-icon>
          <span>Katalog Project</span>
        </a>

        <a
          href="#contact"
          data-magnetic="0.24"
          @click="handleNav($event, '#contact')"
          class="btn-shimmer group relative inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-sky-400 via-cyan-400 to-indigo-500 px-4 py-2 text-sm font-semibold text-slate-950 shadow-[0_0_25px_-5px_rgba(56,189,248,0.55)] transition-all duration-300 hover:shadow-[0_0_34px_-2px_rgba(56,189,248,0.8)]"
        >
          <span>Mulai Project</span>
          <iconify-icon icon="tabler:arrow-up-right" class="text-base transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></iconify-icon>
        </a>
      </div>

      {{-- Mobile Menu Button --}}
      <button
        type="button"
        @click="navbarOpen = !navbarOpen"
        class="inline-flex lg:hidden h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.04] text-slate-200 transition hover:bg-white/10"
        aria-label="Buka menu navigasi"
      >
        <iconify-icon :icon="navbarOpen ? 'tabler:x' : 'tabler:menu-2'" class="text-xl"></iconify-icon>
      </button>
    </div>
  </div>

  {{-- Mobile Backdrop --}}
  <div
    x-cloak
    x-show="navbarOpen"
    x-transition.opacity.duration.250ms
    class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm lg:hidden"
    @click="navbarOpen = false"
  ></div>

  {{-- Mobile Drawer --}}
  <div
    x-cloak
    x-show="navbarOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="translate-x-full opacity-0"
    x-transition:enter-end="translate-x-0 opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-x-0 opacity-100"
    x-transition:leave-end="translate-x-full opacity-0"
    @keydown.escape.window="navbarOpen = false"
    class="fixed inset-y-0 right-0 z-50 w-full max-w-xs border-l border-white/10 bg-[#070b16]/95 p-6 backdrop-blur-2xl shadow-2xl lg:hidden flex flex-col justify-between"
  >
    <div>
      <div class="flex items-center justify-between border-b border-white/10 pb-5">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
          <img src="{{ asset('default/logo2.png') }}" alt="Olympus Project" class="h-9 w-9 rounded-full ring-1 ring-white/20">
          <div>
            <span class="block font-display text-sm font-bold tracking-[0.14em] text-white">OLYMPUS</span>
            <span class="block font-mono text-[10px] tracking-[0.25em] text-sky-400">PROJECT</span>
          </div>
        </a>
        <button
          type="button"
          @click="navbarOpen = false"
          class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-300 hover:text-white"
          aria-label="Tutup menu"
        >
          <iconify-icon icon="tabler:x" class="text-lg"></iconify-icon>
        </button>
      </div>

      <nav class="mt-6 flex flex-col gap-1.5">
        @foreach($navItems as $item)
          <a
            href="{{ $item['href'] }}"
            @click="handleNav($event, '{{ $item['href'] }}')"
            :class="activeSection === '{{ $item['href'] }}' ? 'bg-sky-400/10 text-sky-200 border-sky-400/30' : 'border-transparent text-slate-300 hover:bg-white/[0.06] hover:text-white'"
            class="flex items-center justify-between rounded-xl border px-4 py-3 text-sm font-medium transition"
          >
            <span>{{ $item['label'] }}</span>
            <iconify-icon icon="tabler:chevron-right" class="text-slate-500"></iconify-icon>
          </a>
        @endforeach
      </nav>
    </div>

    <div class="space-y-3 border-t border-white/10 pt-5">
      <a
        href="{{ route('project') }}"
        class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.04] px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10"
      >
        <iconify-icon icon="tabler:layout-grid" class="text-sky-400"></iconify-icon>
        <span>Lihat Semua Project</span>
      </a>
      <a
        href="#contact"
        @click="handleNav($event, '#contact')"
        class="btn-shimmer flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-sky-400 to-indigo-500 px-4 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/25"
      >
        <span>Konsultasi Gratis</span>
        <iconify-icon icon="tabler:arrow-right"></iconify-icon>
      </a>
    </div>
  </div>
</header>
