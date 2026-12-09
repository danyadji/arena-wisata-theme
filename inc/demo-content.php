<?php
/**
 * Data contoh untuk pengujian arsip, filter, dan pagination.
 * Impor lewat Tools > Data Contoh, atau panggil awm_seed_demo() dari WP-CLI.
 *
 * @package arena-wisata-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function awm_demo_items() {
	$items = array(
		array(
			'key'      => 'tkbt-tingkat-2',
			'title'    => 'TKBT Tingkat 2',
			'jenis'    => 'sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '2 - 4 September 2026',
			'cert'     => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'intro'    => 'TKBT Tingkat 2 membekali peserta dengan kemampuan mengawasi penerapan K3 di area kerja, mulai dari identifikasi bahaya sampai investigasi kecelakaan.',
			'topics'   => array( 'Peraturan dan standar K3', 'Identifikasi bahaya dan penilaian risiko', 'Prosedur kerja aman', 'Inspeksi dan audit K3', 'Investigasi kecelakaan kerja', 'Evaluasi dan ujian kompetensi' ),
			'detail'   => true,
		),
		array(
			'key'      => 'ahli-k3-umum',
			'title'    => 'Ahli K3 Umum',
			'jenis'    => 'sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '9 - 13 September 2026',
			'cert'     => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'intro'    => 'Ahli K3 Umum menyiapkan peserta menjadi personel K3 yang mampu menyusun kebijakan, prosedur, dan program pengendalian risiko di perusahaan.',
			'topics'   => array( 'Dasar hukum K3', 'Manajemen risiko', 'Sistem manajemen K3', 'Pemeriksaan kecelakaan', 'Audit internal K3' ),
		),
		array(
			'key'      => 'petugas-k3-konstruksi',
			'title'    => 'Petugas K3 Konstruksi',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Konstruksi',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '16 - 18 September 2026',
			'cert'     => 'Termasuk sertifikat pelatihan resmi Fresh Consultant.',
			'intro'    => 'Pelatihan ini membahas pengendalian risiko di proyek konstruksi, termasuk pekerjaan ketinggian, galian, dan penggunaan alat berat.',
			'topics'   => array( 'Bahaya pekerjaan konstruksi', 'Pengendalian risiko ketinggian', 'Pengamanan area galian', 'Inspeksi perancah', 'Tanggap darurat proyek' ),
		),
		array(
			'key'      => 'operator-forklift',
			'title'    => 'Operator Forklift',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Manufaktur',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Semarang',
			'tanggal'  => '23 - 25 September 2026',
			'cert'     => 'Termasuk sertifikat operator dan kartu kompetensi.',
			'intro'    => 'Operator Forklift melatih peserta mengoperasikan forklift dengan aman, termasuk pemeriksaan harian, kapasitas angkut, dan manuver di area sempit.',
			'topics'   => array( 'Pemeriksaan sebelum operasi', 'Kapasitas dan stabilitas beban', 'Teknik mengangkat dan memindahkan', 'Rambu lalu lintas gudang', 'Simulasi dan ujian praktik' ),
		),
		array(
			'key'      => 'teknisi-k3-listrik',
			'title'    => 'Teknisi K3 Listrik',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Energi',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '30 September - 2 Oktober 2026',
			'cert'     => 'Termasuk sertifikat pelatihan resmi Fresh Consultant.',
			'intro'    => 'Teknisi K3 Listrik membekali peserta dengan prosedur bekerja aman pada instalasi listrik bertegangan rendah sampai menengah.',
			'topics'   => array( 'Bahaya listrik dan efek pada tubuh', 'Loto dan isolasi energi', 'Alat pelindung diri listrik', 'Prosedur kerja bertegangan', 'Pertolongan pada sengatan listrik' ),
		),
		array(
			'key'      => 'ahli-k3-lingkungan-kerja',
			'title'    => 'Ahli K3 Lingkungan Kerja',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Lingkungan',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '7 - 9 Oktober 2026',
			'cert'     => 'Termasuk sertifikat pelatihan resmi Fresh Consultant.',
			'intro'    => 'Pelatihan ini membahas pengukuran dan pengendalian faktor lingkungan kerja seperti kebisingan, pencahayaan, suhu, dan kualitas udara.',
			'topics'   => array( 'Nilai ambang batas lingkungan', 'Pengukuran kebisingan dan pencahayaan', 'Ventilasi dan kualitas udara', 'Pengendalian debu dan uap', 'Pelaporan hasil pengukuran' ),
		),
		array(
			'key'      => 'auditor-smk3',
			'title'    => 'Auditor SMK3',
			'jenis'    => 'sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '14 - 16 Oktober 2026',
			'cert'     => 'Termasuk sertifikat auditor internal SMK3.',
			'intro'    => 'Auditor SMK3 melatih peserta merencanakan, melaksanakan, dan melaporkan audit sistem manajemen keselamatan dan kesehatan kerja.',
			'topics'   => array( 'Kriteria audit SMK3', 'Teknik wawancara dan observasi', 'Pengumpulan bukti objektif', 'Penulisan temuan', 'Rencana tindakan perbaikan' ),
		),
		array(
			'key'      => 'pemadam-kebakaran-kelas-d',
			'title'    => 'Pemadam Kebakaran Kelas D',
			'jenis'    => 'sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Surabaya',
			'tanggal'  => '21 - 23 Oktober 2026',
			'cert'     => 'Termasuk sertifikat pelatihan pemadaman kebakaran.',
			'intro'    => 'Pemadam Kebakaran Kelas D membahas penanganan kebakaran logam mudah terbakar yang memerlukan media pemadam khusus.',
			'topics'   => array( 'Segitiga api dan kelas kebakaran', 'Media pemadam untuk logam', 'Alat pemadam api ringan', 'Evakuasi dan koordinasi', 'Simulasi pemadaman' ),
		),
		array(
			'key'      => 'operator-crane',
			'title'    => 'Operator Crane',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Konstruksi',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Semarang',
			'tanggal'  => '28 - 30 Oktober 2026',
			'cert'     => 'Termasuk sertifikat operator dan kartu kompetensi.',
			'intro'    => 'Operator Crane melatih peserta mengoperasikan crane sesuai beban, radius kerja, dan kondisi lapangan.',
			'topics'   => array( 'Komponen dan kapasitas crane', 'Perhitungan beban dan rigging', 'Sinyal komunikasi kerja', 'Pemeriksaan harian', 'Simulasi pengoperasian' ),
		),
		array(
			'key'      => 'rigging-slinging',
			'title'    => 'Rigging dan Slinging',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Konstruksi',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Semarang',
			'tanggal'  => '4 - 6 November 2026',
			'cert'     => 'Termasuk sertifikat pelatihan rigging dan slinging.',
			'intro'    => 'Pelatihan ini membahas pemilihan sling, simpul, dan titik angkat yang aman untuk pengangkatan beban.',
			'topics'   => array( 'Jenis sling dan kapasitasnya', 'Inspeksi alat angkat', 'Simpul dan kait', 'Perhitungan sudut angkat', 'Praktik pengangkatan beban' ),
		),
		array(
			'key'      => 'bekerja-di-ketinggian',
			'title'    => 'Bekerja di Ketinggian',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Konstruksi',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '11 - 12 November 2026',
			'cert'     => 'Termasuk sertifikat pelatihan bekerja di ketinggian.',
			'intro'    => 'Pelatihan bekerja di ketinggian membahas pemilihan akses, sistem pengaman jatuh, dan prosedur penyelamatan.',
			'topics'   => array( 'Identifikasi bahaya ketinggian', 'Harness dan lanyard', 'Titik jangkar', 'Akses tangga dan perancah', 'Rescue di ketinggian' ),
		),
		array(
			'key'      => 'confined-space-entry',
			'title'    => 'Confined Space Entry',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Energi',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '18 - 20 November 2026',
			'cert'     => 'Termasuk sertifikat pelatihan confined space.',
			'intro'    => 'Confined Space Entry membahas prosedur masuk ruang terbatas, pengujian atmosfer, dan penyelamatan darurat.',
			'topics'   => array( 'Definisi dan bahaya ruang terbatas', 'Pengujian gas', 'Ventilasi dan izin kerja', 'Peran attendant', 'Simulasi penyelamatan' ),
		),
		array(
			'key'      => 'safety-officer-migas',
			'title'    => 'Safety Officer Migas',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Energi',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Balikpapan',
			'tanggal'  => '25 - 27 November 2026',
			'cert'     => 'Termasuk sertifikat pelatihan safety officer migas.',
			'intro'    => 'Safety Officer Migas menyiapkan peserta mengawasi operasi migas dengan risiko kebakaran, tekanan tinggi, dan bahan berbahaya.',
			'topics'   => array( 'Regulasi K3 migas', 'Bahaya operasi migas', 'Izin kerja panas', 'Deteksi gas dan api', 'Tanggap darurat anjungan' ),
		),
		array(
			'key'      => 'ahli-k3-kimia',
			'title'    => 'Ahli K3 Kimia',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Manufaktur',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '2 - 4 Desember 2026',
			'cert'     => 'Termasuk sertifikat pelatihan resmi Fresh Consultant.',
			'intro'    => 'Ahli K3 Kimia membahas identifikasi bahan kimia berbahaya, penyimpanan, dan penanganan tumpahan.',
			'topics'   => array( 'Lembar data keselamatan bahan', 'Klasifikasi bahan kimia', 'Penyimpanan dan kompatibilitas', 'Alat pelindung diri kimia', 'Penanganan tumpahan' ),
		),
		array(
			'key'      => 'ahli-k3-pertambangan',
			'title'    => 'Ahli K3 Pertambangan',
			'jenis'    => 'sertifikasi',
			'kategori' => 'Energi',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Banjarmasin',
			'tanggal'  => '9 - 11 Desember 2026',
			'cert'     => 'Termasuk sertifikat pelatihan resmi Fresh Consultant.',
			'intro'    => 'Ahli K3 Pertambangan membahas pengendalian risiko di tambang terbuka dan bawah tanah, termasuk ledakan, longsor, dan ventilasi.',
			'topics'   => array( 'Regulasi K3 pertambangan', 'Stabilitas lereng', 'Ventilasi tambang bawah tanah', 'Bahan peledak', 'Rencana tanggap darurat' ),
		),
		array(
			'key'      => 'p3k-tempat-kerja',
			'title'    => 'Pertolongan Pertama di Tempat Kerja (P3K)',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '15 - 16 September 2026',
			'cert'     => 'Termasuk sertifikat kehadiran pelatihan.',
			'intro'    => 'Pelatihan P3K membekali peserta menangani cedera ringan, perdarahan, luka bakar, dan kondisi darurat sebelum bantuan medis tiba.',
			'topics'   => array( 'Penilaian korban', 'Perdarahan dan luka', 'Luka bakar', 'Patah tulang', 'Evakuasi korban' ),
		),
		array(
			'key'      => 'keselamatan-kebakaran-dasar',
			'title'    => 'Keselamatan Kebakaran Dasar',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '22 - 23 September 2026',
			'cert'     => 'Termasuk sertifikat kehadiran pelatihan.',
			'intro'    => 'Pelatihan ini memperkenalkan pencegahan kebakaran, penggunaan alat pemadam api ringan, dan prosedur evakuasi kantor.',
			'topics'   => array( 'Penyebab kebakaran', 'Pencegahan di tempat kerja', 'Jenis alat pemadam', 'Praktik pemadaman', 'Jalur evakuasi' ),
		),
		array(
			'key'      => 'safety-patrol-inspeksi',
			'title'    => 'Safety Patrol dan Inspeksi',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '29 - 30 September 2026',
			'cert'     => 'Termasuk sertifikat kehadiran pelatihan.',
			'intro'    => 'Peserta mempelajari cara menyusun jadwal patroli, mencatat temuan, dan menindaklanjuti perbaikan di area kerja.',
			'topics'   => array( 'Tujuan inspeksi K3', 'Daftar periksa area kerja', 'Teknik observasi', 'Pelaporan temuan', 'Tindak lanjut perbaikan' ),
		),
		array(
			'key'      => 'pengelolaan-bahan-kimia-b3',
			'title'    => 'Pengelolaan Bahan Kimia B3',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'Lingkungan',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Surabaya',
			'tanggal'  => '6 - 7 Oktober 2026',
			'cert'     => 'Termasuk sertifikat kehadiran pelatihan.',
			'intro'    => 'Pelatihan ini membahas penyimpanan, pelabelan, dan penanganan bahan berbahaya dan beracun di gudang maupun area produksi.',
			'topics'   => array( 'Simbol dan label B3', 'Penyimpanan aman', 'Ventilasi gudang', 'Penanganan tumpahan', 'Limbah bahan kimia' ),
		),
		array(
			'key'      => 'safety-briefing-efektif',
			'title'    => 'Safety Briefing yang Efektif',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '13 Oktober 2026',
			'cert'     => 'Termasuk sertifikat kehadiran pelatihan.',
			'intro'    => 'Peserta mempelajari cara menyampaikan briefing keselamatan singkat yang jelas dan diingat oleh tim.',
			'topics'   => array( 'Struktur briefing', 'Penyampaian pesan bahaya', 'Demonstrasi singkat', 'Tanya jawab tim', 'Evaluasi pemahaman' ),
		),
		array(
			'key'      => 'penggunaan-apd',
			'title'    => 'Penggunaan APD yang Benar',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'Manufaktur',
			'metode'   => 'Online',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '20 Oktober 2026',
			'cert'     => 'Termasuk sertifikat kehadiran pelatihan.',
			'intro'    => 'Pelatihan ini membahas pemilihan, pemakaian, dan perawatan alat pelindung diri sesuai jenis pekerjaan.',
			'topics'   => array( 'Jenis APD dan fungsinya', 'Ukuran dan kenyamanan', 'Cara memakai helm dan harness', 'Perawatan APD', 'Penggantian komponen' ),
		),
		array(
			'key'      => 'ergonomi-tempat-kerja',
			'title'    => 'Ergonomi di Tempat Kerja',
			'jenis'    => 'non-sertifikasi',
			'kategori' => 'K3 & Safety',
			'metode'   => 'Tatap Muka (Offline)',
			'kota'     => 'Yogyakarta',
			'tanggal'  => '27 - 28 Oktober 2026',
			'cert'     => 'Termasuk sertifikat kehadiran pelatihan.',
			'intro'    => 'Pelatihan ergonomi membahas penataan stasiun kerja dan teknik angkat beban untuk mengurangi keluhan otot.',
			'topics'   => array( 'Postur kerja', 'Penataan meja dan kursi', 'Teknik mengangkat beban', 'Peregangan di tempat kerja', 'Identifikasi keluhan otot' ),
		),
	);

	return $items;
}

function awm_demo_join( $items ) {
	if ( count( $items ) < 2 ) {
		return implode( '', $items );
	}

	$last = array_pop( $items );

	return implode( ', ', $items ) . ' dan ' . $last;
}

/**
 * Susun konten dan meta pelatihan contoh.
 *
 * @param array<string, mixed> $item Data contoh.
 * @return array<string, string>
 */
function awm_demo_payload( $item ) {
	$online = 'Online' === $item['metode'];
	$topics = $item['topics'];

	if ( ! empty( $item['detail'] ) ) {
		$modules = "Kelompok Dasar\n- Peraturan dan standar K3 | 4 JP\n- Identifikasi bahaya dan penilaian risiko | 4 JP\n- Keselamatan kerja di ketinggian | 2 JP\nKelompok Inti\n- Prosedur kerja aman | 4 JP\n- Inspeksi dan audit K3 | 4 JP\n- Investigasi kecelakaan kerja | 4 JP\nKelompok Penunjang\n- Komunikasi keselamatan | 2 JP\n- Evaluasi dan ujian kompetensi | 4 JP";
	} else {
		$modules = "Kelompok Dasar\n- {$topics[0]} | 4 JP\n- {$topics[1]} | 2 JP\nKelompok Inti\n- {$topics[2]} | 4 JP\n- {$topics[3]} | 2 JP\nKelompok Penunjang\n- {$topics[4]} | 2 JP\n- Konsultasi penerapan di tempat kerja | 2 JP";
	}

	$fasilitas = array(
		'Modul dan materi pelatihan',
		$online ? 'Rekaman sesi pembelajaran' : 'Konsumsi selama pelatihan',
		'Sertifikat pelatihan',
		'Akses tanya jawab dengan instruktur',
	);

	$jadwal = array(
		$item['tanggal'] . ' | ' . ( $online ? 'Zoom Meeting' : 'Fresh Consultant Training Center' ) . ' | ' . $item['kota'],
		'12 - 14 Oktober 2026 | ' . ( $online ? 'Zoom Meeting' : 'Fresh Consultant Training Center' ) . ' | ' . $item['kota'],
	);

	return array(
		'content'  => '<p>' . $item['intro'] . '</p><p>Materi inti mencakup ' . awm_demo_join( $topics ) . '.</p>',
		'excerpt'  => $item['intro'],
		'modul'    => $modules,
		'syarat'   => "Minimal pendidikan SMA/SMK atau sederajat\nBerusia minimal 18 tahun\nSehat jasmani dan rohani\nMembawa fotokopi KTP dan ijazah",
		'fasilitas' => implode( "\n", $fasilitas ),
		'method'   => "Ceramah interaktif\nStudi kasus\nDiskusi kelompok\nLatihan dan simulasi\nEvaluasi akhir",
		'jadwal'   => implode( "\n", $jadwal ),
	);
}

/**
 * Impor data contoh. Aman dijalankan berulang: pelatihan dikenali dari _awm_demo_key.
 *
 * @return array{created: int, skipped: int}
 */
function awm_seed_demo() {
	$created = 0;
	$skipped = 0;

	$jenis_terms = array();
	foreach ( array( 'Sertifikasi' => 'sertifikasi', 'Non Sertifikasi' => 'non-sertifikasi' ) as $name => $slug ) {
		$term = term_exists( $slug, 'jenis_pelatihan' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'jenis_pelatihan', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$jenis_terms[ $slug ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
		}
	}

	$kategori_terms = array();
	foreach ( array( 'K3 & Safety', 'Konstruksi', 'Energi', 'Manufaktur', 'Lingkungan' ) as $name ) {
		$slug = sanitize_title( $name );
		$term = term_exists( $slug, 'kategori_pelatihan' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'kategori_pelatihan', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$kategori_terms[ $name ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
		}
	}

	$index = 0;
	foreach ( awm_demo_items() as $item ) {
		$index++;

		$existing = get_posts(
			array(
				'post_type'      => 'pelatihan',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_awm_demo_key',
				'meta_value'     => $item['key'],
			)
		);

		if ( $existing ) {
			$skipped++;
			continue;
		}

		$payload = awm_demo_payload( $item );
		$post_id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'pelatihan',
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_content' => $payload['content'],
					'post_excerpt' => $payload['excerpt'],
					'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '2026-11-30 08:00:00' ) - ( $index * DAY_IN_SECONDS ) ),
					'menu_order'   => $index,
				)
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, '_awm_demo_key', $item['key'] );
		update_post_meta( $post_id, '_awm_tanggal', $item['tanggal'] );
		update_post_meta( $post_id, '_awm_metode', $item['metode'] );
		update_post_meta( $post_id, '_awm_lokasi', $item['kota'] );
		update_post_meta( $post_id, '_awm_sertifikat', $item['cert'] );
		update_post_meta( $post_id, '_awm_modul', $payload['modul'] );
		update_post_meta( $post_id, '_awm_persyaratan', $payload['syarat'] );
		update_post_meta( $post_id, '_awm_fasilitas', $payload['fasilitas'] );
		update_post_meta( $post_id, '_awm_metode_pelatihan', $payload['method'] );
		update_post_meta( $post_id, '_awm_jadwal', $payload['jadwal'] );

		if ( isset( $jenis_terms[ $item['jenis'] ] ) ) {
			wp_set_object_terms( $post_id, array( $jenis_terms[ $item['jenis'] ] ), 'jenis_pelatihan' );
		}

		if ( isset( $kategori_terms[ $item['kategori'] ] ) ) {
			wp_set_object_terms( $post_id, array( $kategori_terms[ $item['kategori'] ] ), 'kategori_pelatihan' );
		}

		$created++;
	}

	awm_seed_pages();
	awm_seed_menus();
	awm_seed_permalinks();

	update_option( 'awm_demo_seeded', time() );

	return array(
		'created' => $created,
		'skipped' => $skipped,
	);
}

function awm_seed_pages() {
	$pages = array(
		'beranda'       => array(
			'title'   => 'Beranda',
			'content' => '',
		),
		'tentang-kami'  => array(
			'title'   => 'Tentang Kami',
			'content' => '<p>Perusahaan yang bergerak di bidang jasa, yang salah satu bidangnya adalah konsultan dan peningkatan kualitas Sumber Daya Manusia (SDM) yang dimiliki oleh sebuah Perusahaan / Lembaga / Organisasi, yang meliputi bidang Pertambangan, Industri, Lembaga Pemerintahan dan Swasta maupun organisasi lainnya yang terkait.</p><p>Pada bidang pelatihan, kami mampu melaksanakan berbagai bidang kejuruan sesuai yang dikehendaki oleh sebuah Perusahaan / Lembaga / Organisasi yang memerlukan, baik secara publik maupun in-house, sebagaimana yang terdapat dalam daftar program tahunan yang kami tawarkan. Kami yakin bahwa lembaga kami akan mampu memberikan hasil yang terbaik, karena lembaga kami didukung oleh para tenaga ahli yang sangat berpengalaman di bidangnya, baik secara teoritis maupun praktis, serta dengan dijalinnya kerja sama dengan sejumlah staf pengajar dari berbagai Perguruan Tinggi, baik di Yogyakarta maupun kota lainnya. Sebagai sebuah lembaga yang memperhatikan perkembangan ilmu pengetahuan dan teknologi ke depan, kami memiliki visi dan misi yang jelas dan terarah.</p><h2>Visi</h2><p>Menjadi Training Provider yang berkualitas, handal dan terbaik.</p><h2>Misi</h2><ol><li>Membangun kelembagaan yang solid dan profesional.</li><li>Melakukan inovasi dengan mengikuti perkembangan ilmu pengetahuan dan teknologi.</li><li>Memberikan jasa yang tepat guna dan berkualitas tinggi.</li><li>Membangun jaringan kerja seluas-luasnya, dengan berpegang pada profesionalisme yang tinggi.</li></ol>',
		),
		'kontak'        => array(
			'title'   => 'Kontak',
			'content' => '<p>Kantor: No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162.</p><p>Telepon: (0274) 422-1986<br>Email: fresh_consultant@yahoo.com</p>',
		),
		'pendaftaran'   => array(
			'title'   => 'Pendaftaran',
			'content' => '',
		),
	);

	$ids = array();

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );

		if ( $existing instanceof WP_Post ) {
			$ids[ $slug ] = (int) $existing->ID;
			continue;
		}

		$page_id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page['title'],
					'post_name'    => $slug,
					'post_content' => $page['content'],
				)
			)
		);

		if ( ! is_wp_error( $page_id ) ) {
			$ids[ $slug ] = (int) $page_id;
		}
	}

	if ( isset( $ids['beranda'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['beranda'] );
	}
}

function awm_seed_menus() {
	$menu_name = 'Menu Utama';
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu->term_id;
	}

	if ( is_wp_error( $menu_id ) || ! $menu_id ) {
		return;
	}

	$items = wp_get_nav_menu_items( $menu_id );

	if ( ! $items ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'Beranda',
				'menu-item-url'    => home_url( '/' ),
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			)
		);

		$tentang = get_page_by_path( 'tentang-kami' );
		if ( $tentang instanceof WP_Post ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => 'Tentang Kami',
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $tentang->ID,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		$pelatihan_id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'Pelatihan',
				'menu-item-url'    => awm_archive_url(),
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			)
		);

		if ( ! is_wp_error( $pelatihan_id ) ) {
			foreach ( array(
				'Sertifikasi'     => 'sertifikasi',
				'Non Sertifikasi' => 'non-sertifikasi',
			) as $label => $slug ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $label,
						'menu-item-url'       => add_query_arg( 'jenis', $slug, awm_archive_url() ),
						'menu-item-type'      => 'custom',
						'menu-item-parent-id' => $pelatihan_id,
						'menu-item-status'    => 'publish',
					)
				);
			}
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Artikel', 'arena-wisata-theme' ),
				'menu-item-url'    => awm_artikel_url(),
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			)
		);

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Aktivitas', 'arena-wisata-theme' ),
				'menu-item-url'    => awm_aktivitas_url(),
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			)
		);

		foreach ( array( 'kontak' ) as $slug ) {
			$page = get_page_by_path( $slug );
			if ( ! $page instanceof WP_Post ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $page->post_title,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page->ID,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}
	}

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

function awm_seed_permalinks() {
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	flush_rewrite_rules( false );
}

function awm_render_demo_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$seeded = get_option( 'awm_demo_seeded' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Data Contoh Arena Wisata', 'arena-wisata-theme' ); ?></h1>
		<p><?php esc_html_e( 'Alat ini membuat 22 pelatihan contoh, halaman dasar, dan menu. Aman dijalankan berulang: data yang sudah ada tidak diduplikasi.', 'arena-wisata-theme' ); ?></p>

		<?php if ( isset( $_GET['awm_seeded'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Data contoh selesai diimpor.', 'arena-wisata-theme' ); ?></p>
			</div>
		<?php elseif ( $seeded ) : ?>
			<div class="notice notice-info">
				<p><?php echo esc_html( sprintf( __( 'Data contoh terakhir diimpor pada %s.', 'arena-wisata-theme' ), wp_date( 'j M Y H:i', (int) $seeded ) ) ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'awm_seed_demo' ); ?>
			<input type="hidden" name="action" value="awm_seed_demo">
			<?php submit_button( __( 'Impor data contoh', 'arena-wisata-theme' ) ); ?>
		</form>
	</div>
	<?php
}

function awm_register_demo_page() {
	add_management_page(
		__( 'Data Contoh Arena Wisata', 'arena-wisata-theme' ),
		__( 'Data Contoh Arena', 'arena-wisata-theme' ),
		'manage_options',
		'awm-demo',
		'awm_render_demo_page'
	);
}
add_action( 'admin_menu', 'awm_register_demo_page' );

function awm_handle_seed_demo() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk menjalankan alat ini.', 'arena-wisata-theme' ) );
	}

	check_admin_referer( 'awm_seed_demo' );

	awm_seed_demo();

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'        => 'awm-demo',
				'awm_seeded'  => '1',
			),
			admin_url( 'tools.php' )
		)
	);
	exit;
}
add_action( 'admin_post_awm_seed_demo', 'awm_handle_seed_demo' );
