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

Saya mengerjakan tema ini sebagai proyek pretest dan memakai AI sebagai asisten untuk mempercepat penulisan bagian yang berulang, bukan untuk menggantikan keseluruhan pekerjaan. Keputusan kebutuhan, desain, isi, dan aset berasal dari saya berdasarkan PRD dan DESIGN.md dari panitia, ditambah contoh desain yang saya kumpulkan selama pengerjaan. Setiap hasil dari AI saya jalankan dan periksa dulu di Laragon serta browser, baru dinyatakan selesai bila tampil dan berfungsi benar.

### 1. Bagian yang dibantu AI

| Bagian | Hasil bantuan AI |
| --- | --- |
| Setup tema dan struktur data | Draf registrasi CPT `pelatihan`, `pendaftaran`, `artikel`, dan `aktivitas`, taksonomi, meta box pelatihan, Customizer kontak dan sosial, serta generator data contoh sebanyak 22 pelatihan, halaman, dan menu |
| Tampilan semua halaman | Draf template beranda, arsip dan detail pelatihan, pendaftaran bertahap, artikel, aktivitas, kontak, dan tentang kami. Token warna dan komponen Tailwind di `src/input.css` disusun dari DESIGN.md |
| Form dan keamanan | Logika validasi client dan server, AJAX, toast, nonce, honeypot, rate limit per menit, fallback tanpa JavaScript, dan penyimpanan sebagai post pendaftaran privat |
| Aset logo | Pemrosesan logo Fresh Consultant dari `logo2.png` menjadi versi transparan putih dan gelap, serta crop dan resize logo ALPK3 dan ISO memakai GD |
| Pengujian | Skrip Puppeteer untuk menguji filter dan pagination, kedua form, responsif pada lebar 320 sampai 1440px, menu mobile, mode tanpa JavaScript, dan status seluruh tautan internal |
| Dokumentasi | Draf README.md, AI-LOG.md, dan panduan instalasi termasuk cara menjalankan proyek dari nol di laptop lain |

### 2. Bagian yang diperbaiki setelah pengujian

Selama pengujian tiap tahap di dashboard dan browser, saya menemukan masalah berikut. Penyebabnya saya telusuri satu per satu, perbaikannya diterapkan, lalu saya uji ulang sampai bersih:

1. Pagination arsip kehilangan halaman. Penyebab: parameter `hal_sert` dan `hal_non` dihapus dari URL setelah override diterapkan di `awm_archive_url_with()`. Perbaikan: terapkan override setelah penghapusan. Hasil: tautan halaman 2 menjadi `?hal_sert=2` dan menampilkan 3 kartu terakhir.
2. Atribut data kosong terbuang. Penyebab: helper `awm_button()` melewatkan atribut bernilai string kosong sehingga `data-awm-submit`, `data-awm-next`, dan `data-awm-back` tidak pernah ter-render. Akibatnya navigasi langkah formulir dan status loading AJAX mati. Perbaikan: pertahankan atribut kosong yang memang disengaja.
3. Term taksonomi kosong pada data contoh. Penyebab: impor lewat CLI belum memanggil `awm_register_post_types()` sehingga `wp_insert_term()` gagal. Perbaikan: panggil registrasi sebelum operasi taksonomi dan perbaiki 22 post yang sudah terlanjur terimpor.
4. Header overlay tidak berubah saat scroll. Penyebab: utility `bg-transparent`, `bg-white`, dan `text-ink` saling bertabrakan dengan kelas komponen. Perbaikan: semua gaya status header dipindah ke kelas komponen `.awm-header` dan turunannya.
5. Overflow horizontal pada detail di mobile. Penyebab: kolom kiri tidak memiliki `min-w-0` sehingga konten tabel memaksa halaman melebar. Perbaikan: tambahkan `min-w-0` pada kolom utama.
6. Header melebar 8px pada 1024px. Penyebab: jarak menu 40px ditambah tombol Hubungi Kami melebihi lebar kontainer. Perbaikan: jarak menu `gap-5` dan `xl:gap-10` pada `header.php`.
7. Wordmark membungkus dua baris pada 360px. Penyebab: teks merek dapat menyusut bebas. Perbaikan: `whitespace-nowrap` pada wordmark dan tombol Menu menjadi ikon saja di bawah 390px dengan target sentuh tetap 44px.
8. Logo transparan tampil berlatar hitam. Penyebab: `imagecrop()` pada GD menghilangkan kanal alfa saat hasil olahan disimpan sebagai PNG. Perbaikan: konversi hasil crop ke truecolor dengan `imagesavealpha` sebelum disimpan, lalu verifikasi alfa sudut file.
9. Menu utama tertimpa saat ditata lewat CLI. Penyebab: `wp_update_nav_menu_item()` dengan argumen parsial menimpa judul dan URL semua item, termasuk menghilangkan induk submenu Sertifikasi dan Non Sertifikasi. Perbaikan: pulihkan seluruh item dengan argumen lengkap dari data sebelum kerusakan, termasuk parent submenu Pelatihan.
10. Konten AOS tidak terlihat tanpa JavaScript. Penyebab: CSS AOS menyembunyikan elemen `data-aos` dengan opacity 0 sampai animasi berjalan, dan tanpa JavaScript animasi itu tidak pernah terjadi. Perbaikan: tambah kelas `js` pada `<html>` lewat skrip inline kecil dan CSS yang memaksa semua `[data-aos]` tampil penuh bila kelas tersebut tidak ada.

### 3. Yang saya kerjakan dan tentukan sendiri

- Menyiapkan instalasi WordPress lokal di Laragon dan membuat repositori GitHub proyek.
- Menyediakan dan menaruh aset asli: foto `hero1.jpg` dan `hero2.jpg`, logo Fresh Consultant, logo ALPK3 Indonesia, serta logo ISO 9001:2015 dan ISO 45001:2018.
- Menentukan arah pengembangan lanjutan lewat brief dan contoh desain yang saya kumpulkan: navbar transparan dengan logo putih dan gelap, hero beranda dan arsip pelatihan, bentuk lencana footer pill dan lingkaran, pembuatan CPT Artikel dan Aktivitas, redesign halaman kontak, isi halaman Tentang Kami dari bahan yang saya upload, setiap tahap menu CPT di dashboard, sampai nama tema "DANY - Arena Wisata Theme".
- Menguji tampilan secara visual lewat screenshot dan melaporkan ketidaksesuaian yang saya lihat untuk diperbaiki, antara lain menu dashboard Artikel dan Aktivitas yang belum ada, penempatan gambar hero, bentuk kartu artikel, ukuran font halaman kontak yang berbeda, dan warna tombol kontak.
- Membuat artikel uji lewat dashboard, memeriksa hasil di browser, dan memutuskan file internal seperti DESIGN.md, PRD.md, dan AI-LOG.md tidak dipublikasikan ke GitHub.
