---
name: Portal PKRS UPT RSUD Sinjai
description: Sistem desain datar berlapis untuk portal inovasi dan edukasi kesehatan digital UPT RSUD Sinjai.
colors:
  rsud-emerald: "#065f46"
  pine-deep: "#041f14"
  sinjai-lime: "#8cc63f"
  sinjai-lime-deep: "#65a30d"
  surface: "#ffffff"
  canvas: "#f8fafc"
  border-subtle: "#e2e8f0"
  border-strong: "#cbd5e1"
  text-primary: "#0f172a"
  text-secondary: "#475569"
  text-muted: "#64748b"
  success-bg: "#ecfdf5"
  success-border: "#a7f3d0"
  success-text: "#065f46"
  danger-bg: "#fef2f2"
  danger-border: "#fecaca"
  danger-text: "#991b1b"
  danger-solid: "#dc2626"
  danger-solid-hover: "#b91c1c"
  warning-bg: "#fffbeb"
  warning-border: "#fde68a"
  warning-text: "#92400e"
  info-bg: "#f0f9ff"
  info-border: "#bae6fd"
  info-text: "#075985"
typography:
  display:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 600
    lineHeight: 1.15
    letterSpacing: "-0.025em"
  headline:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 600
    lineHeight: 1.2
    letterSpacing: "-0.01em"
  title:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.35
    letterSpacing: "0em"
  body:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.625
    letterSpacing: "0em"
  label:
    fontFamily: "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.4
    letterSpacing: "0em"
rounded:
  control: "12px"
  card: "16px"
  pill: "9999px"
  sm: "8px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  touch-min: "44px"
components:
  button-primary:
    backgroundColor: "{colors.rsud-emerald}"
    textColor: "{colors.surface}"
    rounded: "{rounded.control}"
    padding: "8px 16px"
    height: "44px"
  button-secondary:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text-primary}"
    rounded: "{rounded.control}"
    padding: "8px 16px"
    height: "44px"
  button-accent:
    backgroundColor: "{colors.sinjai-lime}"
    textColor: "{colors.pine-deep}"
    rounded: "{rounded.control}"
    padding: "8px 16px"
    height: "44px"
  button-danger:
    backgroundColor: "{colors.danger-solid}"
    textColor: "{colors.surface}"
    rounded: "{rounded.control}"
    padding: "8px 16px"
    height: "44px"
  input-field:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text-primary}"
    rounded: "{rounded.control}"
    padding: "8px 16px"
    height: "44px"
  card-surface:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.text-primary}"
    rounded: "{rounded.card}"
    padding: "20px"
  status-badge:
    backgroundColor: "{colors.success-bg}"
    textColor: "{colors.success-text}"
    rounded: "{rounded.pill}"
    padding: "4px 12px"
---

# Design System: Portal PKRS UPT RSUD Sinjai

## Overview

**Creative North Star: "Klinik Digital yang Tenang"**

Portal PKRS UPT RSUD Sinjai melayani pasien, keluarga pasien, dan petugas rumah sakit dengan satu sistem visual datar. Tampilan publik memprioritaskan keterbacaan leaflet dan video di ponsel. Panel admin merapikan tabel, filter, dan formulir kerja harian.

Setiap halaman menempatkan kartu putih di atas kanvas abu-abu muda dengan pembatas garis 1px. Anda dapat langsung mengenali tombol utama lewat hijau zamrud rumah sakit, sementara warna status bernada lembut membedakan kondisi data dan peringatan. Plus Jakarta Sans menjaga keterbacaan pada layar kecil, dilengkapi widget aksesibilitas `a11y-sinjaikab` di sudut kiri bawah halaman publik.

**Key Characteristics:**
- Datar berlapis dengan garis tepi 1px (`#e2e8f0`) tanpa bayangan kartu.
- Kontras teks memenuhi WCAG AA pada layar ponsel dan desktop.
- Target sentuh minimum 44px untuk tombol utama, input, dan kontrol navigasi.
- Warna status semantik (`success`, `danger`, `warning`, `info`) terpusat pada token `@theme`.
- Angka metrik, tabel laporan, dan paginasi memakai `tabular-nums`.

## Colors

Palet menggabungkan hijau identitas UPT RSUD Sinjai dengan netral dingin agar teks edukasi nyaman dibaca.

### Primary
- **Hijau Zamrud RSUD** (`#065f46`): tombol aksi utama, status navigasi aktif, tautan teks aksen, garis utama grafik tren, fokus kontrol formulir, dan warna tombol widget aksesibilitas.
- **Hijau Gelap Pinus** (`#041f14`): latar footer publik, judul kartu inovasi utama, serta teks kontras di atas aksen limau.
- **Hijau Limau Sinjai** (`#8cc63f`): aksen sekunder untuk tombol `Panel Admin` di footer dan seri kedua grafik Chart.js (`Akses Materi` dan `Akses Langsung`), dengan pasangan hover **Hijau Limau Dalam** (`#65a30d`).

### Neutral
- **Permukaan Putih** (`#ffffff`): kartu, header, sidebar admin, modal konfirmasi, dan bidang input.
- **Kanvas Slate** (`#f8fafc`): latar belakang halaman publik, login, dan panel admin.
- **Garis Halus** (`#e2e8f0`): pembatas kartu, pemisah baris tabel, dan border header/sidebar.
- **Garis Tegas** (`#cbd5e1`): border input, select, dan tombol sekunder agar batas kontrol tetap jelas.
- **Teks Utama** (`#0f172a`): judul halaman, judul kartu, dan data penting.
- **Teks Sekunder** (`#475569`): paragraf ringkasan, label tabel, dan legenda grafik.
- **Teks Redup** (`#64748b`): metadata, caption bantuan input, dan placeholder (lolos kontras WCAG AA 4.76:1 di atas putih).

### Semantic
- **Success** (`#ecfdf5` / `#a7f3d0` / `#065f46`): notifikasi berhasil, badge `Aktif`, dan tipe `Leaflet`.
- **Danger** (`#fef2f2` / `#fecaca` / `#991b1b`, solid `#dc2626` / hover `#b91c1c`): pesan galat validasi, notifikasi gagal, tombol hapus permanen, dan aksi logout.
- **Warning** (`#fffbeb` / `#fde68a` / `#92400e`): peringatan kategori nonaktif pada QR Code dan log aksi `toggled`/`logout`.
- **Info** (`#f0f9ff` / `#bae6fd` / `#075985`): badge `Video`, peran `Super Admin`, dan notifikasi informasi.

### Named Rules
**The One Primary Action Rule.** Satu blok atau kartu hanya memuat satu tombol Hijau Zamrud RSUD (`#065f46`) untuk aksi utama; aksi pendamping memakai tombol sekunder putih atau ghost.

**The Toned Semantic Rule.** Seluruh badge dan alert menggunakan pasangan warna semantik di atas (`bg`, `border`, `text`) tanpa menciptakan kombinasi warna status baru di luar token `@theme`.

## Typography

**Display / Body / Label Fonts:** `Plus Jakarta Sans` (bobot `400`, `500`, `600`) dengan fallback `ui-sans-serif, system-ui, sans-serif`. Bentuk geometrisnya terbaca jelas di layar ponsel kecil. Monospace terbatas pada nilai teknis seperti `username`, `qr_code`, dan `target_url`.

### Hierarchy
- **Display** (`600`, `24px` ponsel hingga `36px` desktop, line-height `1.15`, tracking `-0.025em`): judul hero halaman depan Portal PKRS dan IKAN LELE.
- **Headline** (`600`, `24px` hingga `30px`, line-height `1.2`): judul halaman katalog dan detail materi edukasi.
- **Title** (`600`, `18px` hingga `20px`, line-height `1.35`): judul bagian, kartu inovasi, dan modal konfirmasi.
- **Body** (`400`, `14px` hingga `16px`, line-height `1.625`, lebar maksimal `65–75ch` pada hero): deskripsi materi, paragraf bantuan, dan isi tabel.
- **Label** (`500–600`, `12px`, line-height `1.4`): label input, badge status, metadata kunjungan, dan header tabel.

## Layout

Kontainer publik dan admin memakai lebar maksimal `1152px` (`max-w-6xl`) dengan padding samping responsif `16px` (`px-4`) pada ponsel, `24px` (`sm:px-6`) pada tablet, dan `32px` (`lg:px-8`) pada desktop. Jarak vertikal antarblok utama mengikuti kelipatan 4px (`16px`, `24px`, `32px`, `40px`).

- **Breakpoints:** `sm` (`640px`), `md` (`768px`), `lg` (`1024px`).
- **Tampilan ganda admin:** daftar data memakai kartu ringkas di bawah `768px` (`md:hidden`) dan tabel bergulir horizontal mulai `768px` (`hidden md:block`).
- **Area aman perangkat:** `viewport-fit=cover`, tinggi minimum `100dvh`, serta padding bawah `env(safe-area-inset-bottom)` pada footer publik, sidebar admin, dan halaman login.
- **Navigasi admin:** sidebar tetap selebar `256px` (`w-64`) mulai `1024px` (`lg:sticky lg:h-dvh`), berubah menjadi drawer geser pada layar lebih sempit.

## Elevation & Depth

Antarmuka memakai pendekatan **datar berlapis**. Pemisahan ruang mengandalkan kontras antara kanvas (`#f8fafc`), permukaan putih (`#ffffff`), dan garis tepi 1px (`#e2e8f0`). Kartu tidak memakai drop shadow saat diam maupun saat hover; perubahan hover cukup menggeser warna border menuju `#065f46` dengan transparansi rendah.

### Shadow Vocabulary
- **Dialog Elevation** (`0 10px 15px -3px rgba(15, 23, 42, 0.1), 0 4px 6px -4px rgba(15, 23, 42, 0.1)`): hanya dipakai pada `confirm-modal` di atas backdrop gelap (`rgba(15, 23, 42, 0.5)`).

### Named Rules
**The Flat Canvas Rule.** Nyatakan elevasi satu kali lewat border 1px; hindari menggabungkan border 1px dengan bayangan lembut lebar pada kartu statis atau formulir.

## Shapes

Sudut membulat memberi kesan ramah dan seragam di seluruh antarmuka:
- **Kartu & Panel** (`16px` radius): kontainer hero, kartu inovasi, kartu materi, kotak grafik, dan modal.
- **Tombol, Input & Select** (`12px` radius): kontrol formulir, navigasi aktif, dan tombol tindakan dalam tabel.
- **Badge Status** (`9999px` pill): penanda `Aktif`, `Nonaktif`, `Leaflet`, `Video`, dan peran akun.
- **Ikon & Indikator** (`8px` radius): wadah tombol tutup notifikasi dan thumbnail logo.

## Components

### Buttons (`<x-button>`)
Kontrol tindakan jelas dengan label kata kerja spesifik dan pencegahan klik ganda (`submitting` + `aria-busy`).
- **Bentuk & Ukuran:** sudut `12px`, tinggi minimum `44px`, padding `8px 16px`, teks `14px` bobot `600`.
- **Varian:** `primary` (`#065f46`, teks putih), `secondary` (`#ffffff`, border `#cbd5e1`, teks `#0f172a`), `accent` (`#8cc63f`, teks `#041f14`), `danger` (`#dc2626`, teks putih), `ghost` (transparan, teks `#475569`).
- **State:** focus ring terlihat (`2px` dengan offset `2px`), disabled menurunkan opasitas ke `60%` dengan kursor `not-allowed`.

### Inputs & Selects (`<x-select>`)
Bidang formulir berlabel eksplisit dengan umpan balik galat tepat di bawah kolom terkait.
- **Bentuk & Ukuran:** sudut `12px`, tinggi minimum `44px`, border `#cbd5e1`, padding `8px 16px` (`pr-10` pada select untuk ikon panah dekoratif).
- **State:** fokus memakai ring `2px` `#065f46`; galat memakai border `#ef4444`, `aria-invalid="true"`, `aria-describedby`, dan teks `#dc2626` ber-`role="alert"`.
- **Placeholder:** gunakan `#64748b` agar kontras di atas putih lolos AA. Input pencarian memakai `type="search"`.

### Status Badges (`<x-badge>`)
Penanda ringkas satu kata dengan varian terpusat.
- **Bentuk & Ukuran:** pill `9999px`, padding `4px 12px`, border `1px`, teks `12px` bobot `500`.
- **Varian:** `success`, `danger`, `warning`, `info`, `neutral`. Tombol toggle status membungkus badge dengan area sentuh minimal `40px` (`min-h-10`) dan `aria-label` kontekstual.

### Cards (`<x-material-card>`, Innovation Card)
Kartu permukaan datar untuk menampung ringkasan materi edukasi atau layanan inovasi.
- **Bentuk & Ukuran:** sudut `16px`, latar `#ffffff`, border `1px` `#e2e8f0`, padding `20px` hingga `24px`.
- **Interaksi:** hover mengubah border menjadi `#065f46` beropasitas `40%`; hindari bersarang kartu di dalam kartu.

### Alerts (`<x-alert>`)
Notifikasi status di bagian atas konten admin atau peringatan di pratinjau QR Code.
- **Bentuk & Ukuran:** sudut `12px`, border `1px`, padding `12px 16px`, `role="alert"`, dengan tombol tutup berdimensi `40×40px` (`aria-label="Tutup notifikasi"`).

### Confirm Modal (`<x-confirm-modal>`)
Dialog konfirmasi khusus aksi hapus permanen.
- **Perilaku:** `role="dialog"`, `aria-modal="true"`, `aria-labelledby`, `aria-describedby`, focus trap `Tab`, fokus awal ke tombol `Batal`, tutup lewat `Escape`, restore fokus ke pemicu, dan pencegahan klik ganda saat `DELETE` dikirim.

### Empty State (`<x-empty-state>`)
Penanda daftar kosong yang membedakan belum ada data dengan hasil filter tidak ditemukan.
- **Bentuk & Ukuran:** kartu putih sudut `16px`, padding `32px`, teks rata tengah tanpa titik di akhir kalimat pendek, disertai satu tombol pemulihan saat relevan.

### Accessibility Controls
- **Skip-link:** `"Lewati ke konten utama"` menuju `#main-content` pada layout publik dan admin.
- **Reduced motion:** `@media (prefers-reduced-motion: reduce)` memadatkan transisi menjadi `0.08s` dan menonaktifkan scroll halus.
- **Widget `a11y-sinjaikab`:** terpasang hanya di layout publik (`bottom-left`, warna `#065f46`, bahasa `id`, dipin ke commit SHA dengan SRI `sha384`).

## Do's and Don'ts

### Do:
- **Do** gunakan token warna `@theme` di `resources/css/app.css` untuk seluruh komponen UI dan warna grafik Chart.js.
- **Do** pertahankan tinggi sentuh minimum `44px` pada tombol aksi utama dan input, serta `40px` pada tautan sekunder dan tombol ikon.
- **Do** hubungkan setiap input dengan `<label>` (atau `sr-only` pada filter ringkas) dan setiap pesan galat dengan `aria-invalid`, `aria-describedby`, serta `role="alert"`.
- **Do** gunakan `tabular-nums` pada angka kunjungan, metrik KPI, laporan STARKES, dan paginasi.
- **Do** gunakan `rel="noopener noreferrer"` pada seluruh tautan eksternal `target="_blank"`.
- **Do** bedakan tampilan kosong awal dari hasil pencarian nihil, lengkap dengan tombol reset filter.

### Don't:
- **Don't** tambahkan drop shadow pada kartu biasa, panel filter, atau formulir.
- **Don't** gunakan `placeholder-slate-400` di atas latar putih (kontras 2.6:1, di bawah AA).
- **Don't** gunakan `font-bold` (`700`) secara luas; batasi bobot judul dan label di `500–600`.
- **Don't** buat kombinasi warna status baru di luar varian `success`, `danger`, `warning`, `info`, dan `neutral`.
- **Don't** menanam tautan klikable ke endpoint `/ikanlele/q/{code}` di dalam halaman admin karena akan menggelembungkan statistik `qr_scan`.
- **Don't** gunakan `x-data="{ submitting: false }"` di dalam `<form>` ketika `@submit="submitting = true"` terpasang pada `<form>`.
