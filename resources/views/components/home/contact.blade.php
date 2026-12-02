@php
  $email = $email ?? 'olympusproject5@gmail.com';
  $phone = $phone ?? '+62 8594 7582 570';
  $waNumber = preg_replace('/\D/', '', $whatsapp ?? '+6285947582570');

  $quickTopics = [
    'Web App & Sistem Kustom',
    'Company Profile & Landing Page',
    'Aplikasi Mobile & PWA',
    'Redesign UI/UX',
    'Integrasi REST API',
  ];
@endphp

<section
  id="contact"
  class="relative py-24 lg:py-28 scroll-mt-24"
  x-data="{
    selectedSubject: @js(old('subject', '')),
    emailCopied: false,
    submitting: false,
    copyEmail(addr) {
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(addr);
      this.emailCopied = true;
      setTimeout(() => { this.emailCopied = false; }, 2200);
    }
  }"
  @olympus:select-service.window="selectedSubject = $event.detail"
>
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div data-reveal="up" class="max-w-2xl mb-14">
      <span class="section-index">05 // Mulai Kolaborasi</span>
      <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">
        Ceritakan Visi Proyek Anda kepada Tim Kami
      </h2>
      <p class="mt-3 text-base text-slate-400">
        Pilih topik proyek secara instan melalui formulir di bawah atau hubungi kami langsung via WhatsApp untuk diskusi cepat.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      {{-- Left Direct Channels --}}
      <div data-stagger="85" class="lg:col-span-5 space-y-4">
        {{-- WhatsApp Card --}}
        <a
          data-reveal="left"
          href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Tim Olympus Project, saya tertarik mendiskusikan pembuatan website/aplikasi.') }}"
          target="_blank"
          rel="noopener"
          class="bento-card group block rounded-2xl p-6"
        >
          <div class="relative z-10 flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-400/15 text-emerald-400 ring-1 ring-emerald-400/30 transition duration-300 group-hover:scale-110">
              <iconify-icon icon="tabler:brand-whatsapp" class="text-2xl"></iconify-icon>
            </div>
            <div class="flex-1">
              <div class="flex items-center justify-between">
                <h3 class="font-display text-base font-bold text-white">WhatsApp Konsultasi Cepat</h3>
                <iconify-icon icon="tabler:arrow-up-right" class="text-slate-400 transition duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-emerald-400"></iconify-icon>
              </div>
              <p class="mt-1 text-sm text-slate-300">{{ $phone }}</p>
              <span class="mt-2 inline-flex items-center gap-1.5 text-xs font-mono text-emerald-400">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                Online · Rata-rata balasan &lt; 15 menit
              </span>
            </div>
          </div>
        </a>

        {{-- Email Card with One-Click Copy --}}
        <div data-reveal="left" class="bento-card group rounded-2xl p-6">
          <div class="relative z-10 flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-400/15 text-sky-300 ring-1 ring-sky-400/30 transition duration-300 group-hover:scale-110">
              <iconify-icon icon="tabler:mail-fast" class="text-2xl"></iconify-icon>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between gap-2">
                <h3 class="font-display text-base font-bold text-white">Email Resmi &amp; Dokumen Brief</h3>
                <button
                  type="button"
                  @click="copyEmail('{{ $email }}')"
                  class="inline-flex items-center gap-1 rounded-lg border border-white/10 bg-white/[0.04] px-2.5 py-1 font-mono text-[11px] text-slate-300 transition hover:border-sky-400/40 hover:text-sky-300 cursor-pointer"
                >
                  <iconify-icon :icon="emailCopied ? 'tabler:check' : 'tabler:copy'" class="text-xs"></iconify-icon>
                  <span x-text="emailCopied ? 'Tersalin!' : 'Salin'">Salin</span>
                </button>
              </div>
              <a href="mailto:{{ $email }}" class="mt-1 block text-sm text-slate-300 hover:text-sky-300 transition truncate">
                {{ $email }}
              </a>
              <span class="mt-2 inline-block text-xs text-slate-400">
                Cocok untuk pengiriman TOR, RFP, atau spesifikasi proyek.
              </span>
            </div>
          </div>
        </div>

        {{-- Trust Guarantee Card --}}
        <div data-reveal="left" class="bento-card rounded-2xl p-6">
          <div class="relative z-10 space-y-3">
            <div class="flex items-center gap-2.5 text-sm font-bold text-white">
              <iconify-icon icon="tabler:shield-check" class="text-xl text-indigo-400"></iconify-icon>
              <span>Komitmen Profesional Olympus Project</span>
            </div>
            <ul class="space-y-2 text-xs sm:text-sm text-slate-400">
              <li class="flex items-center gap-2">
                <iconify-icon icon="tabler:check" class="text-sky-400 shrink-0"></iconify-icon>
                <span>Gratis diskusi awal &amp; rincian estimasi anggaran</span>
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="tabler:check" class="text-sky-400 shrink-0"></iconify-icon>
                <span>Kerahasiaan ide &amp; data bisnis klien terjamin penuh</span>
              </li>
              <li class="flex items-center gap-2">
                <iconify-icon icon="tabler:check" class="text-sky-400 shrink-0"></iconify-icon>
                <span>Garansi revisi &amp; pendampingan pasca-peluncuran</span>
              </li>
            </ul>
          </div>
        </div>
      </div>

      {{-- Right Interactive Contact Form --}}
      <div data-reveal="right" class="lg:col-span-7">
        @if (session('success'))
          <div class="mb-5 flex items-center gap-3 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-200">
            <iconify-icon icon="tabler:circle-check-filled" class="text-xl text-emerald-400 shrink-0"></iconify-icon>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if ($errors->any())
          <div class="mb-5 rounded-2xl border border-rose-400/30 bg-rose-500/10 px-5 py-4 text-sm text-rose-200">
            <ul class="list-disc ml-5 space-y-1">
              @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form
          method="POST"
          action="{{ route('contact.store') }}"
          @submit="submitting = true"
          class="glass-panel rounded-3xl p-6 sm:p-8"
          novalidate
        >
          @csrf

          {{-- Interactive Quick Scope Selector Pills --}}
          <div class="mb-6">
            <span class="block text-xs font-mono uppercase tracking-wider text-slate-400 mb-2.5">
              Pilih Kategori Cepat (Opsional)
            </span>
            <div class="flex flex-wrap gap-2">
              @foreach($quickTopics as $topic)
                <button
                  type="button"
                  @click="selectedSubject = (selectedSubject === @js($topic) ? '' : @js($topic))"
                  :class="selectedSubject === @js($topic)
                    ? 'border-sky-400/60 bg-sky-400/20 text-sky-200 scale-[1.02] shadow-[0_0_18px_-4px_rgba(56,189,248,0.45)]'
                    : 'border-white/10 bg-white/[0.03] text-slate-400 hover:border-white/20 hover:text-white'"
                  class="rounded-xl border px-3 py-1.5 text-xs font-medium transition-all duration-200 cursor-pointer"
                >
                  {{ $topic }}
                </button>
              @endforeach
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label for="contact-name" class="block text-xs font-mono uppercase tracking-wider text-slate-300 mb-2">
                Nama Lengkap <span class="text-sky-400">*</span>
              </label>
              <input
                id="contact-name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Nama Anda / Perusahaan"
                required
                class="w-full rounded-xl border border-white/10 bg-[#050914]/90 px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-400/15"
              >
            </div>

            <div>
              <label for="contact-email" class="block text-xs font-mono uppercase tracking-wider text-slate-300 mb-2">
                Alamat Email <span class="text-sky-400">*</span>
              </label>
              <input
                id="contact-email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@perusahaan.com"
                required
                class="w-full rounded-xl border border-white/10 bg-[#050914]/90 px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-400/15"
              >
            </div>
          </div>

          <div class="mt-5">
            <label for="contact-subject" class="block text-xs font-mono uppercase tracking-wider text-slate-300 mb-2">
              Jenis Kebutuhan / Subjek
            </label>
            <input
              id="contact-subject"
              type="text"
              name="subject"
              x-model="selectedSubject"
              placeholder="Contoh: Pembuatan Website Company Profile / Sistem Web Kustom"
              class="w-full rounded-xl border border-white/10 bg-[#050914]/90 px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-400/15"
            >
          </div>

          <div class="mt-5">
            <label for="contact-message" class="block text-xs font-mono uppercase tracking-wider text-slate-300 mb-2">
              Detail Proyek <span class="text-sky-400">*</span>
            </label>
            <textarea
              id="contact-message"
              name="message"
              rows="5"
              placeholder="Ceritakan gambaran fitur, referensi, atau target waktu yang Anda harapkan..."
              required
              class="w-full rounded-xl border border-white/10 bg-[#050914]/90 px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-400/15"
            >{{ old('message') }}</textarea>
          </div>

          {{-- Honeypot anti-spam --}}
          <div class="hidden" aria-hidden="true">
            <label for="contact-website">Website</label>
            <input id="contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="mt-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <button
              type="submit"
              data-magnetic="0.2"
              :disabled="submitting"
              class="btn-shimmer inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-sky-400 via-cyan-400 to-indigo-500 px-7 py-3.5 text-sm font-bold text-slate-950 shadow-[0_0_28px_-5px_rgba(56,189,248,0.55)] transition hover:shadow-[0_0_38px_-4px_rgba(56,189,248,0.8)] cursor-pointer disabled:opacity-70"
            >
              <span x-text="submitting ? 'Mengirim Pesan...' : 'Kirim Pesan Sekarang'">Kirim Pesan Sekarang</span>
              <iconify-icon icon="tabler:send" class="text-base"></iconify-icon>
            </button>

            <p class="text-xs text-slate-500">
              Data Anda aman &amp; hanya digunakan untuk komunikasi proyek.
            </p>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
