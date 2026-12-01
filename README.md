# Olympus Project — Official Website & Portfolio Platform

Platform website resmi dan katalog portofolio **Olympus Project** (*Software Studio & Digital Product Agency*), dibangun di atas ekosistem modern **Laravel 13**, **FilamentPHP v5**, **Livewire v4**, **Tailwind CSS v4**, dan **Vite 8**.

---

## ✨ Fitur Utama

- **Cyber-Dark Glassmorphism & Bento UI** — Antarmuka modern berfokus pada kredibilitas agensi, dilengkapi efek *frosted glass*, *perspective grid*, dan cahaya tepi interaktif (*cursor-tracking glow*).
- **Interactive Studio HUD Hero** — Pratinjau kapabilitas interaktif (`Web App`, `Mobile`, dan `Architecture`) beserta indikator metrik kualitas di halaman utama.
- **Katalog & Filter Portofolio Instan (`/project`)** — Menampilkan daftar studi kasus dengan pencarian nama proyek serta *filter pill* teknologi berbasis Alpine.js.
- **Halaman Detail Studi Kasus (`/project/{slug}`)** — Dilengkapi *Fullscreen Lightbox Gallery* (navigasi tombol & *keyboard*), daftar teknologi, proyek terkait, serta CTA konsultasi WhatsApp otomatis sesuai nama proyek.
- **Formulir Kontak & Proteksi Anti-Spam** — Validasi input sisi server dilengkapi *honeypot* anti-bot serta kanal respons cepat via WhatsApp & Email.
- **Admin Panel FilamentPHP v5 (`/admin`)** — Manajemen konten portofolio (unggah *thumbnail* dengan *image editor*, multi-galeri, *tag* teknologi, tanggal rilis) dan manajemen pengguna dengan tema *Dark Mode* selaras identitas **Olympus Project**.
- **Integrasi Laravel Boost v2** — Dilengkapi *AI Guidelines* (`AGENTS.md`), *Agent Skills* (`.agents/skills/`), dan konfigurasi *MCP Server* untuk akselerasi pengembangan.

---

## 🛠️ Tech Stack & Persyaratan Sistem

| Komponen | Versi |
| :--- | :--- |
| **PHP** | `^8.3` |
| **Laravel Framework** | `^13.0` |
| **FilamentPHP** | `^5.0` |
| **Livewire** | `^4.0` |
| **Tailwind CSS** | `^4.3` (`@tailwindcss/vite`) |
| **Vite** | `^8.4` |
| **Alpine.js** | `^3.17` |
| **PHPUnit & Laravel Pint** | `^12.0` / `^1.24` |
| **Database** | MySQL / MariaDB / SQLite |

---

## ⚙️ Instalasi & Menjalankan di Lokal

1. **Clone repositori**
   ```bash
   git clone https://github.com/hadess55/web-olympus.git
   cd web-olympus
   ```

2. **Instal dependency PHP & Frontend**
   ```bash
   composer install
   npm install
   ```

3. **Salin dan atur file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env`.

4. **Jalankan migrasi & buat symbolic link storage**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

5. **Buat akun Admin Filament**
   ```bash
   php artisan make:filament-user
   ```

6. **Jalankan server development**
   ```bash
   composer run dev
   ```
   *(Perintah di atas menjalankan `php artisan serve`, `queue:listen`, dan `npm run dev` secara bersamaan. Atau jalankan `npm run build` lalu `php artisan serve` secara terpisah).*

   - **Website Publik:** `http://127.0.0.1:8000`
   - **Admin Panel:** `http://127.0.0.1:8000/admin`

---

## 🚀 Panduan Update di Server Hosting (Produksi)

Untuk memperbarui tampilan dan versi aplikasi di server hosting **tanpa mengubah data database yang sudah berjalan**:

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan filament:upgrade
php artisan optimize
```

> **Catatan Shared Hosting (tanpa Node.js):** Jika server hosting tidak mendukung `npm run build`, jalankan `npm run build` di komputer lokal lalu unggah folder `public/build` ke `public/build` di hosting Anda.

---

## 🧪 Pengujian & Standar Kode

- **Menjalankan test suite (PHPUnit 12):**
  ```bash
  php artisan test --compact
  ```
- **Merapikan format kode PHP (Laravel Pint):**
  ```bash
  vendor/bin/pint
  ```

---

## 📄 Lisensi

Hak Cipta © **Olympus Project**. Dikembangkan di atas kerangka kerja Laravel berlisensi [MIT](https://opensource.org/licenses/MIT).
