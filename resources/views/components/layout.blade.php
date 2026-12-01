<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  @php
    $pageTitle = $title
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

  {{-- Vite Assets (Tailwind CSS v4 + Alpine.js) --}}
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body id="top" class="relative min-h-screen bg-[#04070f] text-slate-200 antialiased overflow-x-hidden">
  {{-- Ambient Background Layer --}}
  <div class="pointer-events-none fixed inset-0 -z-20 overflow-hidden" aria-hidden="true">
    <div class="absolute inset-0 olympus-grid opacity-60"></div>
    <div class="absolute -top-48 left-1/2 -translate-x-1/2 h-[480px] w-[920px] rounded-full bg-sky-500/10 blur-[150px]"></div>
    <div class="absolute top-[28%] -right-40 h-[420px] w-[420px] rounded-full bg-indigo-500/10 blur-[150px]"></div>
    <div class="absolute bottom-0 -left-40 h-[380px] w-[480px] rounded-full bg-cyan-500/8 blur-[140px]"></div>
  </div>

  <x-navbar />

  <main class="relative z-10 pt-24 lg:pt-28">
    {{ $slot }}
  </main>

  <x-footer />

  @stack('scripts')
</body>
</html>
