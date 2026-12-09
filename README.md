# Arena Wisata Theme

Tema WordPress klasik untuk Fresh Consultant (PT Fresh Galang Mandiri), penyedia pelatihan dan sertifikasi K3 di Yogyakarta. Tema ini mengimplementasikan tiga desain: daftar program pelatihan (Design1.2), detail pelatihan (Design1.1), dan pendaftaran pelatihan bertahap (Design1.3).

![Tampilan depan tema](screenshot.png)

## Arah desain

Design Read: katalog pelatihan K3 untuk pembeli korporat dan perorangan. Tenang, hierarkis, fokus pada isi, satu aksen biru, gerak hanya sebagai umpan balik atas aksi pengguna.

Dial: ENERGY 1 / RHYTHM 2 / MOTION 2.

Alasan keputusan visual:

- Kontrol pill (tombol dan chip filter) dengan permukaan 12 sampai 20px mengikuti DESIGN.md.
- Gradasi navy hanya dipakai pada panel pendaftaran dan footer sebagai penanda merek, bukan dekorasi umum.
- Kartu katalog seragam karena isinya daftar produk yang sebanding. Hierarki datang dari urutan judul, pill metode, dan tanggal.
- Animasi AOS hanya pada hero dan grid kartu, sekali jalan, sesuai PRD.
- Palet dibatasi token DESIGN.md: navy, primary, warna netral, success, danger.

## Persyaratan

- WordPress 6.x
- PHP 8.0 atau lebih baru
- Koneksi internet saat halaman dimuat. Font Inter, AOS, dan Toastify dimuat dari CDN (jsDelivr dengan versi terpin).
- Node.js hanya dibutuhkan bila Anda ingin mengubah gaya. Tema tetap bekerja penuh tanpa Node karena CSS hasil build sudah disertakan.

## Menjalankan Proyek dari Nol di Laptop Lain

Repositori ini berisi tema WordPress (`arena-wisata-theme`). WordPress dan database diinstall terpisah di tiap laptop, jadi clone repositori saja belum langsung menjadi situs yang berjalan. Langkah lengkapnya:

1. Install Laragon (Windows) atau XAMPP, lalu jalankan Apache dan MySQL.
2. Download WordPress 6.x dari wordpress.org, ekstrak ke folder web server, misalnya `C:\laragon\www\arena-wisata\wordpress`. Buat database baru (misalnya `arena-wisata`) lewat phpMyAdmin, lalu buka `http://localhost/arena-wisata/wordpress/wp-admin/install.php` dan selesaikan instalasi dengan judul situs dan akun admin pilihan Anda. Database dan akun admin ini hanya ada di laptop Anda, tidak ikut di GitHub.
3. Ambil tema ini ke dalam folder tema. Folder tujuan wajib bernama `arena-wisata-theme`:

   ```bash
   cd C:\laragon\www\arena-wisata\wordpress\wp-content\themes
   git clone https://github.com/danyadji/arena-wisata-theme.git arena-wisata-theme
   ```

   Alternatif tanpa Git: unduh ZIP dari GitHub lewat tombol Code, Download ZIP, ekstrak, lalu rename folder hasilnya menjadi `arena-wisata-theme` di dalam `wp-content/themes/`.
4. Aktifkan tema di wp-admin: Appearance, Themes, Arena Wisata Theme, Activate. Tidak perlu menjalankan npm karena CSS hasil build sudah ada di repositori.
5. Buka Settings, Permalinks, pilih Post name, lalu simpan. Di Apache Laragon permalink langsung bekerja. Bila menu-menu menampilkan error 404, simpan ulang pengaturan permalink sekali lagi.
6. Impor data contoh lewat Tools, Data Contoh, Impor data contoh. Ini membuat 22 pelatihan, halaman Beranda, Tentang Kami, Kontak, dan Pendaftaran, menu utama, dan menetapkan Beranda sebagai halaman depan. Penjelasan rincinya ada di bagian Data contoh.
7. Situs siap dibuka di `http://localhost/arena-wisata/wordpress/`. Untuk pembaruan tema nanti, jalankan `git pull` di dalam folder tema.

Catatan: gambar hero beranda, hero arsip pelatihan, logo navbar dan footer, serta ikon sosial sudah ada di repositori. Gambar unggulan per pelatihan belum terisi pada data contoh, jadi kartu pelatihan memakai placeholder yang sama sampai Gambar Unggulan ditambahkan di tiap pelatihan lewat dashboard. Bila tampilan polos tanpa gaya, pastikan clone lengkap, atau jalankan `npm install` lalu `npm run build` di folder tema bila Node.js tersedia.

## Cara install

1. Salin folder tema ke `wp-content/themes/`, atau unggah ZIP lewat Appearance, Themes, Add New, Upload Theme.
2. Aktifkan tema.
3. Buka Settings, Permalinks, pilih Post name, lalu simpan.
4. Buat halaman Beranda dan halaman dengan slug `pendaftaran`. Halaman slug `pendaftaran` otomatis memakai template `page-pendaftaran.php`. Atur Beranda sebagai halaman depan di Settings, Reading.
5. Buat menu dan tetapkan ke lokasi Menu Utama di Appearance, Menus. Struktur menu contoh: Beranda, Tentang Kami, Pelatihan dengan anak menu Sertifikasi dan Non Sertifikasi, Artikel, Aktivitas, Kontak.
6. Isi kontak dan tautan sosial di Appearance, Customize, Kontak dan Sosial. Ikon sosial selalu tampil di footer. Tautan sementara mengarah ke situs resmi platform sampai URL profil Anda isi di Customizer. Nomor telepon, email, dan alamat memakai nilai bawaan bila Customizer masih kosong.

Tidak perlu menjalankan npm untuk memakai tema ini. `assets/css/app.css` adalah hasil build dan ikut di dalam ZIP.

## Data contoh

Impor cepat: buka Tools, Data Contoh, lalu klik Impor data contoh. Impor aman dijalankan berulang karena pelatihan dikenali dari meta `_awm_demo_key` sehingga tidak ganda. Hasilnya 22 pelatihan (15 Sertifikasi, 7 Non Sertifikasi), halaman Beranda dan Pendaftaran, halaman dasar lain, menu utama, dan halaman depan. Alternatif lewat WP-CLI: panggil `awm_seed_demo()` setelah tema aktif.

Membuat pelatihan sendiri: buka Pelatihan, Tambah Baru. Isi judul sebagai nama pelatihan, konten sebagai tentang pelatihan, ringkasan untuk kartu, dan gambar unggulan bila ada. Tetapkan taksonomi:

- Jenis Pelatihan: Sertifikasi atau Non Sertifikasi
- Kategori Pelatihan: K3 & Safety, Konstruksi, Energi, Manufaktur, Lingkungan

Meta box Detail Pelatihan (tanpa plugin):

| Kolom | Isi | Catatan |
| --- | --- | --- |
| Tanggal pelaksanaan | Teks, contoh: 2 - 4 September 2026 | Tampil di bar info dan kartu |
| Metode | Online atau Tatap Muka (Offline) | Pill di kartu |
| Lokasi | Teks kota | |
| Teks badge sertifikat | Teks | Tampil di hero detail |
| Modul yang dipelajari | Area teks | Format di bawah |
| Persyaratan peserta | Area teks | Satu baris satu poin |
| Fasilitas | Area teks | Satu baris satu poin |
| Training Method | Area teks | Satu baris satu poin |
| Jadwal pelatihan | Area teks | Satu baris satu jadwal |

Format modul. Baris nama kelompok tanpa awalan, item diawali tanda hubung, jam pelajaran di akhir item:

```
Kelompok Dasar
- Materi pertama | 4 JP
- Materi kedua | 2 JP
Kelompok Inti
- Materi inti | 4 JP
```

Format jadwal. Satu baris berisi tanggal, tempat, dan kota yang diapit tanda pipe:

```
2 - 4 September 2026 | Hotel Grand Keisha | Yogyakarta
```

## Fitur dan efek

- Arsip: hero navy, pencarian, lima filter chip (Kategori, Metode, Sertifikasi, Lokasi, Urutkan) berbasis GET, dua grid terpisah dengan pagination independen (`hal_sert`, `hal_non`), dan keadaan kosong bila filter tidak cocok.
- Detail: hero dan bar info, tab lengket Overview sampai Jadwal dengan `aria-current`, accordion modul yang tetap berfungsi tanpa JavaScript, tabel jadwal yang dapat digulir horizontal di layar kecil, dan rekomendasi pelatihan lain.
- Form samping: enam isian wajib termasuk Pesan, validasi per isian, AJAX dengan status loading, toast sukses dan gagal, fallback POST tanpa JavaScript, nonce, honeypot, dan batas satu kiriman per menit per IP.
- Form bertahap: tiga langkah dengan progress bar, validasi per langkah, ringkasan di langkah ketiga, tombol Kembali mempertahankan isian, dan sukses mengirim lalu kembali ke langkah pertama.
- Pendaftaran tersimpan sebagai post privat bertipe `pendaftaran` di dashboard. Notifikasi email dikirim ke alamat email admin situs.
- Header: overlay transparan di arsip, berubah putih saat scroll. Menu HP memakai `details` native dengan submenu, dapat ditutup dengan Escape atau klik di luar, dan fokus kembali ke tombol menu.
- Animasi: AOS fade-up hanya pada hero dan grid kartu, sekali jalan. Semua motion menghormati `prefers-reduced-motion`.
- Aksesibilitas: label tampil di semua isian, pesan error terikat `aria-describedby`, target sentuh minimum 44px, dan kontras teks lolos WCAG AA.

## Library dan build CSS

| Library | Fungsi | Sumber |
| --- | --- | --- |
| Tailwind CSS v4 (CLI) | Utility CSS dari token DESIGN.md | npm, hasil build di `assets/css/app.css` |
| Google Fonts Inter | Tipografi | CDN Google Fonts |
| AOS 2.3.4 | Reveal hero dan grid kartu | jsDelivr, versi terpin |
| Toastify JS 1.12.0 | Toast sukses dan gagal pada form | jsDelivr, versi terpin |
| Vanilla JS | Form, accordion, tab, menu, header | `assets/js/` |

Perintah build:

```bash
npm install
npm run build   # sekali build untuk produksi, output assets/css/app.css ikut tercommit
npm run dev     # watch saat pengembangan
```

## Asumsi

- Langkah 2 (Data Kontak) dan langkah 3 (Konfirmasi Pendaftaran) form bertahap mengikuti pola langkah 1: gaya, validasi, dan tombol yang sama.
- Panel modul kedua pada Design1.1 tertulis "Kelompok Dasar" dua kali. Panel kedua diasumsikan "Kelompok Inti", panel ketiga "Kelompok Penunjang".
- Warna dan ukuran mengikuti token DESIGN.md yang berasal dari eyedropper desain.
- Aset asli (logo, foto hero, foto kartu, logo ALPK3 dan ISO) belum tersedia sebagai file utuh. Tema memakai placeholder yang jujur: wordmark teks "FC / Fresh Consultant", gambar SVG placeholder, teks "ALPK3 Indonesia", dan lingkaran teks "ISO" di footer. Folder penampung aset asli sudah disiapkan di `assets/images/hero/`, `assets/images/kartu/`, dan `assets/images/logo/` dengan panduan nama file di `assets/images/README.md`. Tema otomatis memakai foto dari folder hero dan kartu bila file dengan nama yang diharapkan tersedia.
- Halaman Beranda, Tentang Kami, Artikel, Aktivitas, dan Kontak memakai template dasar (`front-page.php`, `page.php`, `index.php`) karena tidak ada desain khusus untuk halaman itu.
- Ejaan pada desain diperbaiki: "Lengkapi data secara bertahap", "Masukkan", dan "perusahaan".

## Penggunaan AI

Catatan kerja harian disimpan di `AI-LOG.md`.

| Bagian | Dibantu AI | Yang saya kerjakan atau perbaiki sendiri |
| --- | --- | --- |
| Setup tema, CPT, taksonomi, meta box, data contoh (Tahap 1) | Draf registrasi CPT `pelatihan` dan `pendaftaran`, taksonomi, definisi meta box, dan generator 22 data contoh | Menguji di dashboard Laragon. Memperbaiki term taksonomi yang kosong pada data impor CLI. Memastikan menu Pelatihan muncul dan meta tersimpan |
| Tailwind, header, footer, tombol, container (Tahap 2) | Token warna dan komponen di `src/input.css`, header dengan status overlay, footer | Menemukan header overlay yang bertabrakan dengan utility Tailwind lalu memindahkannya ke kelas komponen. Memperbaiki overflow header pada lebar 1024px dan wordmark yang membungkus dua baris pada 360px |
| Halaman daftar / arsip (Tahap 3) | Hero, pencarian, lima filter chip, dua grid, pagination | Menemukan bug parameter `hal_sert` hilang saat pindah halaman dan memperbaikinya. Menguji semua filter, pencarian, dan pagination halaman 2 lewat browser |
| Halaman detail (Tahap 4) | Hero, bar info, tab, accordion, tabel jadwal, rekomendasi | Memperbaiki overflow horizontal di mobile dengan `min-w-0`. Menguji accordion, tab lengket, dan anchor jadwal |
| Form samping dan bertahap (Tahap 5) | Validasi client dan server, AJAX, toast, honeypot, rate limit, penyimpanan CPT | Menemukan atribut `data-awm-*` yang terbuang oleh helper tombol sehingga navigasi langkah mati, lalu memperbaikinya. Membuat Pesan wajib sesuai PRD termasuk validasi server. Menguji rate limit 429 dan alur tiga langkah sampai sukses |
| Animasi dan responsif (Tahap 6) | AOS pada hero dan grid, menu HP, status header saat scroll | Menguji enam lebar layar (320 sampai 1440px) dan menu mobile. Menambah penutupan menu dengan Escape untuk chip filter |
| README, AI-LOG, screenshot, uji ZIP (Tahap 7) | Draf dokumen dan skrip pengujian | Memverifikasi isi dokumen terhadap PRD, membersihkan data QA, dan menguji instalasi dari ZIP yang diekstrak ke folder tema lain |

### Bug nyata yang ditemukan

1. Pagination arsip kehilangan halaman. Penyebab: parameter `hal_sert` dan `hal_non` dihapus dari URL setelah override diterapkan di `awm_archive_url_with()`. Perbaikan: terapkan override setelah penghapusan. Hasil: tautan halaman 2 menjadi `?hal_sert=2` dan menampilkan 3 kartu terakhir.
2. Atribut data kosong terbuang. Penyebab: helper `awm_button()` melewatkan atribut bernilai string kosong sehingga `data-awm-submit`, `data-awm-next`, dan `data-awm-back` tidak pernah ter-render. Akibatnya navigasi langkah formulir dan status loading AJAX mati. Perbaikan: pertahankan atribut kosong yang memang disengaja.
3. Term taksonomi kosong pada data contoh. Penyebab: impor lewat CLI belum memanggil `awm_register_post_types()` sehingga `wp_insert_term()` gagal. Perbaikan: panggil registrasi sebelum operasi taksonomi dan perbaiki 22 post yang sudah terlanjur terimpor.
4. Header overlay tidak berubah saat scroll. Penyebab: utility `bg-transparent`, `bg-white`, dan `text-ink` saling bertabrakan dengan kelas komponen. Perbaikan: semua gaya status header dipindah ke kelas komponen `.awm-header` dan turunannya.
5. Overflow horizontal pada detail di mobile. Penyebab: kolom kiri tidak memiliki `min-w-0` sehingga konten tabel memaksa halaman melebar. Perbaikan: tambahkan `min-w-0` pada kolom utama.
6. Header melebar 8px pada 1024px. Penyebab: jarak menu 40px ditambah tombol Hubungi Kami melebihi lebar kontainer. Perbaikan: jarak menu `gap-5` dan `xl:gap-10` pada `header.php`.
7. Wordmark membungkus dua baris pada 360px. Penyebab: teks merek dapat menyusut bebas. Perbaikan: `whitespace-nowrap` pada wordmark dan tombol Menu menjadi ikon saja di bawah 390px dengan target sentuh tetap 44px.
