<?php
/**
 * Helper lintas template: ikon, tombol, meta pelatihan, filter, dan pagination.
 *
 * @package arena-wisata-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ikon SVG inline. Semua ikon memakai stroke 1.5 dan warna currentColor.
 */
function awm_icon( $name, $size = 20, $class = '' ) {
	$icons = array(
		'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8.4 12.2 2.4 2.4 4.8-5"/>',
		'calendar'     => '<rect x="3.5" y="5" width="17" height="15" rx="3"/><path d="M8 3v4M16 3v4M3.5 10h17"/>',
		'screen'       => '<rect x="3" y="4.5" width="18" height="12" rx="2.5"/><path d="M9 20.5h6M12 16.5v4"/>',
		'pin'          => '<path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'search'       => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'chevron-up'   => '<path d="m6 15 6-6 6 6"/>',
		'arrow-left'   => '<path d="M19 12H5"/><path d="m11 6-6 6 6 6"/>',
		'arrow-right'  => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'phone'        => '<path d="M6.4 3.5h3.1l1.5 4-2 1.5a12.4 12.4 0 0 0 6 6l1.5-2 4 1.5v3.1a2 2 0 0 1-2.2 2A17.3 17.3 0 0 1 4.4 5.7a2 2 0 0 1 2-2.2Z"/>',
		'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.8 6.6 8.2 6 8.2-6"/>',
		'menu'         => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'        => '<path d="m6 6 12 12M18 6 6 18"/>',
		'linkedin'     => '<path d="M6 9v9M6 5.5v.01M10 18v-5a2 2 0 0 1 4 0v5M10 9v9"/>',
		'instagram'    => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><path d="M17 7.2v.01"/>',
		'facebook'     => '<path d="M14.5 8H17V4.8h-2.5A4 4 0 0 0 10.5 9v2H8v3.2h2.5V21h3.2v-6.8h2.6l.5-3.2h-3.1V9.4c0-1 .3-1.4 1.3-1.4Z"/>',
		'youtube'      => '<rect x="2.5" y="5.5" width="19" height="13" rx="3.5"/><path d="m10.2 9.3 4.6 2.7-4.6 2.7V9.3Z"/>',
		'tiktok'       => '<path d="M14 4v9.5a3.5 3.5 0 1 1-3-3.46V13a1.5 1.5 0 1 0 1 1.4V4h2a4 4 0 0 0 4 3.5V10a6.5 6.5 0 0 1-4-1.3Z"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$size  = (int) $size;
	$class = trim( 'inline-block shrink-0 ' . $class );

	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $class ),
		$size,
		$icons[ $name ]
	);
}

/**
 * Nilai pengaturan Customizer dengan nilai bawaan dari data PRD.
 */
function awm_option( $key ) {
	$defaults = array(
		'awm_phone'     => '(0274) 422-1986',
		'awm_email'     => 'fresh_consultant@yahoo.com',
		'awm_address'   => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'awm_social_linkedin'  => '',
		'awm_social_instagram' => '',
		'awm_social_facebook'  => '',
		'awm_social_youtube'   => '',
		'awm_social_tiktok'    => '',
	);

	$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return get_theme_mod( $key, $default );
}

/**
 * URL halaman berdasarkan slug, dengan cadangan bila halaman belum ada.
 */
function awm_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );

	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return $fallback;
}

function awm_archive_url() {
	$url = get_post_type_archive_link( 'pelatihan' );

	return $url ? $url : home_url( '/?post_type=pelatihan' );
}

function awm_contact_url() {
	$url = awm_page_url( 'kontak' );

	if ( $url ) {
		return $url;
	}

	return 'mailto:' . awm_option( 'awm_email' );
}

/**
 * Meta pelatihan dengan nilai bawaan kosong.
 */
function awm_meta( $key, $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$value   = get_post_meta( $post_id, $key, true );

	return is_string( $value ) ? $value : '';
}

/**
 * Pecah textarea menjadi baris berisi. Baris kosong dibuang.
 *
 * @return string[]
 */
function awm_meta_lines( $key, $post_id = 0 ) {
	$raw = awm_meta( $key, $post_id );

	if ( '' === trim( $raw ) ) {
		return array();
	}

	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	$lines = array_map( 'trim', (array) $lines );

	return array_values( array_filter( $lines, 'strlen' ) );
}

/**
 * Modul belajar: baris tanpa awalan "-" adalah judul kelompok, baris "-" adalah item.
 * Item boleh memuat jam pelajaran setelah tanda pipa, contoh "- Materi | 4 JP".
 *
 * @return array<int, array{title: string, items: array<int, array{label: string, jp: string}>}>
 */
function awm_modules( $post_id = 0 ) {
	$raw = awm_meta( '_awm_modul', $post_id );

	if ( '' === trim( $raw ) ) {
		return array();
	}

	$groups = array();
	$lines  = preg_split( '/\r\n|\r|\n/', $raw );

	foreach ( (array) $lines as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		if ( str_starts_with( $line, '-' ) ) {
			if ( empty( $groups ) ) {
				$groups[] = array(
					'title' => __( 'Modul', 'arena-wisata-theme' ),
					'items' => array(),
				);
			}

			$item      = trim( ltrim( $line, '-' ) );
			$parts     = array_map( 'trim', explode( '|', $item, 2 ) );
			$last      = count( $groups ) - 1;
			$groups[ $last ]['items'][] = array(
				'label' => $parts[0],
				'jp'    => isset( $parts[1] ) ? $parts[1] : '',
			);
			continue;
		}

		$groups[] = array(
			'title' => $line,
			'items' => array(),
		);
	}

	return $groups;
}

/**
 * Jadwal: satu baris satu jadwal, kolom dipisah tanda pipa.
 *
 * @return array<int, array{tanggal: string, tempat: string, kota: string}>
 */
function awm_jadwal( $post_id = 0 ) {
	$raw = awm_meta( '_awm_jadwal', $post_id );

	if ( '' === trim( $raw ) ) {
		return array();
	}

	$rows = array();

	foreach ( (array) preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		$parts = array_map( 'trim', explode( '|', $line ) );

		$rows[] = array(
			'tanggal' => isset( $parts[0] ) ? $parts[0] : '',
			'tempat'  => isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : '-',
			'kota'    => isset( $parts[2] ) ? $parts[2] : '',
		);
	}

	return $rows;
}

/**
 * Nama term pertama dari taksonomi tertentu.
 */
function awm_first_term_name( $taxonomy, $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, $taxonomy );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	return $terms[0]->name;
}

function awm_meta_pair( $post_id = 0 ) {
	$category = awm_first_term_name( 'kategori_pelatihan', $post_id );
	$city     = awm_meta( '_awm_lokasi', $post_id );

	if ( '' === $category ) {
		$category = awm_first_term_name( 'jenis_pelatihan', $post_id );
	}

	return array( $category, $city );
}

/**
 * Gambar utama atau placeholder. File asli dari folder hero dan kartu
 * didahulukan bila tersedia, selain itu placeholder SVG dipakai.
 */
function awm_placeholder_image( $variant = 'card' ) {
	$files = array(
		'card'   => 'placeholder-card.svg',
		'detail' => 'placeholder-detail.svg',
		'hero'   => 'placeholder-hero.svg',
		'worker' => 'placeholder-worker.svg',
	);

	$real_files = array(
		'card'   => array( 'assets/images/kartu/foto-kartu-default' ),
		'detail' => array( 'assets/images/hero/hero-detail' ),
		'hero'   => array( 'assets/images/hero/hero2', 'assets/images/hero/hero-arsip' ),
		'worker' => array( 'assets/images/hero/pekerja-pendaftaran' ),
	);

	if ( isset( $real_files[ $variant ] ) ) {
		foreach ( $real_files[ $variant ] as $base ) {
			foreach ( array( 'jpg', 'jpeg', 'png', 'webp' ) as $ext ) {
				$relative = $base . '.' . $ext;
				if ( file_exists( get_template_directory() . '/' . $relative ) ) {
					return get_template_directory_uri() . '/' . $relative;
				}
			}
		}
	}

	$file = isset( $files[ $variant ] ) ? $files[ $variant ] : $files['card'];

	return get_template_directory_uri() . '/assets/images/' . $file;
}

/**
 * URL gambar existing dari folder aset berdasarkan nama dasar berkas.
 *
 * @param string $base Path relatif tanpa ekstensi, contoh assets/images/hero/hero1.
 * @return string URL gambar atau string kosong bila berkas tidak ada.
 */
function awm_existing_image( $base ) {
	foreach ( array( 'jpg', 'jpeg', 'png', 'webp', 'svg' ) as $ext ) {
		$relative = $base . '.' . $ext;
		if ( file_exists( get_template_directory() . '/' . $relative ) ) {
			return get_template_directory_uri() . '/' . $relative;
		}
	}

	return '';
}

/**
 * URL logo Fresh Consultant versi putih atau gelap.
 *
 * @param string $variant Variant logo, putih atau gelap.
 * @return string URL logo atau string kosong bila berkas tidak ada.
 */
function awm_logo_url( $variant = 'gelap' ) {
	$file = 'putih' === $variant ? 'logo-fresh-putih.png' : 'logo-fresh-gelap.png';

	if ( file_exists( get_template_directory() . '/assets/images/logo/' . $file ) ) {
		return get_template_directory_uri() . '/assets/images/logo/' . $file;
	}

	return '';
}

/**
 * URL arsip artikel.
 *
 * @return string URL arsip CPT artikel.
 */
function awm_artikel_url() {
	$url = get_post_type_archive_link( 'artikel' );

	return $url ? $url : home_url( '/artikel/' );
}

/**
 * URL arsip aktivitas.
 *
 * @return string URL arsip CPT aktivitas.
 */
function awm_aktivitas_url() {
	$url = get_post_type_archive_link( 'aktivitas' );

	return $url ? $url : home_url( '/aktivitas/' );
}

/**
 * Tombol dengan varian dari sistem desain.
 *
 * @param array<string, mixed> $args Argumen tombol.
 */
function awm_button( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'text'     => '',
			'url'      => '',
			'variant'  => 'primary',
			'size'     => 'md',
			'full'     => false,
			'icon'     => '',
			'icon_pos' => 'right',
			'tag'      => 'a',
			'type'     => 'button',
			'attrs'    => array(),
			'class'    => '',
		)
	);

	$classes = array( 'awm-btn', 'awm-btn--' . sanitize_html_class( $args['variant'] ) );

	if ( 'sm' === $args['size'] ) {
		$classes[] = 'awm-btn--sm';
	}

	if ( $args['full'] ) {
		$classes[] = 'awm-btn--full';
	}

	if ( '' !== $args['class'] ) {
		$classes[] = $args['class'];
	}

	$icon = '';
	if ( '' !== $args['icon'] ) {
		$icon = awm_icon( $args['icon'], 'sm' === $args['size'] ? 16 : 18 );
	}

	$inner = 'left' === $args['icon_pos'] ? $icon . '<span>' . esc_html( $args['text'] ) . '</span>' : '<span>' . esc_html( $args['text'] ) . '</span>' . $icon;

	$attributes = '';
	foreach ( (array) $args['attrs'] as $name => $value ) {
		if ( null === $value ) {
			continue;
		}
		$attributes .= sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( (string) $value ) );
	}

	if ( 'button' === $args['tag'] ) {
		return sprintf(
			'<button type="%1$s" class="%2$s"%3$s>%4$s</button>',
			esc_attr( $args['type'] ),
			esc_attr( implode( ' ', $classes ) ),
			$attributes,
			$inner
		);
	}

	return sprintf(
		'<a href="%1$s" class="%2$s"%3$s>%4$s</a>',
		esc_url( $args['url'] ),
		esc_attr( implode( ' ', $classes ) ),
		$attributes,
		$inner
	);
}

/**
 * Daftar tautan sosial untuk footer.
 *
 * URL profil dari Customizer dipakai bila diisi. Bila masih kosong,
 * tautan sementara mengarah ke situs resmi platform agar ikon tetap
 * tampil dan berfungsi sampai URL profil resmi dimasukkan.
 *
 * @return array<int, array{name: string, label: string, url: string}>
 */
function awm_social_links() {
	$networks = array(
		'linkedin'  => array(
			'label'    => 'LinkedIn',
			'fallback' => 'https://www.linkedin.com/',
		),
		'instagram' => array(
			'label'    => 'Instagram',
			'fallback' => 'https://www.instagram.com/',
		),
		'facebook'  => array(
			'label'    => 'Facebook',
			'fallback' => 'https://www.facebook.com/',
		),
		'youtube'   => array(
			'label'    => 'YouTube',
			'fallback' => 'https://www.youtube.com/',
		),
		'tiktok'    => array(
			'label'    => 'TikTok',
			'fallback' => 'https://www.tiktok.com/',
		),
	);

	$links = array();

	foreach ( $networks as $key => $network ) {
		$url = trim( (string) awm_option( 'awm_social_' . $key ) );

		$links[] = array(
			'name'  => $key,
			'label' => $network['label'],
			'url'   => '' !== $url ? $url : $network['fallback'],
		);
	}

	return $links;
}

/**
 * Parameter filter arsip yang sudah disanitasi.
 *
 * @return array<string, string>
 */
function awm_archive_filters() {
	$metode  = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
	$jenis   = isset( $_GET['jenis'] ) ? sanitize_key( wp_unslash( $_GET['jenis'] ) ) : '';
	$urutkan = isset( $_GET['urutkan'] ) ? sanitize_key( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru';

	$filters = array(
		's'        => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
		'kategori' => isset( $_GET['kategori'] ) ? sanitize_title( wp_unslash( $_GET['kategori'] ) ) : '',
		'metode'   => in_array( $metode, array( 'Online', 'Tatap Muka (Offline)' ), true ) ? $metode : '',
		'jenis'    => in_array( $jenis, array( 'sertifikasi', 'non-sertifikasi' ), true ) ? $jenis : '',
		'lokasi'   => isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '',
		'urutkan'  => in_array( $urutkan, array( 'terbaru', 'terlama', 'judul' ), true ) ? $urutkan : 'terbaru',
	);

	if ( isset( $filters['urutkan'] ) && 'terbaru' === $filters['urutkan'] ) {
		unset( $filters['urutkan'] );
	}

	return array_filter( $filters, 'strlen' );
}

/**
 * URL arsip dengan filter yang ditimpa.
 *
 * @param array<string, string> $overrides Nilai filter baru.
 */
function awm_archive_url_with( $overrides = array() ) {
	$args = awm_archive_filters();

	unset( $args['hal_sert'], $args['hal_non'], $args['awm_notice'] );

	foreach ( $overrides as $key => $value ) {
		if ( '' === $value || null === $value ) {
			unset( $args[ $key ] );
			continue;
		}
		$args[ $key ] = $value;
	}

	return add_query_arg( $args, awm_archive_url() );
}

/**
 * Bangun WP_Query untuk satu section arsip.
 *
 * @param string               $jenis_slug Slug term jenis_pelatihan.
 * @param array<string, mixed> $filters    Filter aktif.
 */
function awm_archive_query( $jenis_slug, $filters, $paged = 1 ) {
	$args = array(
		'post_type'           => 'pelatihan',
		'post_status'         => 'publish',
		'posts_per_page'      => 12,
		'paged'               => max( 1, (int) $paged ),
		'ignore_sticky_posts' => true,
	);

	if ( ! empty( $filters['s'] ) ) {
		$args['s'] = $filters['s'];
	}

	$tax_query = array();

	if ( $jenis_slug ) {
		$tax_query[] = array(
			'taxonomy' => 'jenis_pelatihan',
			'field'    => 'slug',
			'terms'    => $jenis_slug,
		);
	}

	if ( ! empty( $filters['kategori'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => $filters['kategori'],
		);
	}

	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}

	if ( $tax_query ) {
		$args['tax_query'] = $tax_query;
	}

	$meta_query = array();

	if ( ! empty( $filters['metode'] ) ) {
		$meta_query[] = array(
			'key'     => '_awm_metode',
			'value'   => $filters['metode'],
			'compare' => '=',
		);
	}

	if ( ! empty( $filters['lokasi'] ) ) {
		$meta_query[] = array(
			'key'     => '_awm_lokasi',
			'value'   => $filters['lokasi'],
			'compare' => '=',
		);
	}

	if ( $meta_query ) {
		$args['meta_query'] = $meta_query;
	}

	$urutkan = isset( $filters['urutkan'] ) ? $filters['urutkan'] : 'terbaru';

	if ( 'terlama' === $urutkan ) {
		$args['orderby'] = 'date';
		$args['order']   = 'ASC';
	} elseif ( 'judul' === $urutkan ) {
		$args['orderby'] = 'title';
		$args['order']   = 'ASC';
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}

	return new WP_Query( $args );
}

/**
 * Nilai unik untuk filter lokasi.
 *
 * @return string[]
 */
function awm_lokasi_options() {
	global $wpdb;

	$cache = wp_cache_get( 'awm_lokasi_options', 'arena-wisata' );

	if ( is_array( $cache ) ) {
		return $cache;
	}

	$values = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value <> '' ORDER BY meta_value ASC LIMIT 30",
			'_awm_lokasi'
		)
	);

	$values = array_map( 'sanitize_text_field', (array) $values );
	wp_cache_set( 'awm_lokasi_options', $values, 'arena-wisata', HOUR_IN_SECONDS );

	return $values;
}

/**
 * Pagination bulat dengan parameter sendiri per section.
 *
 * @param array<string, mixed> $args total, current, param, label.
 */
function awm_pagination( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'total'   => 0,
			'current' => 1,
			'param'   => 'hal_sert',
			'label'   => __( 'Navigasi halaman', 'arena-wisata-theme' ),
		)
	);

	$total = (int) $args['total'];

	if ( $total < 2 ) {
		return '';
	}

	$current = max( 1, min( (int) $args['current'], $total ) );
	$param   = $args['param'];

	$url = static function ( $page ) use ( $param ) {
		return awm_archive_url_with( array( $param => (string) $page ) );
	};

	$pages = array( 1, $total );
	for ( $i = max( 2, $current - 2 ); $i <= min( $total - 1, $current + 2 ); $i++ ) {
		$pages[] = $i;
	}
	$pages = array_values( array_unique( $pages ) );
	sort( $pages );

	ob_start();
	?>
	<nav class="mt-16 flex flex-wrap items-center justify-center gap-2" aria-label="<?php echo esc_attr( $args['label'] ); ?>">
		<?php if ( $current > 1 ) : ?>
			<a class="awm-btn awm-btn--icon" href="<?php echo esc_url( $url( $current - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'arena-wisata-theme' ); ?>">
				<?php echo awm_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php else : ?>
			<span class="awm-btn awm-btn--icon" aria-disabled="true" aria-label="<?php esc_attr_e( 'Halaman sebelumnya tidak tersedia', 'arena-wisata-theme' ); ?>">
				<?php echo awm_icon( 'arrow-left', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
		<?php endif; ?>

		<?php
		$previous = 0;
		foreach ( $pages as $page ) :
			if ( $previous && $page - $previous > 1 ) :
				?>
				<span class="grid h-10 w-10 place-items-center text-muted" aria-hidden="true">...</span>
				<?php
			endif;
			$previous = $page;
			?>
			<?php if ( $page === $current ) : ?>
				<span class="awm-page-num grid h-10 w-10 place-items-center rounded-full bg-primary text-sm font-semibold text-white" aria-current="page"><?php echo esc_html( (string) $page ); ?></span>
			<?php else : ?>
				<a class="awm-page-num grid h-10 w-10 place-items-center rounded-full border border-line-strong bg-white text-sm text-ink hover:border-primary hover:text-primary" href="<?php echo esc_url( $url( $page ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Halaman %d', 'arena-wisata-theme' ), $page ) ); ?>"><?php echo esc_html( (string) $page ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>

		<?php if ( $current < $total ) : ?>
			<a class="awm-btn awm-btn--icon" href="<?php echo esc_url( $url( $current + 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'arena-wisata-theme' ); ?>">
				<?php echo awm_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php else : ?>
			<span class="awm-btn awm-btn--icon" aria-disabled="true" aria-label="<?php esc_attr_e( 'Halaman berikutnya tidak tersedia', 'arena-wisata-theme' ); ?>">
				<?php echo awm_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
		<?php endif; ?>
	</nav>
	<?php

	return ob_get_clean();
}

/**
 * Menu utama saat pengguna belum menetapkan menu.
 * Hanya tautan yang tujuannya benar-benar ada yang dicetak.
 */
function awm_menu_fallback() {
	$items = array(
		array( 'label' => __( 'Beranda', 'arena-wisata-theme' ), 'url' => home_url( '/' ) ),
		array( 'label' => __( 'Tentang Kami', 'arena-wisata-theme' ), 'url' => awm_page_url( 'tentang-kami' ) ),
		array( 'label' => __( 'Pelatihan', 'arena-wisata-theme' ), 'url' => awm_archive_url() ),
		array( 'label' => __( 'Artikel', 'arena-wisata-theme' ), 'url' => awm_artikel_url() ),
		array( 'label' => __( 'Aktivitas', 'arena-wisata-theme' ), 'url' => awm_aktivitas_url() ),
		array( 'label' => __( 'Kontak', 'arena-wisata-theme' ), 'url' => awm_page_url( 'kontak' ) ),
	);

	echo '<ul class="flex flex-col gap-1 lg:flex-row lg:items-center lg:gap-10">';
	foreach ( $items as $item ) {
		if ( ! $item['url'] ) {
			continue;
		}
		printf(
			'<li><a class="awm-nav-link" href="%1$s">%2$s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Pesan setelah pengiriman form tanpa JavaScript.
 *
 * @return array{type: string, message: string}|null
 */
function awm_get_notice() {
	$key = 'awm_notice_' . md5( awm_client_ip() . '|' . get_current_user_id() );
	$notice = get_transient( $key );

	if ( ! is_array( $notice ) ) {
		return null;
	}

	delete_transient( $key );

	return $notice;
}

function awm_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';

	return $ip;
}

/**
 * Cetak pesan form sebagai region status.
 */
function awm_print_notice() {
	$notice = awm_get_notice();

	if ( ! $notice || empty( $notice['message'] ) ) {
		return;
	}

	$is_error = 'error' === $notice['type'];
	$classes  = $is_error ? 'border-danger bg-red-50 text-danger' : 'border-success bg-green-50 text-success';
	$role     = $is_error ? 'alert' : 'status';
	?>
	<div class="awm-container mt-6">
		<div class="rounded-box border px-5 py-4 text-sm <?php echo esc_attr( $classes ); ?>" role="<?php echo esc_attr( $role ); ?>">
			<?php echo esc_html( $notice['message'] ); ?>
		</div>
	</div>
	<?php
}

/**
 * Data yang dibutuhkan JavaScript form.
 *
 * @return array<string, mixed>
 */
function awm_form_config() {
	return array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'awm_pendaftaran' ),
		'action'  => 'awm_pendaftaran',
		'strings' => array(
			'required'    => __( 'Isian ini belum diisi.', 'arena-wisata-theme' ),
			'namaEmpty'   => __( 'Nama lengkap belum diisi.', 'arena-wisata-theme' ),
			'namaDepanEmpty' => __( 'Nama depan belum diisi.', 'arena-wisata-theme' ),
			'namaBelakangEmpty' => __( 'Nama belakang belum diisi.', 'arena-wisata-theme' ),
			'companyEmpty' => __( 'Nama perusahaan belum diisi.', 'arena-wisata-theme' ),
			'titleEmpty'  => __( 'Judul pelatihan belum diisi.', 'arena-wisata-theme' ),
			'pesanEmpty'  => __( 'Pesan belum diisi.', 'arena-wisata-theme' ),
			'emailEmpty'  => __( 'Email belum diisi.', 'arena-wisata-theme' ),
			'emailFormat' => __( 'Format email belum benar, contoh: nama@perusahaan.com.', 'arena-wisata-theme' ),
			'phoneEmpty'  => __( 'Nomor HP belum diisi.', 'arena-wisata-theme' ),
			'phoneFormat' => __( 'Nomor HP hanya boleh berisi angka, spasi, tanda +, dan -.', 'arena-wisata-theme' ),
			'amountEmpty' => __( 'Jumlah peserta belum diisi.', 'arena-wisata-theme' ),
			'amountFormat' => __( 'Jumlah peserta harus bilangan bulat lebih dari 0.', 'arena-wisata-theme' ),
			'genericError' => __( 'Pendaftaran belum terkirim karena koneksi terputus. Periksa koneksi Anda lalu coba lagi.', 'arena-wisata-theme' ),
			'sending'     => __( 'Mengirim...', 'arena-wisata-theme' ),
			'submit'      => __( 'Kirim Pendaftaran', 'arena-wisata-theme' ),
			'success'     => __( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda.', 'arena-wisata-theme' ),
		),
	);
}
