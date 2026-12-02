@props([
    'services' => [],
])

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
      'desc' => 'Kami mendalami model bisnis, target pengguna, serta alur operasional Anda untuk merumuskan ruang lingkup fitur yang tajam dan efisien.',
      'deliverable' => 'Blueprint Fitur & Estimasi Terukur',
    ],
    [
      'step' => '02',
      'icon' => 'tabler:layout-board-split',
      'title' => 'Arsitektur UI/UX & Desain Sistem',
      'desc' => 'Merancang antarmuka berkarakter yang selaras dengan identitas brand Anda—intuitif di desktop maupun perangkat mobile.',
      'deliverable' => 'Desain Antarmuka & Alur Interaksi',
    ],
    [
      'step' => '03',
      'icon' => 'tabler:code-asterix',
      'title' => 'Rekayasa Kode & Pengujian Ketat',
      'desc' => 'Implementasi full-stack berstandar produksi dengan progres mingguan transparan, optimasi query, dan uji keamanan menyeluruh.',
      'deliverable' => 'Link Staging Live & Quality Assurance',
    ],
    [
      'step' => '04',
      'icon' => 'tabler:rocket',
      'title' => 'Peluncuran, Serah Terima & Garansi',
      'desc' => 'Deployment ke server produksi, panduan pengelolaan panel admin, serta dukungan garansi pasca-rilis agar bisnis berjalan tenang.',
      'deliverable' => 'Rilis Produksi + Dokumentasi + Support',
    ],
  ];
@endphp

{{-- ==================== BENTO SERVICES SECTION ==================== --}}
<section id="services" class="relative py-24 lg:py-28 scroll-mt-24">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    {{-- Editorial Section Header --}}
    <div data-reveal="up" class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
      <div class="max-w-2xl">
        <span class="section-index">01 // Kapabilitas Studio</span>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl lg:text-[2.65rem] font-bold tracking-tight text-white leading-[1.14]">
          Solusi Rekayasa Digital End-to-End untuk Pertumbuhan Bisnis
        </h2>
      </div>
      <p class="max-w-md text-sm sm:text-base text-slate-400 leading-relaxed">
        Dari arsitektur antarmuka hingga kesiapan server produksi, setiap layanan dirancang khusus mengikuti kebutuhan operasional klien.
      </p>
    </div>

    {{-- Asymmetric Interactive Bento Grid --}}
    <div data-stagger="75" class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
      @foreach($services as $index => $s)
        @php
          $spanClass = $bentoSpans[$index] ?? 'lg:col-span-4';
          $isFullRow = $spanClass === 'lg:col-span-12';
          $numLabel = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
        @endphp

        <article
          data-reveal="up"
          class="bento-card group rounded-3xl p-6 sm:p-8 {{ $spanClass }} {{ $isFullRow ? 'md:col-span-2' : '' }}"
        >
          <div class="relative z-10 flex h-full flex-col justify-between {{ $isFullRow ? 'lg:flex-row lg:items-center gap-8' : '' }}">
            <div class="{{ $isFullRow ? 'max-w-3xl' : '' }}">
              <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-sky-400/25 bg-gradient-to-br from-sky-400/15 to-indigo-500/15 text-sky-300 shadow-[0_0_25px_-6px_rgba(56,189,248,0.4)] transition duration-300 group-hover:scale-110 group-hover:-rotate-3 group-hover:border-sky-400/55">
                    @if(!empty($s['icon']))
                      <iconify-icon icon="{{ $s['icon'] }}" class="text-2xl"></iconify-icon>
                    @endif
                  </div>
                  <span class="font-mono text-xs text-slate-500 group-hover:text-sky-400/80 transition-colors">
                    /{{ $numLabel }}
                  </span>
                </div>

                @if(!empty($s['badge']))
                  <span class="rounded-full border border-white/10 bg-white/[0.03] px-3 py-1 font-mono text-[11px] text-slate-400 transition group-hover:border-sky-400/30 group-hover:text-slate-200">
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

            <div class="{{ $isFullRow ? 'shrink-0 flex flex-col items-start lg:items-end gap-4' : 'mt-6 pt-5 border-t border-white/[0.06] flex flex-col gap-4' }}">
              @if(!empty($s['tags']) && is_array($s['tags']))
                <div class="flex flex-wrap gap-2">
                  @foreach($s['tags'] as $tag)
                    <span class="rounded-lg border border-white/10 bg-white/[0.035] px-2.5 py-1 font-mono text-xs text-slate-300 transition group-hover:border-white/20">
                      {{ $tag }}
                    </span>
                  @endforeach
                </div>
              @endif

              <a
                href="#contact"
                @click="window.dispatchEvent(new CustomEvent('olympus:select-service', { detail: @js($s['title']) }))"
                class="{{ $isFullRow
                  ? 'btn-shimmer inline-flex items-center gap-2 rounded-xl bg-sky-400 px-5 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-sky-300'
                  : 'inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 transition group-hover:text-sky-300' }}"
              >
                <span>{{ $isFullRow ? 'Diskusikan Kebutuhan Anda' : 'Pilih layanan ini untuk diskusi' }}</span>
                <iconify-icon icon="tabler:arrow-up-right" class="text-sm transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></iconify-icon>
              </a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ==================== INTERACTIVE WORKFLOW TIMELINE ==================== --}}
<section
  id="workflow"
  class="relative py-20 lg:py-24 border-t border-white/[0.06] bg-[#060a15]/60 scroll-mt-24"
  x-data="{ activeStep: 0 }"
>
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div data-reveal="up" class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
      <div class="max-w-2xl">
        <span class="section-index">02 // Metodologi Kerja</span>
        <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">
          Alur Pengerjaan Transparan, Terukur &amp; Tanpa Drama
        </h2>
      </div>
      <p class="max-w-md text-sm sm:text-base text-slate-400">
        Klik atau arahkan kursor pada tiap tahapan untuk melihat luaran nyata (*deliverable*) yang Anda terima.
      </p>
    </div>

    {{-- Interactive Progress Beam (Desktop) --}}
    <div data-reveal="up" class="hidden lg:block relative mb-8 px-6">
      <div class="h-1 w-full rounded-full bg-white/[0.07] overflow-hidden">
        <div
          class="h-full rounded-full bg-gradient-to-r from-sky-400 via-cyan-300 to-indigo-400 shadow-[0_0_16px_rgba(56,189,248,0.8)] transition-all duration-500 ease-out"
          :style="'width: ' + ((activeStep + 1) * 25) + '%'"
        ></div>
      </div>
    </div>

    <div data-stagger="90" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      @foreach($workflowSteps as $idx => $w)
        <div
          data-reveal="up"
          @mouseenter="activeStep = {{ $idx }}"
          @click="activeStep = {{ $idx }}"
          :class="activeStep === {{ $idx }}
            ? 'ring-1 ring-sky-400/50 bg-sky-400/[0.05] -translate-y-1'
            : 'opacity-85 hover:opacity-100'"
          class="bento-card rounded-3xl p-6 sm:p-7 flex flex-col justify-between transition-all duration-300 cursor-pointer"
        >
          <div class="relative z-10">
            <div class="flex items-center justify-between">
              <span
                class="font-mono text-3xl font-bold transition-all duration-300"
                :class="activeStep === {{ $idx }}
                  ? 'bg-gradient-to-br from-sky-300 via-cyan-200 to-indigo-400 bg-clip-text text-transparent scale-105'
                  : 'text-slate-500'"
              >
                {{ $w['step'] }}
              </span>
              <div
                class="flex h-10 w-10 items-center justify-center rounded-xl border transition-all duration-300"
                :class="activeStep === {{ $idx }}
                  ? 'border-sky-400/45 bg-sky-400/15 text-sky-300 shadow-[0_0_20px_-4px_rgba(56,189,248,0.5)]'
                  : 'border-white/10 bg-white/[0.04] text-slate-400'"
              >
                <iconify-icon icon="{{ $w['icon'] }}" class="text-xl"></iconify-icon>
              </div>
            </div>

            <h3 class="mt-6 font-display text-lg font-bold text-white">
              {{ $w['title'] }}
            </h3>
            <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
              {{ $w['desc'] }}
            </p>
          </div>

          <div class="relative z-10 mt-6 pt-4 border-t border-white/[0.07]">
            <div class="font-mono text-[10px] uppercase tracking-wider text-slate-500">Output Tahap {{ $w['step'] }}</div>
            <div
              class="mt-1 flex items-center justify-between gap-2 text-xs font-semibold transition-colors"
              :class="activeStep === {{ $idx }} ? 'text-sky-300' : 'text-slate-300'"
            >
              <span>{{ $w['deliverable'] }}</span>
              <iconify-icon icon="tabler:circle-check" class="text-sm shrink-0 text-emerald-400"></iconify-icon>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
