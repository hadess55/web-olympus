@php
    $chartBars = [
        ['label' => 'Jan', 'height' => 34, 'growth' => '+28%'],
        ['label' => 'Feb', 'height' => 46, 'growth' => '+41%'],
        ['label' => 'Mar', 'height' => 42, 'growth' => '+39%'],
        ['label' => 'Apr', 'height' => 62, 'growth' => '+67%'],
        ['label' => 'Mei', 'height' => 58, 'growth' => '+63%'],
        ['label' => 'Jun', 'height' => 76, 'growth' => '+94%'],
        ['label' => 'Jul', 'height' => 73, 'growth' => '+89%'],
        ['label' => 'Agu', 'height' => 91, 'growth' => '+126%'],
        ['label' => 'Sep', 'height' => 100, 'growth' => '+148% YoY'],
    ];
@endphp

<section id="home" class="relative overflow-hidden pt-6 pb-20 lg:pt-12 lg:pb-28 scroll-mt-28">
    {{-- Ambient Studio Lighting & Subtle Olympus Emblem --}}
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
        <div class="absolute top-8 left-1/4 h-[360px] w-[360px] rounded-full bg-sky-500/14 blur-[130px]"></div>
        <div class="absolute bottom-0 right-1/6 h-[420px] w-[420px] rounded-full bg-indigo-500/16 blur-[140px]"></div>
        <img src="{{ asset('default/Logo.png') }}" alt=""
            class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[760px] max-w-none opacity-[0.025] invert select-none">
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-12 lg:gap-10">

            {{-- LEFT COLUMN: Editorial Studio Pitch --}}
            <div class="lg:col-span-6 text-left" x-data="{
                words: ['Kokoh & Terukur', 'Cepat & Responsif', 'Siap Skala Bisnis'],
                wordIndex: 0,
                init() {
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    setInterval(() => {
                        this.wordIndex = (this.wordIndex + 1) % this.words.length;
                    }, 3400);
                }
            }">
                <div data-reveal="up" class="inline-flex items-center gap-3">
                    <span class="relative flex h-2.5 w-2.5">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                    </span>
                    <span class="font-mono text-xs font-semibold uppercase tracking-[0.22em] text-sky-300">
                        Olympus Digital Studio
                    </span>
                    <span class="hidden sm:inline-block h-px w-8 bg-white/15"></span>
                    <span class="hidden sm:inline font-mono text-[11px] text-slate-400">
                        Indonesia · Est. Software House
                    </span>
                </div>

                <h1 data-reveal="up" style="--reveal-delay: 80ms"
                    class="mt-6 font-display text-4xl sm:text-5xl xl:text-[3.5rem] font-bold leading-[1.08] tracking-[-0.03em] text-white">
                    Rekayasa Produk Digital yang
                    <span class="relative inline-grid overflow-hidden align-bottom">
                        <template x-for="(phrase, idx) in words" :key="idx">
                            <span x-show="wordIndex === idx" x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="translate-y-6 opacity-0 blur-xs"
                                x-transition:enter-end="translate-y-0 opacity-100 blur-none"
                                x-transition:leave="transition ease-in duration-300 absolute inset-0"
                                x-transition:leave-start="translate-y-0 opacity-100"
                                x-transition:leave-end="-translate-y-6 opacity-0"
                                class="col-start-1 row-start-1 bg-gradient-to-r from-sky-300 via-cyan-200 to-indigo-400 bg-clip-text text-transparent pb-1"
                                x-text="phrase"></span>
                        </template>
                        <noscript>
                            <span
                                class="bg-gradient-to-r from-sky-300 via-cyan-200 to-indigo-400 bg-clip-text text-transparent">Kokoh
                                &amp; Terukur</span>
                        </noscript>
                    </span>
                </h1>

                <p data-reveal="up" style="--reveal-delay: 160ms"
                    class="mt-6 text-base sm:text-lg text-slate-300/90 leading-relaxed max-w-xl">
                    Kami merancang dan membangun website korporat, sistem operasional kustom, serta aplikasi mobile
                    dengan presisi rekayasa modern—bukan sekadar template instan, melainkan aset digital yang siap
                    tumbuh bersama bisnis Anda.
                </p>

                {{-- Interactive Capability Pills --}}
                <div data-reveal="up" style="--reveal-delay: 220ms" class="mt-6 flex flex-wrap items-center gap-2">
                    @foreach (['Custom Web App', 'Company Profile', 'Mobile Flutter', 'REST API', 'Speed Score 99+'] as $chip)
                        <span
                            class="group inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.025] px-3 py-1.5 text-xs font-medium text-slate-300 transition duration-200 hover:-translate-y-0.5 hover:border-sky-400/40 hover:bg-sky-400/[0.08] hover:text-white cursor-default">
                            <span
                                class="h-1.5 w-1.5 rounded-full bg-sky-400/80 transition-transform duration-200 group-hover:scale-125"></span>
                            {{ $chip }}
                        </span>
                    @endforeach
                </div>

                {{-- Primary & Secondary CTAs with Magnetic Pull --}}
                <div data-reveal="up" style="--reveal-delay: 280ms" class="mt-9 flex flex-wrap items-center gap-4">
                    <a href="#contact" data-magnetic="0.22"
                        class="btn-shimmer group relative inline-flex items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-sky-400 via-cyan-400 to-indigo-500 px-7 py-4 text-sm sm:text-base font-bold text-slate-950 shadow-[0_0_35px_-6px_rgba(56,189,248,0.65)] transition-all duration-300 hover:shadow-[0_0_48px_-4px_rgba(56,189,248,0.88)]">
                        <span>Diskusikan Proyek Anda</span>
                        <iconify-icon icon="tabler:arrow-right"
                            class="text-lg transition-transform duration-200 group-hover:translate-x-1"></iconify-icon>
                    </a>

                    <a href="#portfolio" data-magnetic="0.18"
                        class="group inline-flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.04] px-6 py-4 text-sm sm:text-base font-semibold text-white backdrop-blur-md transition-all duration-200 hover:border-sky-400/45 hover:bg-white/[0.08]">
                        <iconify-icon icon="tabler:arrow-down-right"
                            class="text-sky-400 text-lg transition-transform duration-200 group-hover:translate-x-0.5 group-hover:translate-y-0.5"></iconify-icon>
                        <span>Jelajahi Studi Kasus</span>
                    </a>
                </div>

                {{-- Animated Count-Up Trust Metrics --}}
                <div data-reveal="up" style="--reveal-delay: 340ms"
                    class="mt-11 grid grid-cols-3 gap-4 border-t border-white/10 pt-7 max-w-lg">
                    <div>
                        <div class="font-display text-2xl sm:text-3xl font-bold text-white tabular-nums">
                            <span data-counter="98">98</span><span class="text-sky-400">%</span>
                        </div>
                        <p class="mt-1 text-xs sm:text-sm text-slate-400">Kepuasan Klien</p>
                    </div>
                    <div class="border-l border-white/10 pl-4">
                        <div class="font-display text-2xl sm:text-3xl font-bold text-white tabular-nums">
                            &lt;<span data-counter="1.2" data-decimals="1">1.2</span><span class="text-sky-400">s</span>
                        </div>
                        <p class="mt-1 text-xs sm:text-sm text-slate-400">Target Waktu Muat</p>
                    </div>
                    <div class="border-l border-white/10 pl-4">
                        <div class="font-display text-2xl sm:text-3xl font-bold text-white">
                            24<span class="text-sky-400">/</span>7
                        </div>
                        <p class="mt-1 text-xs sm:text-sm text-slate-400">Garansi &amp; Support</p>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: Interactive 3D-Tilting Live Studio Workspace --}}
            <div data-reveal="scale" style="--reveal-delay: 140ms" class="lg:col-span-6 relative"
                x-data="{
                    tabs: ['web', 'mobile', 'system'],
                    activeTab: 'web',
                    paused: false,
                    activeBar: 8,
                    bars: @js($chartBars),
                    mobileNotif: false,
                    pingRunning: false,
                    pingLatency: '14ms',
                    init() {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                        setInterval(() => {
                            if (!this.paused) {
                                const next = (this.tabs.indexOf(this.activeTab) + 1) % this.tabs.length;
                                this.activeTab = this.tabs[next];
                            }
                        }, 5200);
                    },
                    triggerPing() {
                        if (this.pingRunning) return;
                        this.pingRunning = true;
                        setTimeout(() => {
                            this.pingLatency = (Math.floor(Math.random() * 7) + 11) + 'ms';
                            this.pingRunning = false;
                        }, 420);
                    }
                }" @mouseenter="paused = true" @mouseleave="paused = false">
                {{-- Outer Ambient Rim --}}
                <div
                    class="pointer-events-none absolute -inset-4 rounded-[2rem] bg-gradient-to-tr from-sky-500/20 via-indigo-500/12 to-cyan-500/20 blur-2xl">
                </div>

                {{-- 3D Tilt Interactive Window --}}
                <div data-tilt="4.5" class="glass-panel relative rounded-3xl p-4 sm:p-6 overflow-hidden">
                    {{-- Window Header Bar --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-500/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                            <span
                                class="ml-2 inline-flex items-center gap-1.5 rounded-md border border-white/10 bg-black/45 px-2.5 py-1 font-mono text-[11px] text-slate-400">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                                olympus://studio-live
                            </span>
                        </div>

                        {{-- Interactive Mode Switcher --}}
                        <div class="flex items-center gap-1 rounded-xl border border-white/10 bg-black/45 p-1">
                            <button type="button" @click="activeTab = 'web'; paused = true"
                                :class="activeTab === 'web' ? 'bg-sky-400/20 text-sky-200 border-sky-400/40 shadow-sm' :
                                    'text-slate-400 border-transparent hover:text-white'"
                                class="rounded-lg border px-2.5 py-1 font-mono text-[11px] font-medium transition cursor-pointer">
                                Web App
                            </button>
                            <button type="button" @click="activeTab = 'mobile'; paused = true"
                                :class="activeTab === 'mobile' ? 'bg-sky-400/20 text-sky-200 border-sky-400/40 shadow-sm' :
                                    'text-slate-400 border-transparent hover:text-white'"
                                class="rounded-lg border px-2.5 py-1 font-mono text-[11px] font-medium transition cursor-pointer">
                                Mobile
                            </button>
                            <button type="button" @click="activeTab = 'system'; paused = true"
                                :class="activeTab === 'system' ? 'bg-sky-400/20 text-sky-200 border-sky-400/40 shadow-sm' :
                                    'text-slate-400 border-transparent hover:text-white'"
                                class="rounded-lg border px-2.5 py-1 font-mono text-[11px] font-medium transition cursor-pointer">
                                Architecture
                            </button>
                        </div>
                    </div>

                    {{-- Interactive Viewport Content --}}
                    <div
                        class="mt-5 relative min-h-[315px] sm:min-h-[335px] rounded-2xl border border-white/[0.07] bg-[#050914]/90 p-5 olympus-dots flex flex-col justify-between">

                        {{-- TAB 1: Interactive Web App Analytics --}}
                        <div x-show="activeTab === 'web'" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" class="space-y-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400/20 to-indigo-500/20 ring-1 ring-sky-400/30">
                                        <img src="{{ asset('default/logo2.png') }}" alt="Olympus"
                                            class="h-8 w-8 rounded-full object-contain">
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white">Enterprise Web Platform</div>
                                        <div class="font-mono text-xs text-emerald-400 flex items-center gap-1.5">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                            Production · SSL Active · Edge Cached
                                        </div>
                                    </div>
                                </div>
                                <span
                                    class="rounded-full border border-sky-400/30 bg-sky-400/10 px-3 py-1 font-mono text-xs text-sky-300">
                                    Laravel 13
                                </span>
                            </div>

                            {{-- Performance Gauges --}}
                            <div class="grid grid-cols-3 gap-3">
                                <div
                                    class="rounded-xl border border-white/[0.07] bg-white/[0.03] p-3.5 text-center transition hover:border-emerald-400/35">
                                    <div class="font-display text-2xl font-bold text-emerald-400 tabular-nums"
                                        data-counter="99">99</div>
                                    <div class="mt-1 font-mono text-[11px] text-slate-400">Performance</div>
                                </div>
                                <div
                                    class="rounded-xl border border-white/[0.07] bg-white/[0.03] p-3.5 text-center transition hover:border-sky-400/35">
                                    <div class="font-display text-2xl font-bold text-sky-400 tabular-nums"
                                        data-counter="100">100</div>
                                    <div class="mt-1 font-mono text-[11px] text-slate-400">SEO Technical</div>
                                </div>
                                <div
                                    class="rounded-xl border border-white/[0.07] bg-white/[0.03] p-3.5 text-center transition hover:border-indigo-400/35">
                                    <div class="font-display text-2xl font-bold text-indigo-400">A+</div>
                                    <div class="mt-1 font-mono text-[11px] text-slate-400">Security Grade</div>
                                </div>
                            </div>

                            {{-- Interactive Hoverable Growth Bars --}}
                            <div class="rounded-xl border border-white/[0.07] bg-white/[0.02] p-4 space-y-3">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-300">grafik pertumbuhan</span>
                                    <span
                                        class="rounded-md bg-emerald-500/15 border border-emerald-400/25 px-2 py-0.5 font-mono text-emerald-300 font-semibold transition-all"
                                        x-text="bars[activeBar].label + ' · ' + bars[activeBar].growth">+148%
                                        YoY</span>
                                </div>
                                <div class="flex items-end gap-2 h-20 pt-2">
                                    <template x-for="(bar, idx) in bars" :key="idx">
                                        <button type="button" @mouseenter="activeBar = idx" @focus="activeBar = idx"
                                            @click="activeBar = idx" :aria-label="bar.label + ' ' + bar.growth"
                                            :style="'height: ' + bar.height + '%'"
                                            :class="activeBar === idx ?
                                                'from-sky-400 via-cyan-300 to-white shadow-[0_0_18px_rgba(56,189,248,0.65)] scale-y-105' :
                                                'from-sky-500/20 via-sky-400/45 to-cyan-300/75 opacity-75 hover:opacity-100'"
                                            class="flex-1 origin-bottom rounded-t-md bg-gradient-to-t transition-all duration-300 cursor-pointer focus:outline-none"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 2: Interactive Mobile App Preview --}}
                        <div x-cloak x-show="activeTab === 'mobile'"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-500/20 ring-1 ring-indigo-400/30 text-indigo-300">
                                        <iconify-icon icon="tabler:device-mobile-check"
                                            class="text-2xl"></iconify-icon>
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-white">Cross-Platform Mobile Suite</div>
                                        <div class="font-mono text-xs text-sky-300">Android · iOS · Responsive PWA
                                        </div>
                                    </div>
                                </div>
                                <button type="button" @click="mobileNotif = !mobileNotif"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-sky-400/35 bg-sky-400/15 px-3 py-1.5 font-mono text-[11px] font-semibold text-sky-200 transition hover:bg-sky-400 hover:text-slate-950 cursor-pointer">
                                    <iconify-icon icon="tabler:bell-bolt" class="text-sm"></iconify-icon>
                                    <span x-text="mobileNotif ? 'Reset Demo' : 'Uji Notifikasi'"></span>
                                </button>
                            </div>

                            {{-- Simulated Live Mobile Notification Toast --}}
                            <div x-show="mobileNotif" x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                class="flex items-center justify-between rounded-xl border border-emerald-400/35 bg-emerald-500/10 px-4 py-2.5 text-xs">
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-400/20 text-emerald-300">
                                        <iconify-icon icon="tabler:check" class="text-base"></iconify-icon>
                                    </span>
                                    <div>
                                        <div class="font-semibold text-white">Transaksi #INV-2049 Berhasil</div>
                                        <div class="text-[11px] text-emerald-300">Sinkronisasi webhook realtime · 0.18s
                                        </div>
                                    </div>
                                </div>
                                <span class="font-mono text-[10px] text-slate-400">Baru saja</span>
                            </div>

                            <div class="grid grid-cols-2 gap-3.5">
                                <div
                                    class="rounded-xl border border-white/[0.08] bg-white/[0.03] p-4 transition hover:border-sky-400/35">
                                    <iconify-icon icon="tabler:fingerprint"
                                        class="text-2xl text-sky-400"></iconify-icon>
                                    <div class="mt-2 text-sm font-semibold text-white">Autentikasi Biometrik</div>
                                    <p class="mt-1 text-xs text-slate-400">Token terenkripsi, OTP WhatsApp/Email, &amp;
                                        sesi aman.</p>
                                </div>
                                <div
                                    class="rounded-xl border border-white/[0.08] bg-white/[0.03] p-4 transition hover:border-indigo-400/35">
                                    <iconify-icon icon="tabler:bolt" class="text-2xl text-indigo-400"></iconify-icon>
                                    <div class="mt-2 text-sm font-semibold text-white">60 FPS Responsif</div>
                                    <p class="mt-1 text-xs text-slate-400">Transisi layar mulus dengan manajemen state
                                        modern.</p>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 3: Interactive Architecture & Live Ping --}}
                        <div x-cloak x-show="activeTab === 'system'"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs text-sky-300">// Clean &amp; Maintainable Stack</span>
                                <button type="button" @click="triggerPing()"
                                    class="inline-flex items-center gap-1.5 rounded-md bg-emerald-500/15 px-2.5 py-1 font-mono text-[11px] text-emerald-300 border border-emerald-400/30 transition hover:bg-emerald-400 hover:text-slate-950 cursor-pointer">
                                    <iconify-icon icon="tabler:activity-heartbeat" class="text-sm"></iconify-icon>
                                    <span x-text="pingRunning ? 'Checking...' : 'Ping Server · ' + pingLatency"></span>
                                </button>
                            </div>

                            <div
                                class="rounded-xl border border-white/10 bg-[#02050b] p-4 font-mono text-xs leading-relaxed text-slate-300 overflow-x-auto">
                                <div><span class="text-purple-400">final class</span> <span
                                        class="text-sky-300">OlympusDelivery</span></div>
                                <div>{</div>
                                <div class="pl-4"><span class="text-slate-500">// Standar pengerjaan di setiap
                                        proyek klien</span></div>
                                <div class="pl-4"><span class="text-indigo-300">architecture</span>: <span
                                        class="text-emerald-300">'Laravel 13 + Filament v5'</span>,</div>
                                <div class="pl-4"><span class="text-indigo-300">interface</span>: <span
                                        class="text-emerald-300">'Tailwind v4 + Interactive Motion'</span>,</div>
                                <div class="pl-4"><span class="text-indigo-300">security</span>: <span
                                        class="text-emerald-300">'CSRF + Validation + SSL'</span>,</div>
                                <div class="pl-4 flex items-center gap-1">
                                    <span class="text-indigo-300">status</span>: <span class="text-sky-300">'200 OK —
                                        Ready'</span>
                                    <span class="inline-block h-3.5 w-1.5 bg-sky-400 animate-pulse ml-1"></span>
                                </div>
                                <div>}</div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div
                                    class="rounded-lg border border-white/[0.07] bg-white/[0.03] px-3.5 py-2.5 flex items-center gap-2 text-slate-300">
                                    <iconify-icon icon="tabler:shield-lock"
                                        class="text-emerald-400 text-base"></iconify-icon>
                                    <span>Data Bisnis Terlindungi</span>
                                </div>
                                <div
                                    class="rounded-lg border border-white/[0.07] bg-white/[0.03] px-3.5 py-2.5 flex items-center gap-2 text-slate-300">
                                    <iconify-icon icon="tabler:layout-dashboard"
                                        class="text-sky-400 text-base"></iconify-icon>
                                    <span>Panel Admin Intuitif</span>
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Status Strip Inside HUD --}}
                        <div
                            class="mt-5 flex items-center justify-between border-t border-white/[0.07] pt-3.5 text-[11px] font-mono text-slate-400">
                            <span class="flex items-center gap-1.5">
                                <iconify-icon icon="tabler:cpu" class="text-sky-400 text-sm"></iconify-icon>
                                OLYMPUS CORE v2.0
                            </span>
                            <span class="flex items-center gap-1.5 text-slate-300">
                                <span class="h-1.5 w-1.5 rounded-full"
                                    :class="paused ? 'bg-amber-400' : 'bg-emerald-400'"></span>
                                <span x-text="paused ? 'INTERACTIVE MODE' : 'AUTO PREVIEW'"></span>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Floating Glass Badge (Bottom-Left) --}}
                <div
                    class="animate-float-slow hidden sm:flex items-center gap-3 rounded-2xl border border-white/15 bg-[#0b1224]/92 px-4 py-3 backdrop-blur-xl shadow-2xl absolute -bottom-5 -left-5 z-20">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-400/15 text-emerald-400 ring-1 ring-emerald-400/30">
                        <iconify-icon icon="tabler:trending-up" class="text-xl"></iconify-icon>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white">Desain Berorientasi Konversi</div>
                        <div class="text-[11px] text-slate-400">Interaktif, cepat &amp; berkarakter</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
