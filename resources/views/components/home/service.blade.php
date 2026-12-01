@php
  $bentoSpans = [
    0 => 'lg:col-span-7',
    1 => 'lg:col-span-5',
    2 => 'lg:col-span-4',
    3 => 'lg:col-span-4',
    4 => 'lg:col-span-4',
    5 => 'lg:col-span-12',
  ];

  $workflowSteps = [
    [
      'step' => '01',
      'icon' => 'tabler:radar-2',
      'title' => 'Discovery & Pemetaan Kebutuhan',
      'desc' => 'Kami mendalami tujuan bisnis, target audiens, serta alur operasional Anda untuk menyusun spesifikasi fitur yang tepat guna.',
    ],
    [
      'step' => '02',
      'icon' => 'tabler:layout-board-split',
      'title' => 'Arsitektur UI/UX & Desain Sistem',
      'desc' => 'Merancang antarmuka modern yang selaras dengan identitas brand Anda—intuitif di desktop maupun perangkat mobile.',
    ],
    [
      'step' => '03',
      'icon' => 'tabler:code-asterix',
      'title' => 'Pengembangan & Pengujian Ketat',
      'desc' => 'Penulisan kode bersih berstandar industri dengan progres transparan, optimasi query, dan uji keamanan menyeluruh.',
    ],
    [
      'step' => '04',
      'icon' => 'tabler:rocket',
      'title' => 'Peluncuran, Serah Terima & Support',
      'desc' => 'Deployment ke server produksi, panduan penggunaan panel admin, serta dukungan garansi pasca-rilis agar bisnis berjalan tenang.',
    ],
  ];
@endphp

{{-- ==================== BENTO SERVICES SECTION ==================== --}}
<section id="services" class="relative py-24 lg:py-28 scroll-mt-24">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    {{-- Section Header --}}
    <div class="max-w-3xl">
      <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-3.5 py-1 font-mono text-xs uppercase tracking-[0.2em] text-sky-300">
        <iconify-icon icon="tabler:layers-subtract" class="text-sm"></iconify-icon>
        Kapabilitas &amp; Layanan
      </div>
      <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-[2.65rem] font-bold tracking-tight text-white leading-[1.15]">
        Solusi Rekayasa Digital End-to-End untuk Pertumbuhan Bisnis
      </h2>
      <p class="mt-4 text-base sm:text-lg text-slate-400 leading-relaxed">
        Dari perancangan antarmuka hingga infrastruktur server, tim Olympus Project memastikan setiap produk dibangun dengan presisi tinggi.
      </p>
    </div>

    {{-- Asymmetric Bento Grid --}}
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
      @foreach($services as $index => $s)
        @php
          $spanClass = $bentoSpans[$index] ?? 'lg:col-span-4';
          $isFullRow = $spanClass === 'lg:col-span-12';
        @endphp

        <article class="bento-card group rounded-3xl p-6 sm:p-8 {{ $spanClass }} {{ $isFullRow ? 'md:col-span-2' : '' }}">
          <div class="relative z-10 flex h-full flex-col justify-between {{ $isFullRow ? 'lg:flex-row lg:items-center gap-8' : '' }}">
            <div class="{{ $isFullRow ? 'max-w-3xl' : '' }}">
              <div class="flex items-center justify-between gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-sky-400/25 bg-gradient-to-br from-sky-400/15 to-indigo-500/15 text-sky-300 shadow-[0_0_25px_-6px_rgba(56,189,248,0.4)] transition duration-300 group-hover:scale-105 group-hover:border-sky-400/50">
                  @if(!empty($s['icon']))
                    <iconify-icon icon="{{ $s['icon'] }}" class="text-2xl"></iconify-icon>
                  @endif
                </div>

                @if(!empty($s['badge']))
                  <span class="rounded-full border border-white/10 bg-white/[0.03] px-3 py-1 font-mono text-[11px] text-slate-400">
                    {{ $s['badge'] }}
                  </span>
                @endif
              </div>

              <h3 class="mt-6 font-display text-xl sm:text-2xl font-bold text-white group-hover:text-sky-200 transition-colors">
                {{ $s['title'] }}
              </h3>

              @if(!empty($s['desc']))
                <p class="mt-3 text-sm sm:text-base leading-relaxed text-slate-400">
                  {{ $s['desc'] }}
                </p>
              @endif
            </div>

            <div class="{{ $isFullRow ? 'shrink-0 flex flex-col items-start lg:items-end gap-4' : 'mt-6 pt-5 border-t border-white/[0.06]' }}">
              @if(!empty($s['tags']) && is_array($s['tags']))
                <div class="flex flex-wrap gap-2">
                  @foreach($s['tags'] as $tag)
                    <span class="rounded-lg border border-white/10 bg-white/[0.04] px-2.5 py-1 font-mono text-xs text-slate-300">
                      {{ $tag }}
                    </span>
                  @endforeach
                </div>
              @endif

              @if($isFullRow)
                <a
                  href="#contact"
                  class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-2.5 text-sm font-semibold text-white ring-1 ring-white/15 transition hover:bg-sky-400 hover:text-slate-950 hover:ring-sky-400"
                >
                  <span>Diskusikan Kebutuhan Anda</span>
                  <iconify-icon icon="tabler:arrow-up-right" class="text-base"></iconify-icon>
                </a>
              @endif
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ==================== WORKFLOW / CREDIBILITY SECTION ==================== --}}
<section id="workflow" class="relative py-20 lg:py-24 border-t border-white/[0.06] bg-[#060a15]/60 scroll-mt-24">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-14">
      <div class="max-w-2xl">
        <div class="inline-flex items-center gap-2 rounded-full border border-indigo-400/25 bg-indigo-400/10 px-3.5 py-1 font-mono text-xs uppercase tracking-[0.2em] text-indigo-300">
          <iconify-icon icon="tabler:git-branch" class="text-sm"></iconify-icon>
          Metodologi Kerja
        </div>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">
          Alur Pengerjaan yang Jelas, Terukur &amp; Tanpa Drama
        </h2>
      </div>
      <p class="max-w-md text-sm sm:text-base text-slate-400">
        Setiap tahap terdokumentasi dengan rapi sehingga Anda selalu mengetahui progres aktual proyek Anda.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      @foreach($workflowSteps as $w)
        <div class="bento-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between">
          <div class="relative z-10">
            <div class="flex items-center justify-between">
              <span class="font-mono text-3xl font-bold bg-gradient-to-br from-sky-300 to-indigo-400 bg-clip-text text-transparent">
                {{ $w['step'] }}
              </span>
              <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.04] text-sky-300">
                <iconify-icon icon="{{ $w['icon_fallback'] ?? $w['icon'] }}" class="text-xl"></iconify-icon>
              </div>
            </div>

            <h3 class="mt-6 font-display text-lg font-bold text-white">
              {{ $w['title'] }}
            </h3>
            <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
              {{ $w['desc'] }}
            </p>
          </div>

          <div class="relative z-10 mt-6 pt-4 border-t border-white/[0.06] flex items-center justify-between text-xs font-mono text-slate-500">
            <span>STAGE {{ $w['step'] }}</span>
            <iconify-icon icon="tabler:arrow-right" class="text-sky-400/70"></iconify-icon>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
