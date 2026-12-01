<section id="home" class="relative overflow-hidden pt-6 pb-20 lg:pt-12 lg:pb-28 scroll-mt-28">
  {{-- Ambient Cyber Glows & Subtle Olympus Temple Watermark --}}
  <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
    <div class="absolute top-8 left-1/4 h-[360px] w-[360px] rounded-full bg-sky-500/15 blur-[130px]"></div>
    <div class="absolute bottom-0 right-1/6 h-[420px] w-[420px] rounded-full bg-indigo-500/18 blur-[140px]"></div>
    <img
      src="{{ asset('default/Logo.png') }}"
      alt=""
      class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[780px] max-w-none opacity-[0.03] invert select-none"
    >
  </div>

  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-12 lg:gap-10">

      {{-- LEFT COLUMN: High-Conviction Agency Pitch --}}
      <div class="lg:col-span-6 text-left">
        <div class="inline-flex items-center gap-2.5 rounded-full border border-sky-400/25 bg-sky-400/[0.08] px-4 py-1.5 backdrop-blur-md">
          <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-sky-400 opacity-75"></span>
            <span class="relative inline-flex h-2 w-2 rounded-full bg-sky-400"></span>
          </span>
          <span class="font-mono text-xs font-medium uppercase tracking-[0.18em] text-sky-300">
            Olympus Digital Studio
          </span>
        </div>

        <h1 class="mt-6 font-display text-4xl sm:text-5xl xl:text-[3.55rem] font-bold leading-[1.08] tracking-[-0.03em] text-white">
          Wujudkan Produk Digital yang
          <span class="bg-gradient-to-r from-sky-300 via-cyan-200 to-indigo-400 bg-clip-text text-transparent">
            Kokoh, Cepat &amp; Berkelas
          </span>
        </h1>

        <p class="mt-6 text-base sm:text-lg text-slate-300/90 leading-relaxed max-w-xl">
          Kami merancang dan membangun website korporat, sistem informasi kustom, serta aplikasi mobile dengan standar arsitektur modern—agar bisnis Anda tampil lebih kredibel dan menghasilkan konversi nyata.
        </p>

        {{-- Capability Pills --}}
        <div class="mt-6 flex flex-wrap items-center gap-2">
          @foreach (['Custom Web App', 'Company Profile', 'Mobile Flutter', 'REST API', 'SEO & Speed 99+'] as $chip)
            <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.03] px-3 py-1.5 text-xs font-medium text-slate-300">
              <iconify-icon icon="tabler:circle-check-filled" class="text-sky-400 text-sm"></iconify-icon>
              {{ $chip }}
            </span>
          @endforeach
        </div>

        {{-- Primary & Secondary CTAs --}}
        <div class="mt-9 flex flex-wrap items-center gap-4">
          <a
            href="#contact"
            class="group relative inline-flex items-center justify-center gap-2.5 rounded-xl bg-gradient-to-r from-sky-400 via-cyan-400 to-indigo-500 px-7 py-4 text-sm sm:text-base font-bold text-slate-950 shadow-[0_0_35px_-6px_rgba(56,189,248,0.65)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-[0_0_45px_-4px_rgba(56,189,248,0.85)]"
          >
            <span>Konsultasi Project Gratis</span>
            <iconify-icon icon="tabler:arrow-right" class="text-lg transition-transform duration-200 group-hover:translate-x-1"></iconify-icon>
          </a>

          <a
            href="#portfolio"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.04] px-6 py-4 text-sm sm:text-base font-semibold text-white backdrop-blur-md transition-all duration-200 hover:border-sky-400/40 hover:bg-white/[0.08]"
          >
            <iconify-icon icon="tabler:sparkles" class="text-sky-400 text-lg"></iconify-icon>
            <span>Lihat Portofolio</span>
          </a>
        </div>

        {{-- Trust Metrics Strip --}}
        <div class="mt-11 grid grid-cols-3 gap-4 border-t border-white/10 pt-7 max-w-lg">
          <div>
            <div class="font-display text-2xl sm:text-3xl font-bold text-white">98<span class="text-sky-400">%</span></div>
            <p class="mt-1 text-xs sm:text-sm text-slate-400">Kepuasan Klien</p>
          </div>
          <div class="border-l border-white/10 pl-4">
            <div class="font-display text-2xl sm:text-3xl font-bold text-white">&lt;1.2<span class="text-sky-400">s</span></div>
            <p class="mt-1 text-xs sm:text-sm text-slate-400">Target Load Cepat</p>
          </div>
          <div class="border-l border-white/10 pl-4">
            <div class="font-display text-2xl sm:text-3xl font-bold text-white">24/7</div>
            <p class="mt-1 text-xs sm:text-sm text-slate-400">Garansi &amp; Support</p>
          </div>
        </div>
      </div>

      {{-- RIGHT COLUMN: Interactive 3D-Style Studio HUD Showcase (Meshy / 3D AI Studio Vibe) --}}
      <div
        class="lg:col-span-6 relative"
        x-data="{ activeTab: 'web' }"
      >
        {{-- Outer Glow Backdrop --}}
        <div class="pointer-events-none absolute -inset-4 rounded-[2rem] bg-gradient-to-tr from-sky-500/20 via-indigo-500/15 to-purple-500/20 blur-2xl"></div>

        {{-- Main Frosted Glass Studio Window --}}
        <div class="glass-panel relative rounded-3xl p-4 sm:p-6 overflow-hidden">
          {{-- Window Header Bar --}}
          <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
            <div class="flex items-center gap-2">
              <span class="h-3 w-3 rounded-full bg-rose-500/80"></span>
              <span class="h-3 w-3 rounded-full bg-amber-400/80"></span>
              <span class="h-3 w-3 rounded-full bg-emerald-400/80"></span>
              <span class="ml-2 rounded-md border border-white/10 bg-black/40 px-2.5 py-1 font-mono text-[11px] text-slate-400">
                olympus-engine://production
              </span>
            </div>

            {{-- Interactive Mode Tabs --}}
            <div class="flex items-center gap-1 rounded-xl border border-white/10 bg-black/40 p-1">
              <button
                type="button"
                @click="activeTab = 'web'"
                :class="activeTab === 'web' ? 'bg-sky-400/20 text-sky-300 border-sky-400/40' : 'text-slate-400 border-transparent hover:text-white'"
                class="rounded-lg border px-2.5 py-1 font-mono text-[11px] font-medium transition"
              >
                Web App
              </button>
              <button
                type="button"
                @click="activeTab = 'mobile'"
                :class="activeTab === 'mobile' ? 'bg-sky-400/20 text-sky-300 border-sky-400/40' : 'text-slate-400 border-transparent hover:text-white'"
                class="rounded-lg border px-2.5 py-1 font-mono text-[11px] font-medium transition"
              >
                Mobile
              </button>
              <button
                type="button"
                @click="activeTab = 'system'"
                :class="activeTab === 'system' ? 'bg-sky-400/20 text-sky-300 border-sky-400/40' : 'text-slate-400 border-transparent hover:text-white'"
                class="rounded-lg border px-2.5 py-1 font-mono text-[11px] font-medium transition"
              >
                Architecture
              </button>
            </div>
          </div>

          {{-- Interactive Viewport Content --}}
          <div class="mt-5 relative min-h-[300px] sm:min-h-[330px] rounded-2xl border border-white/[0.07] bg-[#050914]/90 p-5 olympus-dots flex flex-col justify-between">

            {{-- TAB 1: Web App Preview --}}
            <div x-show="activeTab === 'web'" x-transition.opacity.duration.250ms class="space-y-5">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400/20 to-indigo-500/20 ring-1 ring-sky-400/30">
                    <img src="{{ asset('default/logo2.png') }}" alt="Olympus" class="h-8 w-8 rounded-full object-contain">
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-white">Enterprise Web Platform</div>
                    <div class="font-mono text-xs text-emerald-400 flex items-center gap-1.5">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                      Deployed · SSL Active · CDN Global
                    </div>
                  </div>
                </div>
                <span class="rounded-full border border-sky-400/30 bg-sky-400/10 px-3 py-1 font-mono text-xs text-sky-300">
                  v13 Stack
                </span>
              </div>

              {{-- Performance & Conversion Gauges --}}
              <div class="grid grid-cols-3 gap-3">
                <div class="rounded-xl border border-white/[0.07] bg-white/[0.03] p-3.5 text-center">
                  <div class="font-display text-2xl font-bold text-emerald-400">99</div>
                  <div class="mt-1 font-mono text-[11px] text-slate-400">Performance</div>
                </div>
                <div class="rounded-xl border border-white/[0.07] bg-white/[0.03] p-3.5 text-center">
                  <div class="font-display text-2xl font-bold text-sky-400">100</div>
                  <div class="mt-1 font-mono text-[11px] text-slate-400">SEO Technical</div>
                </div>
                <div class="rounded-xl border border-white/[0.07] bg-white/[0.03] p-3.5 text-center">
                  <div class="font-display text-2xl font-bold text-indigo-400">A+</div>
                  <div class="mt-1 font-mono text-[11px] text-slate-400">Security Grade</div>
                </div>
              </div>

              {{-- Visual UI Mockup Bars --}}
              <div class="rounded-xl border border-white/[0.07] bg-white/[0.02] p-4 space-y-3">
                <div class="flex items-center justify-between text-xs">
                  <span class="font-medium text-slate-300">Pertumbuhan Trafik &amp; Konversi Klien</span>
                  <span class="font-mono text-emerald-400 font-semibold">+148% YoY</span>
                </div>
                <div class="flex items-end gap-2 h-20 pt-2">
                  @foreach ([35, 48, 42, 64, 58, 78, 74, 92, 100] as $barHeight)
                    <div class="flex-1 rounded-t-md bg-gradient-to-t from-sky-500/20 via-sky-400/50 to-cyan-300 transition-all duration-500" style="height: {{ $barHeight }}%"></div>
                  @endforeach
                </div>
              </div>
            </div>

            {{-- TAB 2: Mobile App Preview --}}
            <div x-cloak x-show="activeTab === 'mobile'" x-transition.opacity.duration.250ms class="space-y-5">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-500/20 ring-1 ring-indigo-400/30 text-indigo-300">
                    <iconify-icon icon="tabler:device-mobile-check" class="text-2xl"></iconify-icon>
                  </div>
                  <div>
                    <div class="text-sm font-semibold text-white">Cross-Platform Mobile Suite</div>
                    <div class="font-mono text-xs text-sky-300">Android · iOS · Responsive PWA</div>
                  </div>
                </div>
                <span class="rounded-full border border-indigo-400/30 bg-indigo-400/10 px-3 py-1 font-mono text-xs text-indigo-300">
                  60 FPS Smooth
                </span>
              </div>

              <div class="grid grid-cols-2 gap-3.5">
                <div class="rounded-xl border border-white/[0.08] bg-white/[0.03] p-4">
                  <iconify-icon icon="tabler:fingerprint" class="text-2xl text-sky-400"></iconify-icon>
                  <div class="mt-2 text-sm font-semibold text-white">Autentikasi Aman</div>
                  <p class="mt-1 text-xs text-slate-400">Token terenkripsi, OTP WhatsApp/Email, &amp; sesi stabil.</p>
                </div>
                <div class="rounded-xl border border-white/[0.08] bg-white/[0.03] p-4">
                  <iconify-icon icon="tabler:bell-ringing" class="text-2xl text-indigo-400"></iconify-icon>
                  <div class="mt-2 text-sm font-semibold text-white">Realtime Notifikasi</div>
                  <p class="mt-1 text-xs text-slate-400">Sinkronisasi data instan dengan backend API terpusat.</p>
                </div>
              </div>

              <div class="rounded-xl border border-sky-400/20 bg-sky-400/[0.06] px-4 py-3 flex items-center justify-between text-xs">
                <span class="text-slate-200">Satu basis kode efisien untuk multi-device</span>
                <span class="font-mono text-sky-300 font-semibold">Flutter &amp; PWA</span>
              </div>
            </div>

            {{-- TAB 3: Architecture Code Preview --}}
            <div x-cloak x-show="activeTab === 'system'" x-transition.opacity.duration.250ms class="space-y-4">
              <div class="flex items-center justify-between">
                <span class="font-mono text-xs text-sky-300">// Clean &amp; Maintainable Stack</span>
                <span class="rounded-md bg-emerald-500/15 px-2.5 py-0.5 font-mono text-[11px] text-emerald-300 border border-emerald-400/25">
                  Zero Downtime Ready
                </span>
              </div>

              <div class="rounded-xl border border-white/10 bg-[#02050b] p-4 font-mono text-xs leading-relaxed text-slate-300 overflow-x-auto">
                <div><span class="text-purple-400">final class</span> <span class="text-sky-300">OlympusDelivery</span></div>
                <div>{</div>
                <div class="pl-4"><span class="text-slate-500">// Standar pengerjaan di setiap proyek klien</span></div>
                <div class="pl-4"><span class="text-indigo-300">architecture</span>: <span class="text-emerald-300">'Laravel 13 + Filament v5'</span>,</div>
                <div class="pl-4"><span class="text-indigo-300">interface</span>: <span class="text-emerald-300">'Tailwind v4 + Modern Motion'</span>,</div>
                <div class="pl-4"><span class="text-indigo-300">security</span>: <span class="text-emerald-300">'CSRF + Validation + SSL'</span>,</div>
                <div class="pl-4"><span class="text-indigo-300">support</span>: <span class="text-emerald-300">'Full Handover &amp; Warranty'</span>,</div>
                <div>}</div>
              </div>

              <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="rounded-lg border border-white/[0.07] bg-white/[0.03] px-3.5 py-2.5 flex items-center gap-2 text-slate-300">
                  <iconify-icon icon="tabler:shield-lock" class="text-emerald-400 text-base"></iconify-icon>
                  <span>Data Bisnis Aman</span>
                </div>
                <div class="rounded-lg border border-white/[0.07] bg-white/[0.03] px-3.5 py-2.5 flex items-center gap-2 text-slate-300">
                  <iconify-icon icon="tabler:layout-dashboard" class="text-sky-400 text-base"></iconify-icon>
                  <span>CMS Mudah Dikelola</span>
                </div>
              </div>
            </div>

            {{-- Bottom Status Strip Inside HUD --}}
            <div class="mt-5 flex items-center justify-between border-t border-white/[0.07] pt-3.5 text-[11px] font-mono text-slate-400">
              <span class="flex items-center gap-1.5">
                <iconify-icon icon="tabler:cpu" class="text-sky-400 text-sm"></iconify-icon>
                ENGINE: OLYMPUS CORE
              </span>
              <span class="text-slate-300">READY FOR SCALE</span>
            </div>
          </div>
        </div>

        {{-- Floating Glass Badge (Bottom-Left) --}}
        <div class="animate-float-slow hidden sm:flex items-center gap-3 rounded-2xl border border-white/15 bg-[#0b1224]/90 px-4 py-3 backdrop-blur-xl shadow-2xl absolute -bottom-5 -left-5 z-20">
          <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-400/15 text-emerald-400 ring-1 ring-emerald-400/30">
            <iconify-icon icon="tabler:trending-up" class="text-xl"></iconify-icon>
          </div>
          <div>
            <div class="text-xs font-bold text-white">Desain Berorientasi Bisnis</div>
            <div class="text-[11px] text-slate-400">Meningkatkan kredibilitas brand</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
