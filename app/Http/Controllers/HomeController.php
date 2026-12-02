<?php

namespace App\Http\Controllers;

use App\Models\Portofolio;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = [
            [
                'icon' => 'tabler:app-window',
                'badge' => 'Core Engineering',
                'title' => 'Web App & Sistem Informasi Kustom',
                'desc' => 'Kami merancang dan membangun aplikasi web skala produksi—mulai dari portal bisnis, dashboard operasional, ERP ringan, hingga SaaS—dengan arsitektur modular yang cepat dan aman.',
                'tags' => ['Laravel', 'Tailwind CSS', 'Livewire', 'Alpine.js', 'React'],
            ],
            [
                'icon' => 'tabler:device-mobile-code',
                'badge' => 'Cross-Platform',
                'title' => 'Aplikasi Mobile & PWA',
                'desc' => 'Hadirkan layanan bisnis Anda di genggaman pelanggan melalui aplikasi Android, iOS, dan Progressive Web App yang responsif serta hemat biaya pengembangan.',
                'tags' => ['Flutter', 'PWA', 'REST API'],
            ],
            [
                'icon' => 'tabler:sparkles',
                'badge' => 'High Conversion',
                'title' => 'Company Profile & Landing Page',
                'desc' => 'Tampilan website korporat yang berwibawa, cepat diakses, teroptimasi SEO teknis, dan dirancang khusus untuk meningkatkan kepercayaan serta konversi klien.',
                'tags' => ['UI/UX Modern', 'SEO Ready', 'Core Web Vitals'],
            ],
            [
                'icon' => 'tabler:plug-connected',
                'badge' => 'Connectivity',
                'title' => 'REST API & Integrasi Pihak Ketiga',
                'desc' => 'Hubungkan alur bisnis Anda secara otomatis dengan payment gateway, notifikasi WhatsApp, ekspedisi, cloud storage, maupun layanan eksternal lainnya.',
                'tags' => ['Payment Gateway', 'WhatsApp API', 'Cloud S3'],
            ],
            [
                'icon' => 'tabler:server-bolt',
                'badge' => 'Infrastructure',
                'title' => 'Deployment, Optimasi & Keamanan',
                'desc' => 'Konfigurasi server produksi, SSL, caching, backup terukur, serta optimasi query database agar website Anda tetap stabil saat trafik meningkat.',
                'tags' => ['VPS / Cloud', 'CI/CD', 'Security Hardening'],
            ],
            [
                'icon' => 'tabler:compass',
                'badge' => 'Advisory & Redesign',
                'title' => 'Redesign UI/UX & Konsultasi Teknis',
                'desc' => 'Website lama terasa kaku atau lambat? Tim Olympus Project siap memodernisasi tampilan, merapikan kode, dan menyusun roadmap teknis yang tepat sasaran tanpa mengganggu data berjalan.',
                'tags' => ['UI/UX Audit', 'Refactoring', 'Zero Data Loss'],
            ],
        ];

        $faqs = [
            [
                'q' => 'Berapa lama estimasi pengerjaan satu proyek di Olympus Project?',
                'a' => 'Durasi menyesuaikan kompleksitas fitur. Untuk Company Profile atau Landing Page profesional berkisar 1–2 minggu, sedangkan sistem informasi atau Web/Mobile App kustom rata-rata 3–8 minggu dengan milestone mingguan yang transparan.',
            ],
            [
                'q' => 'Apakah saya akan mendapatkan akses penuh dan bantuan setup ke hosting/domain?',
                'a' => 'Tentu. Kami membantu proses konfigurasi server, domain, SSL, hingga website tayang sepenuhnya (live), serta menyerahkan akses pengelolaan seperti panel admin yang mudah digunakan tim Anda.',
            ],
            [
                'q' => 'Teknologi apa yang digunakan untuk menjamin performa dan keamanan?',
                'a' => 'Kami menggunakan ekosistem industri modern seperti Laravel, Filament, Tailwind CSS, React/Next.js, dan Flutter, dipadukan standar proteksi keamanan web terkini dan optimasi kecepatan muat halaman.',
            ],
            [
                'q' => 'Apakah tersedia garansi revisi dan dukungan maintenance setelah rilis?',
                'a' => 'Ya. Setiap proyek dilengkapi garansi perbaikan bug pasca-rilis serta revisi terarah sesuai kesepakatan ruang lingkup. Kami juga menyediakan opsi paket maintenance berkala untuk update fitur maupun pemantauan server.',
            ],
            [
                'q' => 'Bagaimana alur memulai kerja sama jika saya baru memiliki gambaran ide kasar?',
                'a' => 'Tidak masalah! Anda cukup menghubungi tim kami melalui WhatsApp atau formulir kontak. Kami akan membantu memetakan kebutuhan fitur, memberikan saran solusi paling efisien, dan menyusun estimasi biaya tanpa komitmen awal.',
            ],
        ];

        $portos = Portofolio::orderByRaw('COALESCE(create_date, created_at, id) DESC')->take(6)->get();

        $allTechnologies = Technology::cachedOrderedRecords();
        $featuredTechnologies = Technology::featuredStackItems($allTechnologies);
        $techMap = Technology::resolvedMap($allTechnologies);

        return view('welcome', compact('portos', 'services', 'faqs', 'featuredTechnologies', 'techMap'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['nullable', 'size:0'],
        ]);

        return back()->with('success', 'Terima kasih! Pesan Anda telah diterima oleh Tim Olympus Project dan akan segera kami tindak lanjuti.');
    }
}
