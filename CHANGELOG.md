# Catatan Perubahan

Catatan perubahan versi proyek dalam format Keep a Changelog.

## [1.1.11] - 2026-12-30
### Diubah
- Memperbarui `public/images/meta.png` menjadi kartu Open Graph `1200x630` PNG (`89,6 KB`, turun dari `1640x924` `205 KB`) dengan lambang resmi Kabupaten Sinjai, judul `Portal PKRS`, subjudul `Edukasi Kesehatan Digital`, domain `pkrs.rsud.sinjaikab.go.id`, dan ilustrasi flat sesuai token warna `DESIGN.md`.
- Menyelaraskan `og:image:width` (`1200`) dan `og:image:height` (`630`) pada `resources/views/layouts/app.blade.php`.
- Merapikan `title` dan `meta_description` pada `portal/index`, `ikanlele/home`, `ikanlele/catalog`, `ikanlele/category`, `ikanlele/show`, `layouts/app`, dan `auth/login` agar memakai format `UPT RSUD Sinjai` yang konsisten dan panjang proporsional per halaman.
- Merapikan copy publik dan dokumentasi `DESIGN.md`: mengganti `&mdash;` menjadi `&middot;` pada toolbar multi-lampiran pembaca materi, meringkas pesan *empty state* `ikanlele/show` dan `ikanlele/category`, serta mengubah tiga kalimat pasif di `DESIGN.md` ke bentuk aktif.

### Diperbaiki
- Memindahkan fallback `?:` setelah `Str::squish(strip_tags((string) ...))` pada `meta_description` di `ikanlele/category.blade.php` dan `ikanlele/show.blade.php` agar nilai berisi spasi atau tag kosong tidak menghasilkan deskripsi kosong.

## [1.1.10] - 2026-12-28
### Diubah
- Memisahkan validasi domain sumber lampiran berdasarkan tipe materi pada `MaterialItem` (`isYoutubeUrl()`, `isDriveUrl()`) dan `MaterialController`: `video` menerima tautan YouTube saja (menolak `upload` dan Google Drive), sedangkan `leaflet` menerima unggah PDF/JPG/PNG atau tautan Google Drive (menolak YouTube).
- Menyesuaikan `materials/_form.blade.php` dengan aturan tipe materi: `video` otomatis memindahkan lampiran ke `input_mode = external` dengan input baca-saja `Tautan YouTube`, `leaflet` menempatkan `Unggah Berkas PDF atau Gambar` sebagai default dan opsi pertama, serta placeholder judul, label tautan, teks bantuan `#items-helper`, dan dropdown `Rasio Video` mengikuti tipe materi.
- Menyelaraskan warna peringatan pilih ulang berkas ke token `text-warning-text` pada `materials/_form.blade.php` dan `settings/edit.blade.php`, banner `unmappedItemErrors` ke `bg-danger-bg border-danger-border text-danger-text`, warna teks input baca-saja ke `text-slate-600`, dan `file:cursor-pointer` pada input berkas.
- Merapikan kalimat butir aksesibilitas dan UX pada catatan perubahan versi `1.1.9`.
- Memperbarui pengujian `test_material_store_validates_external_hosts_and_uploads()` pada `tests/Feature/PortalAndAdminTest.php` untuk memeriksa penolakan kombinasi silang `video`+Drive, `video`+`upload`, `leaflet`+YouTube, serta penerimaan `video`+YouTube (`aspect_ratio = portrait`).

## [1.1.9] - 2026-12-28
### Diperbaiki
- Menolak URL eksternal di luar Google Drive dan YouTube pada `MaterialController`, memblokir embed host sembarang di `MaterialItem::getEmbedUrlAttribute()`, serta menambah `referrerpolicy="strict-origin-when-cross-origin"` pada `iframe` pembaca materi.
- Mengumpulkan seluruh error lampiran `items.*` sebelum melempar `ValidationException`, memetakan state error di `materials/_form.blade.php` dengan `_uid` agar `removeItem()` tidak menghapus error baris lain, dan mereset `aspect_ratio` ke `auto` untuk lampiran non-YouTube.
- Memperketat validasi `target_url` inovasi terhadap spasi, baris baru, dan URL `http/https` tanpa host; mengganti `alpha_dash` ke `alpha_dash:ascii` untuk `qr_code` dan `username`; menambahkan `trim()` username; mengelompokkan `orWhere` pada pencarian kategori dan akun; mewajibkan password baru saat `current_password` terisi di profil; serta mencegah penutupan `confirm-modal` saat request hapus berjalan.
- Memperbaiki jam cetak PDF STARKES ke zona `Asia/Makassar` (`WITA`) tanpa mengubah timestamp UTC lama, membatasi tahun filter laporan (`2020` hingga tahun depan), dan melewati loop tren harian pada `AnalyticsService::getMetrics(..., false)` agar laporan tidak timeout pada rentang panjang.
- Menambahkan penanda `(Nonaktif)` pada kategori dan materi di laporan STARKES, baris Total pada Tabel B dan C, dukungan logo kustom dari `settings['logo_path']` pada pratinjau dan PDF, aturan paginasi tabel PDF A4 (`thead`/`tfoot`/`tr`), peringatan saat `end_date < start_date`, serta format ribuan Indonesia (`number_format`).

### Diubah
- Melengkapi pesan validasi Bahasa Indonesia pada `MaterialController`, `CategoryController` (aturan disatukan ke `validateCategory()`), `InnovationController`, `UserController`, `ProfileController`, dan `SettingController`.
- Memperbaiki aksesibilitas form: menghubungkan `items-helper` lewat `aria-describedby`, memberi tanda wajib `*` dan `aria-required` pada lampiran, menyamakan tombol `Hapus Baris` ke `min-h-11` dengan label unik, menambah `:aria-pressed` pada 5 tombol mata password, `autocapitalize="none"` pada `qr_code`/`username`/`target_url`, serta hanya memasang `aria-invalid="true"` saat field galat.
- Memperbaiki UX form dan laporan: menambah pengingat pilih ulang berkas upload materi dan logo, tombol pilih berkas `file:min-h-11 file:px-4`, helper `isYoutubeUrl()` berbasis `new URL()`, peringatan unggah video pada mode `upload`, penanda `(Nonaktif)` pada dropdown kategori dan inovasi, `@pageshow.window="submitting = false"` di 13 form, serta `<caption class="sr-only">` dan `scope="col"` pada tabel laporan STARKES.
- Menambahkan 3 pengujian validasi form materi, form admin lain, dan filter laporan ekstrem pada `tests/Feature/PortalAndAdminTest.php`.

## [1.1.8] - 2026-12-28
### Diubah
- Menyesuaikan tata letak responsif dan safe-area pada 8 tahap halaman (`adapt`): notch header dan footer publik dengan ruang bawah widget `a11y-sinjaikab`, `width`/`height` anti-CLS pada logo dan SVG hero, strip geser horizontal `snap-x` multi-lampiran dan `max-h-[75dvh]` di pembaca materi, `autocapitalize="none"` serta `enterkeyhint` pada pencarian/login, `Escape` drawer sidebar admin, `min-w-0` grid filter katalog, kop laporan `flex-col sm:flex-row`, dan tombol kartu mobile admin seragam `min-h-11`.
- Memperjelas microcopy pada 8 tahap halaman (`clarify`): subjudul Portal PKRS, tombol `Login Petugas`, `kali ditonton` untuk video dan `kali dibaca` untuk leaflet, tombol dinamis `Buka Video`/`Buka Dokumen`, `Reset Filter`, `aria-live="polite"`, judul `Login Petugas PKRS`, label periode KPI 14 hari vs kumulatif di dasbor admin, langkah pemulihan akun inovasi kosong, `aria-label` `(tab baru)` dan tombol mobile materi, pesan halaman tidak ditemukan `(404)` QR Code, serta awalan `Contoh:` pada placeholder.
- Menghapus adverbia `secara luas` dan `secara` pada `DESIGN.md`, `.impeccable/design.json`, dan `CHANGELOG.md`.

## [1.1.7] - 2026-12-28
### Ditambahkan
- Memasang widget aksesibilitas `a11y-sinjaikab` di layout publik (`layouts/app.blade.php`) yang dipin ke commit `34e27e2fa7a8aee93c9bafe207ffcd534f8af24b` dengan SRI `sha384`, `crossorigin="anonymous"`, posisi `bottom-left`, warna `#065f46`, dan bahasa `id`.
- Menambah skip-link `"Lewati ke konten utama"` menuju `#main-content` pada layout publik dan admin.
- Menambah dokumentasi sistem desain `DESIGN.md` dan sidecar `.impeccable/design.json` yang menangkap token `@theme`, tipografi, bentuk, komponen, dan aturan elevasi.

### Diperbaiki
- Memperbaiki scope Alpine `submitting` yang mati pada `<form>` create/edit di `materials`, `innovations`, `categories`, dan `users`, serta menambah pencegahan klik ganda pada `confirm-modal`, tombol `toggle-status`, dan `logout`.
- Mencegah injeksi JS pada `x-data` lewat `old('type')` di `materials/_form` dan `old('role')` di `users/_form` menggunakan `Js::from`.
- Memetakan error lampiran `items.*` inline per baris dan kolom (`_uid`, `aria-invalid`, `aria-describedby`, `role="alert"`), memindahkan fokus ke `Tambah Lampiran` saat baris dihapus, serta memperbaiki checkbox `is_active`/`is_external` yang tercentang ulang saat validasi gagal lewat hidden input `0`.
- Menjaga slug `ikan-lele` agar kunci `target_url` tidak lepas saat judul diubah admin inovasi, dan mengganti deteksi host `str_contains` di `MaterialItem` dengan `hasHost()` berbasis `parse_url`.
- Menormalisasi `qr_code` ke huruf kecil sebelum validasi `unique` di `CategoryController`, menambah `session()->regenerate()` setelah ganti password di `ProfileController`, menangani tanggal invalid di `ReportController`, dan mengelompokkan `orWhere` di `ActivityLogController`.
- Memperbaiki label aksesibel `<select>` filter materi admin dan kategori publik, `aria-describedby` pada `confirm-modal`, `autocomplete` password, `placeholder-slate-500` beranda IKAN LELE, dan `aria-label` unik pada tombol `Buka Inovasi`.

### Diubah
- Memperbarui pratinjau QR Code (`QrCodeController` dan `admin/qr/preview.blade.php`) dengan peringatan kategori nonaktif (`404`), teks tautan tujuan akhir, dan tombol salin tautan QR tanpa menambah statistik `qr_scan`.
- Menyelaraskan `type="search"`, tombol `Reset` kondisional, `tabular-nums` pada angka/tanggal/IP/urutan, `break-all` pada URL dasbor inovasi, serta tanda wajib `*` dan `focus-visible:ring-2` input berkas.
- Menyesuaikan `Content-Security-Policy-Report-Only` pada `SecurityHeaders` untuk `https://cdn.jsdelivr.net` (`script-src`, `font-src`) dan `https://sinjaikab.go.id` (`connect-src`).
- Memperkecil `public/images/logo.png` dari `512×512` (`109 KB`) menjadi `256×256` (`44 KB`, `optipng -o7`), menghapus 3 inovasi dan 3 akun terkait dari `InnovationSeeder` dan `AdminUserSeeder`, menghapus referensi mati `images/ikanlele.png`, serta merapikan prosa `CHANGELOG.md` versi `1.0.0–1.1.0`.

## [1.1.6] - 2026-12-28
### Ditambahkan
- Menambah focus trap, fokus awal ke tombol `Batal`, `aria-labelledby`, dan restore focus pada `resources/views/components/confirm-modal.blade.php`.
- Menambah header `Content-Security-Policy-Report-Only` pada `app/Http/Middleware/SecurityHeaders.php` dan memperluas uji otorisasi `innovation_admin` pada `tests/Feature/PortalAndAdminTest.php`.
- Menambah tampilan kartu ponsel (`md:hidden`) untuk `resources/views/admin/activity-logs/index.blade.php` dan aturan `prefers-reduced-motion: reduce` pada `resources/css/app.css`.

### Diubah
- Memisahkan `chart.js/auto` ke entry Vite `resources/js/admin-charts.js` yang membaca token `@theme` sehingga bundle JS publik turun dari `270.69 kB` ke `54.34 kB`.
- Menghapus bundel font `Instrument Sans` tak terpakai di `vite.config.js`, memangkas Google Fonts ke bobot `400;500;600`, dan meng-cache hitungan `VisitLog` footer selama 60 detik.
- Melengkapi `:title` pada `iframe` pembaca materi, `<label class="sr-only">` pencarian admin, `:id`/`:for` dinamis lampiran materi, `aria-invalid`/`aria-describedby`/`role="alert"` error form, `aria-controls` menu mobile, `aria-hidden="true"` pada 16 ikon SVG, serta fokus/ukuran sentuh toggle password dan status badge.
- Menyesuaikan `viewport-fit=cover`, `min-h-dvh`, safe-area inset, paginasi `320px`, kartu Super Admin dashboard, dan `print:border-0` laporan STARKES.
- Memperjelas modal konfirmasi hapus dengan nama objek, langkah pemulihan error kategori, empty state kosong vs hasil filter, helper text form, dan prosa `README.md` serta `CHANGELOG.md`.
- Menyelaraskan komponen `alert` dan `badge` ke token `@theme`, menghapus `<meta name="title">` duplikat, menghapus tag sosial pada halaman login `noindex`, dan menghapus logika upload `logo` mati di `InnovationController`.

## [1.1.5] - 2026-12-17
### Diubah
- Memulihkan `public/images/meta.png` (`1640x924`) dan menyesuaikan `og:image:width` serta `og:image:height` di `resources/views/layouts/app.blade.php`.

## [1.1.4] - 2026-12-17
### Diubah
- Memperbarui komposisi `public/images/meta.png` (`1200x630`) serta menambah `og:image:type`, `og:image:alt`, dan `twitter:image:alt` di `resources/views/layouts/app.blade.php`.

### Dihapus
- Menghapus `resources/views/welcome.blade.php` yang tidak terpakai.

## [1.1.3] - 2026-12-17
### Diubah
- Menambah `<link rel="canonical">`, `og:locale`, `og:site_name`, dan dimensi `og:image` (`1200x630`) di layout publik, menyelaraskan `og:url`, serta menetapkan `og:type` `article` pada detail materi.

## [1.1.2] - 2026-12-17
### Diubah
- Menyelaraskan token `@theme` di `resources/css/app.css`, spasi 4px, bobot tipografi, `tabular-nums`, teks UI, dan konfigurasi Chart.js pada halaman publik, login, komponen Blade, serta panel admin.
- Mengganti hero Portal PKRS (`portal-hero.svg`) dan IKAN LELE (`ikanlele-hero.svg`) ke SVG, memperbarui `meta.png` (`1200x630`), menghapus logo pada kartu, form, dan dasbor inovasi, serta menambah `autocomplete` di form login.

### Dihapus
- Menghapus `public/images/ikanlele.png` (`1.7 MB`) setelah `public/images/ikanlele-hero.svg` menggantikannya.

## [1.1.1] - 2026-12-16
### Ditambahkan
- Mencatat aktivitas login dan logout admin dengan objek `Autentikasi` pada Log Aktivitas.

### Diubah
- Menstandarkan `README.md` menjadi empat bagian: `Fitur Utama`, `Prasyarat Sistem`, `Langkah Instalasi`, dan `Perintah Operasional Utama`.

## [1.1.0] - 2026-12-16
### Ditambahkan
- Menambah halaman **Profil Akun** (`/admin/profile`) bagi Super Admin dan Admin Inovasi untuk memperbarui nama petugas serta mengganti kata sandi sendiri dengan verifikasi password saat ini.
- Menambah modul **Log Aktivitas** (`/admin/activity-logs`) khusus Super Admin beserta tabel `activity_logs` yang mencatat penambahan, pembaruan, perubahan status, dan penghapusan data oleh admin.

### Diubah
- Menambah `sticky top-0 z-20` dan `min-w-0` pada topbar panel admin agar tombol menu dan judul halaman rapi di ponsel dan tablet.

## [1.0.5] - 2026-12-16
### Keamanan
- Menambah middleware `SecurityHeaders` (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS), membatasi skema `url:http,https` pada tautan eksternal/media sosial, menolak URL *protocol-relative* pada inovasi, membatasi scope `existing_id` lampiran materi, dan menetapkan panjang minimal kata sandi 8 karakter.

### Diubah
- Merapikan footer mobile (statistik kunjungan, tombol login ringkas, `min-h-dvh`), menyederhanakan halaman login beserta meta tag, menyelaraskan judul/meta publik, merapikan kartu inovasi, hero/kartu IKAN LELE, katalog, detail materi, serta menyesuaikan aset `public/images/` (`logo.png`, `ikanlele.png`, `meta.png`).

## [1.0.4] - 2026-12-16
### Ditambahkan
- Menambah tombol hamburger navigasi pada header publik untuk layar ponsel agar header tetap satu baris.

## [1.0.3] - 2026-12-16
### Diubah
- Menyesuaikan `og:image` dan `twitter:image` ke `meta.png` serta memadatkan `meta_description` pada halaman publik.

## [1.0.2] - 2026-12-16
### Diubah
- Menyertakan aset terkompilasi `public/build` ke repositori Git untuk deployment produksi.

## [1.0.1] - 2026-12-16
### Diubah
- Menghapus kredensial awal admin serta menyesuaikan judul dan deskripsi umum Portal PKRS UPT RSUD Sinjai pada `README.md`.

## [1.0.0] - 2026-12-16
### Ditambahkan
- Membangun halaman depan Portal PKRS UPT RSUD Sinjai pada rute utama dengan daftar inovasi RSUD Sinjai serta modul IKAN LELE pada awalan rute `/ikanlele`.
- Menyediakan katalog publik materi edukasi dengan pencarian, filter kategori, filter tipe leaflet atau video, rasio video adaptif potret 9:16 dan lanskap 16:9, jumlah dibaca per materi, serta pembaca detail multi-lampiran.
- Menambah rute pendek QR Code `/ikanlele/q/{kode}` untuk portal utama dan tiap kategori beserta pencatatan kunjungan scan QR otomatis.
- Membangun panel admin berbasis peran Super Admin dan Admin Inovasi di `/admin` mencakup dasbor statistik, manajemen inovasi, manajemen kategori dan unduh QR Code PNG serta SVG, manajemen materi (unggah lokal atau tautan eksternal), manajemen pengguna, pengaturan portal, serta laporan PKRS STARKES berpratinjau PDF.
- Menyertakan seeder awal berisi 5 inovasi aktif, 26 kategori edukasi kesehatan, 140 materi dengan 142 lampiran, pengaturan instansi, dan akun admin PKRS.
