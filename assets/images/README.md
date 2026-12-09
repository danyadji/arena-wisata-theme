# Folder aset gambar

Taruh gambar asli di folder ini. Tema otomatis memakainya bila nama file sesuai, tanpa perlu build ulang. Selama file belum ada, tema memakai placeholder SVG di folder ini.

## `hero/` foto besar

| Nama file | Dipakai di | Ukuran disarankan |
| --- | --- | --- |
| `hero1.jpg` | Hero beranda (sudah terpasang) | File saat ini 4992x3328 sebesar 1,8 MB, pertimbangkan kompres sebelum produksi |
| `hero-arsip.jpg` | Hero halaman daftar pelatihan | 1600x900 atau lebih besar |
| `hero-detail.jpg` | Hero halaman detail pelatihan | 1200x900 atau lebih besar |
| `pekerja-pendaftaran.jpg` | Panel kiri form pendaftaran | Persegi, minimal 580x580 |

Format yang didukung tema: `.jpg`, `.jpeg`, `.png`, `.webp`. Cukup sediakan satu file per nama.

## `kartu/` foto kartu cadangan

| Nama file | Dipakai di | Ukuran disarankan |
| --- | --- | --- |
| `foto-kartu-default.jpg` | Thumbnail kartu bila post tidak punya gambar unggulan | 800x800 |

Bila sebuah pelatihan punya Gambar Unggulan di dashboard, gambar itulah yang sebaiknya dipakai untuk kartu pelatihan tersebut.

## `logo/` logo resmi

| File | Isi | Status |
| --- | --- | --- |
| `logo-fresh-putih.png` | Wordmark putih transparan, 708x360 | Dipakai di navbar transparan (beranda dan arsip) |
| `logo-fresh-gelap.png` | Wordmark navy transparan, 708x360 | Dipakai di navbar berlatar putih, termasuk beranda dan arsip sesudah scroll |
| `logo2.png` | Wordmark putih berlatar abu, 2960x1344, 3,8 MB | File sumber pembuatan dua versi transparan di atas |
| `logo1.png` | Biru polos `#1e4da8`, 302x156 | Hasil crop belum tepat, belum dipakai |

Navbar memakai logo putih saat transparan di atas hero dan logo gelap saat navbar berubah putih setelah scroll. Footer masih memakai wordmark teks FC. File yang masih dibutuhkan: logo ALPK3 Indonesia dan dua logo ISO.
