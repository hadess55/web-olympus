<section id="faq" class="relative py-24 border-t border-white/[0.06] bg-[#060a15]/50 scroll-mt-24">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

      {{-- Left Intro Column --}}
      <div class="lg:col-span-5 lg:sticky lg:top-28">
        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-3.5 py-1 font-mono text-xs uppercase tracking-[0.2em] text-sky-300">
          <iconify-icon icon="tabler:help-hexagon" class="text-sm"></iconify-icon>
          Pusat Informasi
        </div>

        <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white leading-tight">
          Pertanyaan yang Sering Ditanyakan Klien Kami
        </h2>

        <p class="mt-4 text-base text-slate-400 leading-relaxed">
          Transparansi adalah fondasi kerja sama kami. Berikut jawaban atas hal-hal utama seputar estimasi waktu, teknologi, hingga dukungan purna jual.
        </p>

        <div class="mt-8 bento-card rounded-2xl p-5">
          <div class="relative z-10 flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-400/15 text-sky-300 ring-1 ring-sky-400/30">
              <iconify-icon icon="tabler:messages" class="text-xl"></iconify-icon>
            </div>
            <div>
              <h3 class="text-sm font-bold text-white">Punya skenario bisnis khusus?</h3>
              <p class="mt-1 text-xs text-slate-400 leading-relaxed">
                Tim teknis kami siap berdiskusi langsung untuk memberikan rekomendasi arsitektur terbaik.
              </p>
              <a href="#contact" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-sky-300 hover:text-sky-200">
                <span>Tanyakan langsung ke Tim Kami</span>
                <iconify-icon icon="tabler:arrow-right"></iconify-icon>
              </a>
            </div>
          </div>
        </div>
      </div>

      {{-- Right Accordion Column --}}
      <div class="lg:col-span-7 space-y-3.5" x-data="{ activeFaq: 0 }">
        @foreach($faqs as $i => $f)
          <div
            class="rounded-2xl border transition-all duration-300 overflow-hidden backdrop-blur-md"
            :class="activeFaq === {{ $i }}
              ? 'border-sky-400/40 bg-sky-400/[0.06] shadow-[0_12px_35px_-16px_rgba(56,189,248,0.28)]'
              : 'border-white/[0.08] bg-[#090f1f]/70 hover:border-white/15'"
          >
            <button
              type="button"
              class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left"
              @click="activeFaq = (activeFaq === {{ $i }} ? null : {{ $i }})"
              :aria-expanded="(activeFaq === {{ $i }}).toString()"
            >
              <div class="flex items-start gap-3.5">
                <span
                  class="mt-0.5 font-mono text-xs font-semibold px-2 py-0.5 rounded-md border transition-colors"
                  :class="activeFaq === {{ $i }} ? 'border-sky-400/40 bg-sky-400/15 text-sky-300' : 'border-white/10 bg-white/[0.03] text-slate-500'"
                >
                  {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}
                </span>
                <span class="text-base font-semibold text-white leading-snug">
                  {{ $f['q'] }}
                </span>
              </div>

              <span
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/[0.03] text-slate-300 transition-transform duration-300"
                :class="activeFaq === {{ $i }} ? 'rotate-180 border-sky-400/40 text-sky-300' : ''"
              >
                <iconify-icon icon="tabler:chevron-down" class="text-lg"></iconify-icon>
              </span>
            </button>

            <div
              x-cloak
              x-show="activeFaq === {{ $i }}"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 -translate-y-1"
              x-transition:enter-end="opacity-100 translate-y-0"
            >
              <div class="px-6 pb-6 pl-[3.75rem] text-sm sm:text-base text-slate-300/90 leading-relaxed">
                {{ $f['a'] }}
              </div>
            </div>
          </div>
        @endforeach
      </div>

    </div>
  </div>
</section>
