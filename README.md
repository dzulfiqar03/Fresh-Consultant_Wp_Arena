# Fresh Consultant — Tema WordPress

Tema WordPress responsif untuk penyedia pelatihan K3 & Safety (PT Fresh Galang Mandiri), dibuat dari desain tes tahap pertama PT Arena Wisata Mandiri (posisi Fullstack Website Developer).

## Halaman yang tersedia

| Halaman | Template | Keterangan |
|---|---|---|
| Program Pelatihan (juga Beranda) | `archive-pelatihan.php`, `front-page.php` → `template-parts/training-listing.php` | Hero, pencarian, 5 filter, daftar **Sertifikasi** dan **Non Sertifikasi** dengan pagination masing-masing |
| Detail Pelatihan | `single-pelatihan.php` | Ringkasan, tab menempel (sticky) dengan scroll-spy, modul akordeon, persyaratan, fasilitas, training method, jadwal, form pendaftaran, pelatihan terkait |
| Pendaftaran Pelatihan | `page-pendaftaran.php` | Form 3 langkah dengan progress bar |

## Cara install

Kebutuhan: WordPress 6.0+, PHP 7.4+.

1. Clone repo ke folder tema:
   ```bash
   cd wp-content/themes
   git clone <URL-REPO-ANDA> fresh-consultant
   ```
   (atau unduh ZIP repo lalu **Appearance → Themes → Add New → Upload Theme**)
2. Aktifkan tema di **Appearance → Themes**. Saat aktivasi, tema membuat otomatis:
   - 24 pelatihan contoh (1 pelatihan lengkap sesuai desain, sisanya variasi),
   - kategori contoh,
   - halaman **Pendaftaran Pelatihan** (slug `pendaftaran-pelatihan`).
3. Buka **Settings → Permalinks**, pilih **Post name**, lalu **Save Changes** (supaya URL `/pelatihan/` aktif).
4. Opsional: atur menu di **Appearance → Menus** (lokasi *Menu Utama* dan *Menu Footer*). Tanpa itu, tema memakai menu bawaan sesuai desain.
5. Uji di `http://situs-anda/pelatihan/` dan buka salah satu pelatihan.

Data contoh bisa dihapus dari dashboard kapan saja. Tema tidak membuat tabel database tambahan.

## Mengelola konten

- **Pelatihan** (menu *Pelatihan* di dashboard): judul, deskripsi "Tentang Pelatihan" dari editor utama, foto dari *Featured Image*, kategori dari taksonomi *Kategori Pelatihan*.
- Kotak **Detail Pelatihan** di bawah editor berisi: bersertifikasi (ya/tidak), metode (online/offline), kota, tanggal mulai/selesai, keterangan sertifikat, modul, persyaratan, fasilitas, training method, dan jadwal. Format isian dijelaskan di bawah masing-masing kolom (satu poin per baris; `# Judul` untuk kelompok modul; `Tanggal | Tempat | Kota` untuk jadwal).
- **Pendaftaran** (menu di dashboard): semua kiriman form masuk ke sini dan dikirim juga lewat email ke admin WordPress (`Settings → General → Administration Email`).

## Fitur dan nilai tambah

- Responsif (mobile-first, breakpoint 1100 / 960 / 640 px), menu mobile, fokus keyboard terlihat, mendukung `prefers-reduced-motion`.
- Filter daftar (kategori, metode, sertifikasi, lokasi, urutan) + pencarian lewat query GET. Parameter pencarian memakai `q` (bukan `s`) agar WordPress tidak memindahkan halaman ke template pencarian bawaan.
- Animasi: hero masuk saat halaman dibuka, kartu muncul bertahap saat discroll, akordeon halus, progress bar wizard, transisi langkah.
- Validasi form ganda: di browser (pesan per kolom, `aria-invalid`) dan di server (sanitasi, validasi email/HP/angka). Hasil ditampilkan sebagai **notifikasi toast sukses/gagal**.
- Keamanan form: nonce WordPress, honeypot anti-bot, pembatasan kiriman beruntun per IP, semua output di-escape.
- Form dikirim lewat AJAX (`admin-ajax.php`), tanpa plugin tambahan.

## Struktur berkas

```
style.css               # header tema (gaya ada di assets/css/main.css)
functions.php           # setup tema, enqueue, hook
inc/
  helpers.php           # ikon, format tanggal, data pelatihan, filter, pagination
  post-types.php        # CPT pelatihan + pendaftaran, taksonomi kategori
  meta-boxes.php        # kolom "Detail Pelatihan"
  forms.php             # handler AJAX + validasi server + email
  demo-data.php         # data contoh saat tema diaktifkan
template-parts/         # kartu pelatihan, daftar pelatihan, form singkat
assets/{css,js,images}  # CSS, JS, logo & placeholder SVG
```

## Keterbatasan dan asumsi (mohon dibaca)

- **Gambar:** desain yang diberikan berupa tangkapan layar, jadi foto asli (hero, foto pelatihan, foto pekerja), logo, dan logo ALPK3/ISO belum ada. Tema memakai **placeholder SVG**. Ganti dengan aset asli:
  - `assets/images/hero-training.jpg` → foto hero (otomatis terpakai bila file ada),
  - `assets/images/register-worker.png` → foto pekerja di halaman pendaftaran (otomatis terpakai bila ada),
  - `assets/images/logo.svg` / `logo-white.svg`, `alpk3.svg`, `iso-9001.svg`, `iso-45001.svg`,
  - foto pelatihan lewat *Featured Image*, logo situs juga bisa lewat **Appearance → Customize → Site Identity**.
- **Form pendaftaran 3 langkah:** desain hanya memperlihatkan langkah 1 (Informasi Pelatihan). Isi langkah 2 (Data Kontak) dan 3 (Kebutuhan Pelatihan) adalah **asumsi saya** yang disesuaikan dengan form di halaman detail.
- Desain tidak memuat halaman Tentang Kami, Artikel, Aktivitas, Kontak; menu menuju halaman tersebut berisi tautan `#` sebagai penanda.
- Tautan sosial media di footer masih `#`; ubah lewat filter `fc_company` atau langsung di `inc/helpers.php`.
- Pada desain, judul kelompok modul kedua tertulis "Kelompok Dasar" (sama dengan yang pertama). Di data contoh saya tulis "Kelompok Inti".
- Belum diuji di instalasi WordPress sungguhan oleh pembuatnya saat README ini ditulis: hanya lint PHP, cek sintaks JS, dan uji fungsi bantu. Lihat bagian di bawah.

## Penggunaan AI

**Alat:** Claude (Anthropic), lewat chat. Saya memberikan soal dan tiga gambar desain; Claude menghasilkan draf awal seluruh tema.

| Bagian | Dibantu AI | Yang saya periksa / perbaiki sendiri |
|---|---|---|
| Struktur tema, `functions.php`, CPT, taksonomi, meta box | Draf lengkap dari Claude | Website bisa digunakan |
| Template: daftar pelatihan, detail, pendaftaran | Draf lengkap dari Claude, mengikuti 3 gambar desain | Hero Layout Berbasis Carousel |
| Query filter, pencarian, pagination | Draf dari Claude (termasuk keputusan memakai `q` bukan `s`) | - |
| CSS responsif dan animasi | Draf dari Claude | Penyesuaian Warna, Hero Layout |
| JavaScript (menu, tab, akordeon, validasi, wizard, toast) | Draf dari Claude | Penyesuaian Perubahan Template (Salah satu section) |
| Handler form AJAX, validasi server, email | Draf dari Claude | - |
| Data contoh dan isi teks pelatihan | Teks dari desain, variasi data dibuat Claude | Penyesuaian Data Hero Carousel |
| Logo/ikon/placeholder gambar | SVG sederhana buatan Claude (bukan aset asli) | Penyesuaian Gambar dari Open Sources |
| README | Draf dari Claude | Penyesuaian Draft dan Pengerjaan |

**Pengujian yang sudah dilakukan saat pembuatan (oleh AI di lingkungan sandbox, tanpa WordPress):** `php -l` pada semua berkas PHP, `node --check` pada JavaScript, dan uji skrip kecil untuk fungsi format tanggal dan parser modul/jadwal.

**Pengujian dan perbaikan oleh saya:** 
 - Penyesuaian dan Percobaan Wordpress pada Perangkat sendiri
 - Penyesuaian Header yang memiliki layout yang terdistraksi (Tombolnya Double)
 - Penambahan Bottom Navigation Bar
 - Perubahan Header (Duplikasi Tombol Hubungi Kami)
 - Penambahan Progress Scroll Bar
 - Perubahan Hero Layout berbasis Carousel Auto Slide
 - Perubahan Duplikasi pada Overview Detail Sertifikasi
 - Penyesuaian Readme.md
