@props([
    'title' => null,
    'description' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  @php
    $pageTitle = !empty($title)
      ? $title . ' — Olympus Project'
      : 'Olympus Project — Software Studio & Digital Product Agency';
    $pageDescription = $description
      ?? 'Olympus Project adalah partner pengembangan website bisnis, aplikasi web kustom, dan aplikasi mobile dengan arsitektur modern, performa tinggi, dan desain berkelas.';
  @endphp

  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $pageDescription }}">
  <meta property="og:title" content="{{ $pageTitle }}">
  <meta property="og:description" content="{{ $pageDescription }}">
  <meta property="og:type" content="website">
  <meta name="theme-color" content="#04070f">

  {{-- Favicon --}}
  <link rel="icon" href="{{ asset('favicon/favicon.ico') }}" sizes="any">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon/favicon-16x16.png') }}">
  <link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}">

  {{-- Typography: Plus Jakarta Sans, Space Grotesk, JetBrains Mono --}}
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:500,600,700|jetbrains-mono:400,500,600&display=swap" rel="stylesheet" />

  {{-- Swiper & Iconify --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script defer src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>

  <script>
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.documentElement.classList.add('js-motion');
    }
  </script>

  {{-- Vite Assets (Tailwind CSS v4 + Alpine.js) --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body id="top" class="relative min-h-screen bg-[#04070f] text-slate-200 antialiased overflow-x-hidden">
  {{-- Top Scroll Progress Laser Line --}}
  <div
    id="scroll-progress"
    aria-hidden="true"
    class="pointer-events-none fixed inset-x-0 top-0 z-[70] h-[2px] origin-left scale-x-0 bg-gradient-to-r from-sky-400 via-cyan-300 to-indigo-500 shadow-[0_0_12px_rgba(56,189,248,0.8)]"
  ></div>

  {{-- Ambient Background Layer + Tactile Grain + Interactive Cursor Glow --}}
  <div class="pointer-events-none fixed inset-0 -z-20 overflow-hidden" aria-hidden="true">
    <div class="absolute inset-0 olympus-grid opacity-55"></div>
    <div class="absolute inset-0 olympus-noise opacity-[0.028]"></div>
    <div
      id="ambient-cursor-glow"
      class="hidden lg:block absolute -left-48 -top-48 h-96 w-96 rounded-full bg-sky-400/[0.07] blur-[110px] will-change-transform"
    ></div>
    <div class="absolute -top-48 left-1/2 -translate-x-1/2 h-[480px] w-[920px] rounded-full bg-sky-500/10 blur-[150px]"></div>
    <div class="absolute top-[28%] -right-40 h-[420px] w-[420px] rounded-full bg-indigo-500/10 blur-[150px]"></div>
    <div class="absolute bottom-0 -left-40 h-[380px] w-[480px] rounded-full bg-cyan-500/8 blur-[140px]"></div>
  </div>

  <x-navbar />

  <main class="relative z-10 pt-24 lg:pt-28">
    {{ $slot }}
  </main>

  <x-footer />

  {{-- Floating Quick Action Dock (Appears on Scroll) --}}
  <div
    x-data="{ visible: false }"
    x-init="
      const check = () => { visible = window.scrollY > 420 };
      check();
      window.addEventListener('scroll', check, { passive: true });
    "
    x-cloak
    x-show="visible"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
    x-transition:leave-end="opacity-0 translate-y-4 scale-95"
    class="fixed bottom-5 right-5 z-40 flex items-center gap-2 rounded-full border border-white/15 bg-[#070c18]/90 p-1.5 backdrop-blur-xl shadow-[0_16px_40px_-10px_rgba(0,0,0,0.85)]"
  >
    <a
      href="https://wa.me/6285947582570?text={{ urlencode('Halo Tim Olympus Project, saya ingin berkonsultasi mengenai pembuatan website/aplikasi.') }}"
      target="_blank"
      rel="noopener"
      class="group inline-flex items-center gap-2 rounded-full bg-emerald-500/15 border border-emerald-400/30 px-3.5 py-2 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-400 hover:text-slate-950"
    >
      <span class="relative flex h-2 w-2">
        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400 group-hover:bg-slate-950"></span>
      </span>
      <iconify-icon icon="tabler:brand-whatsapp" class="text-base"></iconify-icon>
      <span class="hidden sm:inline">Diskusi Cepat</span>
    </a>

    <button
      type="button"
      @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
      aria-label="Kembali ke atas"
      class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-slate-300 transition hover:border-sky-400/50 hover:text-sky-300 cursor-pointer"
    >
      <iconify-icon icon="tabler:arrow-up" class="text-base"></iconify-icon>
    </button>
  </div>

  @stack('scripts')
</body>
</html>
