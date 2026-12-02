@php
  $navLinks = [
    ['label' => 'Beranda',    'href' => route('home') . '#home'],
    ['label' => 'Layanan',    'href' => route('home') . '#services'],
    ['label' => 'Alur Kerja', 'href' => route('home') . '#workflow'],
    ['label' => 'Portofolio', 'href' => route('project')],
    ['label' => 'FAQ',        'href' => route('home') . '#faq'],
    ['label' => 'Kontak',     'href' => route('home') . '#contact'],
  ];

  $serviceHighlights = [
    'Custom Web Application',
    'Company Profile & Landing Page',
    'Mobile App (Flutter & PWA)',
    'REST API & System Integration',
    'UI/UX Architecture & Redesign',
  ];

  $phone    = $phone ?? '+62 8594 7582 570';
  $whatsapp = $whatsapp ?? '6285947582570';
  $email    = $email ?? 'olympusproject5@gmail.com';
  $year     = now()->year;
@endphp

<footer class="relative mt-12 border-t border-white/[0.08] bg-[#03060d]">
  {{-- Subtle top glow line --}}
  <div class="pointer-events-none absolute inset-x-0 -top-px h-px bg-gradient-to-r from-transparent via-sky-400/50 to-transparent"></div>

  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-16 pb-12">
    {{-- Pre-Footer High-Trust CTA Banner --}}
    <div data-reveal="scale" class="bento-card rounded-3xl p-8 sm:p-10 lg:p-12 mb-16">
      <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-sky-500/15 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-indigo-500/15 blur-3xl"></div>

      <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-[0.2em] text-sky-300">
            <span class="relative flex h-2 w-2">
              <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
            </span>
            <span>Slot Proyek Baru Tersedia</span>
          </div>
          <h2 class="mt-4 font-display text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-white">
            Bangun Fondasi Digital yang Kokoh &amp; Meyakinkan Bersama Olympus Project
          </h2>
          <p class="mt-3 text-slate-400 text-base leading-relaxed">
            Diskusikan kebutuhan website bisnis, sistem informasi, atau aplikasi mobile Anda bersama tim engineering kami — gratis konsultasi &amp; estimasi terukur.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-3.5 shrink-0">
          <a
            href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Halo Tim Olympus Project, saya ingin berkonsultasi mengenai pembuatan website/aplikasi.') }}"
            target="_blank"
            rel="noopener"
            data-magnetic="0.2"
            class="btn-shimmer inline-flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-sky-400 via-cyan-400 to-indigo-500 px-6 py-3.5 text-sm font-bold text-slate-950 shadow-[0_0_30px_-5px_rgba(56,189,248,0.55)] transition hover:shadow-[0_0_40px_-4px_rgba(56,189,248,0.8)]"
          >
            <iconify-icon icon="tabler:brand-whatsapp" class="text-lg"></iconify-icon>
            <span>Konsultasi via WhatsApp</span>
          </a>
          <a
            href="{{ route('project') }}"
            data-magnetic="0.16"
            class="group inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/[0.04] px-6 py-3.5 text-sm font-semibold text-white transition hover:border-sky-400/40 hover:bg-white/10"
          >
            <span>Lihat Karya Kami</span>
            <iconify-icon icon="tabler:arrow-right" class="text-base text-sky-400 transition-transform duration-200 group-hover:translate-x-1"></iconify-icon>
          </a>
        </div>
      </div>
    </div>

    {{-- Main Footer Columns --}}
    <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12 pb-12 border-b border-white/[0.07]">
      {{-- Brand Column --}}
      <div class="lg:col-span-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3.5 group">
          <div class="flex h-12 w-12 items-center justify-center rounded-full bg-black ring-1 ring-white/20 transition group-hover:scale-105 group-hover:ring-sky-400/50">
            <img src="{{ asset('default/logo2.png') }}" alt="Olympus Project" class="h-11 w-11 rounded-full object-contain">
          </div>
          <div>
            <span class="block font-display text-lg font-bold tracking-[0.14em] text-white">OLYMPUS</span>
            <span class="block font-mono text-[10px] tracking-[0.28em] text-sky-400">PROJECT STUDIO</span>
          </div>
        </a>

        <p class="mt-5 text-sm text-slate-400 leading-relaxed max-w-sm">
          Software studio yang berfokus pada pengembangan website modern, aplikasi bisnis berskala produksi, dan desain antarmuka berkonversi tinggi dengan standar rekayasa terbaik.
        </p>

        <div class="mt-6 flex items-center gap-3">
          <a
            href="https://www.instagram.com/olympusproject5"
            target="_blank"
            rel="noopener"
            aria-label="Instagram Olympus Project"
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-slate-300 transition hover:-translate-y-0.5 hover:border-sky-400/40 hover:bg-sky-400/10 hover:text-sky-300"
          >
            <iconify-icon icon="tabler:brand-instagram" class="text-xl"></iconify-icon>
          </a>
          <a
            href="https://wa.me/{{ $whatsapp }}"
            target="_blank"
            rel="noopener"
            aria-label="WhatsApp Olympus Project"
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-slate-300 transition hover:-translate-y-0.5 hover:border-emerald-400/40 hover:bg-emerald-400/10 hover:text-emerald-300"
          >
            <iconify-icon icon="tabler:brand-whatsapp" class="text-xl"></iconify-icon>
          </a>
          <a
            href="mailto:{{ $email }}"
            aria-label="Email Olympus Project"
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-slate-300 transition hover:-translate-y-0.5 hover:border-indigo-400/40 hover:bg-indigo-400/10 hover:text-indigo-300"
          >
            <iconify-icon icon="tabler:mail" class="text-xl"></iconify-icon>
          </a>
        </div>
      </div>

      {{-- Navigation --}}
      <div class="lg:col-span-2">
        <h3 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-slate-300">Navigasi</h3>
        <ul class="mt-4 space-y-2.5">
          @foreach($navLinks as $item)
            <li>
              <a href="{{ $item['href'] }}" class="inline-block text-sm text-slate-400 transition hover:translate-x-1 hover:text-sky-300">
                {{ $item['label'] }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>

      {{-- Services --}}
      <div class="lg:col-span-3">
        <h3 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-slate-300">Fokus Layanan</h3>
        <ul class="mt-4 space-y-2.5">
          @foreach($serviceHighlights as $srv)
            <li class="flex items-center gap-2 text-sm text-slate-400">
              <span class="h-1 w-1 rounded-full bg-sky-400/70"></span>
              <span>{{ $srv }}</span>
            </li>
          @endforeach
        </ul>
      </div>

      {{-- Direct Contact --}}
      <div class="lg:col-span-3">
        <h3 class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-slate-300">Hubungi Kami</h3>
        <ul class="mt-4 space-y-3.5 text-sm">
          <li>
            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="group flex items-start gap-3 text-slate-400 hover:text-white transition">
              <iconify-icon icon="tabler:phone-call" class="mt-0.5 text-lg text-sky-400 shrink-0"></iconify-icon>
              <span>{{ $phone }}</span>
            </a>
          </li>
          <li>
            <a href="mailto:{{ $email }}" class="group flex items-start gap-3 text-slate-400 hover:text-white transition">
              <iconify-icon icon="tabler:mail" class="mt-0.5 text-lg text-sky-400 shrink-0"></iconify-icon>
              <span class="break-all">{{ $email }}</span>
            </a>
          </li>
          <li class="flex items-start gap-3 text-slate-400">
            <iconify-icon icon="tabler:clock-hour-4" class="mt-0.5 text-lg text-sky-400 shrink-0"></iconify-icon>
            <span>Senin – Sabtu · Respon Cepat &lt; 2 Jam</span>
          </li>
        </ul>
      </div>
    </div>

    {{-- Bottom Copyright --}}
    <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="text-xs text-slate-500 text-center sm:text-left">
        &copy; {{ $year }} <span class="text-slate-300 font-medium">Olympus Project</span>. Seluruh hak cipta dilindungi.
      </p>

      <a
        href="#top"
        class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.03] px-4 py-1.5 text-xs font-medium text-slate-300 transition hover:border-sky-400/40 hover:text-white"
      >
        <iconify-icon icon="tabler:arrow-up" class="text-sky-400"></iconify-icon>
        <span>Kembali ke atas</span>
      </a>
    </div>
  </div>
</footer>
