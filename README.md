# DANY - Arena Wisata Theme

Tema WordPress klasik untuk Fresh Consultant (PT Fresh Galang Mandiri), penyedia pelatihan dan sertifikasi K3 di Yogyakarta.

![Tampilan depan tema](screenshot.png)

## Cara Instalasi

Repositori ini berisi tema WordPress (`arena-wisata-theme`). WordPress dan database diinstall terpisah di tiap laptop, jadi clone repositori saja belum langsung menjadi situs yang berjalan.

Persyaratan:

- WordPress 6.x dengan PHP 8.0 atau lebih baru
- Laragon (Windows) atau XAMPP dengan Apache dan MySQL/MariaDB yang berjalan
- Koneksi internet saat halaman dimuat, karena font Inter, AOS, dan Toastify dimuat dari CDN (jsDelivr dengan versi terpin)
- Git untuk clone, atau unduh ZIP dari GitHub. Node.js hanya dibutuhkan bila Anda ingin mengubah gaya, tema tetap bekerja penuh tanpa Node karena CSS hasil build sudah ada di repositori

Langkah instalasi:

1. Install Laragon atau XAMPP, lalu jalankan Apache dan MySQL.
2. Download WordPress 6.x dari wordpress.org, ekstrak ke folder web server, misalnya `C:\laragon\www\arena-wisata\wordpress`. Buat database baru (misalnya `arena-wisata`) lewat phpMyAdmin, lalu buka `http://localhost/arena-wisata/wordpress/wp-admin/install.php` dan selesaikan instalasi dengan judul situs dan akun admin pilihan Anda. Database dan akun admin ini hanya ada di laptop Anda, tidak ikut di GitHub.
3. Ambil tema ini ke dalam folder tema. Folder tujuan wajib bernama `arena-wisata-theme`:

   ```bash
   cd C:\laragon\www\arena-wisata\wordpress\wp-content\themes
   git clone https://github.com/danyadji/arena-wisata-theme.git arena-wisata-theme
   ```

   Alternatif tanpa Git: unduh ZIP dari GitHub lewat tombol Code, Download ZIP, lalu ekstrak. Folder hasil ekstrak biasanya bernama `arena-wisata-theme-main`, rename folder itu menjadi `arena-wisata-theme`, lalu pindahkan ke dalam `wp-content/themes/`. Jangan sebarkan isi foldernya langsung ke folder `themes/`, karena WordPress membaca satu tema dari satu folder yang berisi `style.css`. Tema juga bisa dipasang lewat Appearance, Themes, Add New, Upload Theme dari ZIP tersebut.
4. Aktifkan tema di wp-admin: Appearance, Themes, DANY - Arena Wisata Theme, Activate. Tidak perlu menjalankan npm karena CSS hasil build sudah ada di repositori.
5. Buka Settings, Permalinks, pilih Post name, lalu simpan. Di Apache Laragon permalink langsung bekerja. Bila menu-menu menampilkan error 404, simpan ulang pengaturan permalink sekali lagi.
6. Impor data contoh lewat Tools, Data Contoh, Impor data contoh. Ini membuat 22 pelatihan (15 Sertifikasi dan 7 Non Sertifikasi), halaman Beranda, Tentang Kami, Kontak, dan Pendaftaran, menu utama, dan menetapkan Beranda sebagai halaman depan. Impor aman dijalankan berulang karena pelatihan dikenali dari meta `_awm_demo_key` sehingga tidak ganda.
7. Opsional: isi kontak dan tautan sosial di Appearance, Customize, Kontak dan Sosial. Ikon sosial selalu tampil di footer, tautan sementara mengarah ke situs resmi platform sampai URL profil Anda isi di Customizer. Nomor telepon, email, dan alamat memakai nilai bawaan bila Customizer masih kosong.
8. Situs siap dibuka di `http://localhost/arena-wisata/wordpress/`. Untuk pembaruan tema nanti, jalankan `git pull` di dalam folder tema.

Catatan instalasi:

- Gambar hero beranda (`hero1`), hero arsip pelatihan (`hero2`), logo navbar dan footer, serta ikon sosial sudah ada di repositori.
- Gambar unggulan per pelatihan belum terisi pada data contoh, jadi kartu pelatihan memakai placeholder yang sama sampai Gambar Unggulan ditambahkan di tiap pelatihan lewat dashboard.
- Bila tampilan polos tanpa gaya, pastikan clone lengkap, atau jalankan `npm install` lalu `npm run build` di folder tema bila Node.js tersedia. Perintah `npm run dev` tersedia untuk watch saat mengubah style.

## Penjelasan Penggunaan AI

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


### 2. Yang saya kerjakan dan tentukan sendiri

- Menyiapkan instalasi WordPress lokal di Laragon dan membuat repositori GitHub proyek.
- Menyediakan dan menaruh aset asli: foto `hero1.jpg` dan `hero2.jpg`, logo Fresh Consultant, logo ALPK3 Indonesia, serta logo ISO 9001:2015 dan ISO 45001:2018.
- Menentukan arah pengembangan lanjutan lewat brief dan contoh desain yang saya kumpulkan: navbar transparan dengan logo putih dan gelap, hero beranda dan arsip pelatihan, bentuk lencana footer pill dan lingkaran, pembuatan CPT Artikel dan Aktivitas, redesign halaman kontak, isi halaman Tentang Kami dari bahan yang saya upload, setiap tahap menu CPT di dashboard, sampai nama tema "DANY - Arena Wisata Theme".
- Menguji tampilan secara visual lewat screenshot dan melaporkan ketidaksesuaian yang saya lihat untuk diperbaiki, antara lain menu dashboard Artikel dan Aktivitas yang belum ada, penempatan gambar hero, bentuk kartu artikel, ukuran font halaman kontak yang berbeda, dan warna tombol kontak.
- Membuat artikel uji lewat dashboard, memeriksa hasil di browser, dan memutuskan file internal seperti DESIGN.md, PRD.md, dan AI-LOG.md tidak dipublikasikan ke GitHub.
