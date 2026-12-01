@php
  $email = $email ?? 'olympusproject5@gmail.com';
  $phone = $phone ?? '+62 8594 7582 570';
  $waNumber = preg_replace('/\D/', '', $whatsapp ?? '+6285947582570');
@endphp

<section id="contact" class="relative py-24 lg:py-28 scroll-mt-24">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-14">
      <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/25 bg-sky-400/10 px-3.5 py-1 font-mono text-xs uppercase tracking-[0.2em] text-sky-300">
        <iconify-icon icon="tabler:send" class="text-sm"></iconify-icon>
        Mulai Kolaborasi
      </div>
      <h2 class="mt-4 font-display text-3xl sm:text-4xl font-bold tracking-tight text-white">
        Ceritakan Visi Proyek Anda kepada Tim Kami
      </h2>
      <p class="mt-3 text-base text-slate-400">
        Kirim detail singkat melalui formulir atau terhubung langsung via WhatsApp untuk respons instan.
      </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      {{-- Left Direct Channels --}}
      <div class="lg:col-span-5 space-y-4">
        {{-- WhatsApp Card --}}
        <a
          href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Tim Olympus Project, saya tertarik mendiskusikan pembuatan website/aplikasi.') }}"
          target="_blank"
          rel="noopener"
          class="bento-card group block rounded-2xl p-6"
        >
          <div class="relative z-10 flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-400/15 text-emerald-400 ring-1 ring-emerald-400/30 transition group-hover:scale-105">
              <iconify-icon icon="tabler:brand-whatsapp" class="text-2xl"></iconify-icon>
            </div>
            <div class="flex-1">
              <div class="flex items-center justify-between">
                <h3 class="font-display text-base font-bold text-white">WhatsApp Konsultasi Cepat</h3>
                <iconify-icon icon="tabler:arrow-up-right" class="text-slate-400 group-hover:text-emerald-400 transition"></iconify-icon>
              </div>
              <p class="mt-1 text-sm text-slate-300">{{ $phone }}</p>
              <span class="mt-2 inline-flex items-center gap-1.5 text-xs font-mono text-emerald-400">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Online · Rata-rata balasan &lt; 15 menit
              </span>
            </div>
          </div>
        </a>

        {{-- Email Card --}}
        <a
          href="mailto:{{ $email }}"
          class="bento-card group block rounded-2xl p-6"
        >
          <div class="relative z-10 flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-400/15 text-sky-300 ring-1 ring-sky-400/30 transition group-hover:scale-105">
              <iconify-icon icon="tabler:mail-fast" class="text-2xl"></iconify-icon>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center justify-between">
                <h3 class="font-display text-base font-bold text-white">Email Resmi &amp; Dokumen Brief</h3>
                <iconify-icon icon="tabler:arrow-up-right" class="text-slate-400 group-hover:text-sky-300 transition"></iconify-icon>
              </div>
              <p class="mt-1 text-sm text-slate-300 truncate">{{ $email }}</p>
              <span class="mt-2 inline-block text-xs text-slate-400">
                Cocok untuk pengiriman TOR, RFP, atau spesifikasi proyek.
              </span>
            </div>
          </div>
        </a>

        {{-- Trust Guarantee Card --}}
        <div class="bento-card rounded-2xl p-6">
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

      {{-- Right Contact Form --}}
      <div class="lg:col-span-7">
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
          class="glass-panel rounded-3xl p-6 sm:p-8"
          novalidate
        >
          @csrf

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
              value="{{ old('subject') }}"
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
              class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-sky-400 via-cyan-400 to-indigo-500 px-7 py-3.5 text-sm font-bold text-slate-950 shadow-[0_0_28px_-5px_rgba(56,189,248,0.55)] transition hover:-translate-y-0.5 hover:shadow-[0_0_38px_-4px_rgba(56,189,248,0.75)] cursor-pointer"
            >
              <span>Kirim Pesan Sekarang</span>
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
