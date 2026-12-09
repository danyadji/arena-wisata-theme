# Folder aset gambar

Taruh gambar asli di folder ini. Tema otomatis memakainya bila nama file sesuai, tanpa perlu build ulang. Selama file belum ada, tema memakai placeholder SVG di folder ini.

## `hero/` foto besar

| Nama file | Dipakai di | Ukuran disarankan |
| --- | --- | --- |
| `hero1.jpg` | Hero beranda (sudah terpasang) | File saat ini 4992x3328 sebesar 1,8 MB, pertimbangkan kompres sebelum produksi |
| `hero2.jpg` | Hero halaman arsip pelatihan (sudah terpasang) | File saat ini 4032x3024 sebesar 3,2 MB, pertimbangkan kompres sebelum produksi |
| `hero-detail.jpg` | Hero halaman detail pelatihan | 1200x900 atau lebih besar |
| `pekerja-pendaftaran.jpg` | Panel kiri form pendaftaran | Persegi, minimal 580x580 |

Format yang didukung tema: `.jpg`, `.jpeg`, `.png`, `.webp`. Cukup sediakan satu file per nama. Nama `hero-arsip` tetap didukung sebagai cadangan bila `hero2` tidak ada.

## `kartu/` foto kartu cadangan

| Nama file | Dipakai di | Ukuran disarankan |
| --- | --- | --- |
| `foto-kartu-default.jpg` | Thumbnail kartu bila post tidak punya gambar unggulan | 800x800 |

Bila sebuah pelatihan punya Gambar Unggulan di dashboard, gambar itulah yang sebaiknya dipakai untuk kartu pelatihan tersebut.

## `logo/` logo resmi

| File | Isi | Status |
| --- | --- | --- |
| `logo-fresh-putih.png` | Wordmark putih transparan, 708x360 | Dipakai di navbar transparan dan footer |
| `logo-fresh-gelap.png` | Wordmark navy transparan, 708x360 | Dipakai di navbar berlatar putih |
| `logo-alpk3.png` | ALPK3 Indonesia transparan, 800x187 | Dipakai di footer kelompok Terdaftar di |
| `logo-iso9001.png` | ISO 9001:2015, 480x481 | Dipakai di footer kelompok Tersertifikasi |
| `logo-iso45001.png` | ISO 45001:2018, 480x481 | Dipakai di footer kelompok Tersertifikasi |
| `alpk3.png`, `iso1.png`, `iso2.png` | File sumber asli berukuran besar, 3 sampai 4 MB | Bahan pembuatan file olahan di atas |
| `logo2.png` | Wordmark putih berlatar abu, 2960x1344, 3,8 MB | File sumber pembuatan dua versi transparan Fresh Consultant |
| `logo1.png` | Biru polos `#1e4da8`, 302x156 | Hasil crop belum tepat, belum dipakai |

Navbar memakai logo putih saat transparan di atas hero dan logo gelap saat navbar berubah putih setelah scroll. Footer memakai logo putih Fresh Consultant, ALPK3 di dalam pill putih, dan kedua logo ISO di dalam lingkaran putih. Semua teks placeholder logo sudah diganti gambar asli.
