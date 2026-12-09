<?php
/**
 * Meta box pelatihan tanpa plugin.
 *
 * @package arena-wisata-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Definisi kolom meta.
 *
 * @return array<string, array<string, mixed>>
 */
function awm_meta_fields() {
	return array(
		'_awm_tanggal'           => array(
			'label'       => __( 'Tanggal pelaksanaan', 'arena-wisata-theme' ),
			'type'        => 'text',
			'placeholder' => '2 - 4 September 2026',
			'help'        => __( 'Tampil di bar info dan kartu.', 'arena-wisata-theme' ),
		),
		'_awm_metode'            => array(
			'label'   => __( 'Metode', 'arena-wisata-theme' ),
			'type'    => 'select',
			'options' => array(
				'Online'               => __( 'Online', 'arena-wisata-theme' ),
				'Tatap Muka (Offline)' => __( 'Tatap Muka (Offline)', 'arena-wisata-theme' ),
			),
		),
		'_awm_lokasi'            => array(
			'label'       => __( 'Lokasi', 'arena-wisata-theme' ),
			'type'        => 'text',
			'placeholder' => 'Yogyakarta',
		),
		'_awm_sertifikat'        => array(
			'label'       => __( 'Teks badge sertifikat', 'arena-wisata-theme' ),
			'type'        => 'text',
			'placeholder' => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
		),
		'_awm_modul'             => array(
			'label'       => __( 'Modul yang dipelajari', 'arena-wisata-theme' ),
			'type'        => 'textarea',
			'rows'        => 10,
			'help'        => __( 'Satu kelompok per baris tanpa awalan, lalu item dengan awalan "-". Tambahkan "| 4 JP" di akhir item untuk jam pelajaran.', 'arena-wisata-theme' ),
			'placeholder' => "Kelompok Dasar\n- Materi pertama | 4 JP\n- Materi kedua | 2 JP",
		),
		'_awm_persyaratan'       => array(
			'label' => __( 'Persyaratan peserta', 'arena-wisata-theme' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu baris satu poin.', 'arena-wisata-theme' ),
		),
		'_awm_fasilitas'         => array(
			'label' => __( 'Fasilitas', 'arena-wisata-theme' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu baris satu poin.', 'arena-wisata-theme' ),
		),
		'_awm_metode_pelatihan'  => array(
			'label' => __( 'Training Method', 'arena-wisata-theme' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu baris satu poin.', 'arena-wisata-theme' ),
		),
		'_awm_jadwal'            => array(
			'label'       => __( 'Jadwal pelatihan', 'arena-wisata-theme' ),
			'type'        => 'textarea',
			'rows'        => 6,
			'help'        => __( 'Satu baris satu jadwal: Tanggal | Tempat | Kota.', 'arena-wisata-theme' ),
			'placeholder' => "2 - 4 September 2026 | Hotel Grand Keisha | Yogyakarta",
		),
	);
}

function awm_add_meta_boxes() {
	add_meta_box(
		'awm-pelatihan-meta',
		__( 'Informasi Pelatihan', 'arena-wisata-theme' ),
		'awm_render_meta_box',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'awm_add_meta_boxes' );

function awm_render_meta_box( $post ) {
	wp_nonce_field( 'awm_save_meta', 'awm_meta_nonce' );

	echo '<div class="awm-meta-grid">';

	foreach ( awm_meta_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'awm-field-' . sanitize_html_class( $key );

		echo '<p style="margin:0 0 20px">';
		printf( '<label for="%1$s" style="display:block;margin-bottom:6px;font-weight:600">%2$s</label>', esc_attr( $id ), esc_html( $field['label'] ) );

		if ( 'textarea' === $field['type'] ) {
			printf(
				'<textarea id="%1$s" name="%2$s" rows="%3$d" class="widefat" placeholder="%4$s">%5$s</textarea>',
				esc_attr( $id ),
				esc_attr( $key ),
				(int) ( $field['rows'] ?? 5 ),
				esc_attr( $field['placeholder'] ?? '' ),
				esc_textarea( $value )
			);
		} elseif ( 'select' === $field['type'] ) {
			printf( '<select id="%1$s" name="%2$s" class="widefat">', esc_attr( $id ), esc_attr( $key ) );
			printf( '<option value="">%s</option>', esc_html__( 'Pilih metode', 'arena-wisata-theme' ) );
			foreach ( $field['options'] as $option_value => $option_label ) {
				printf(
					'<option value="%1$s"%2$s>%3$s</option>',
					esc_attr( $option_value ),
					selected( $value, $option_value, false ),
					esc_html( $option_label )
				);
			}
			echo '</select>';
		} else {
			printf(
				'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="widefat" placeholder="%4$s">',
				esc_attr( $id ),
				esc_attr( $key ),
				esc_attr( $value ),
				esc_attr( $field['placeholder'] ?? '' )
			);
		}

		if ( ! empty( $field['help'] ) ) {
			printf( '<span style="display:block;margin-top:4px;color:#646970">%s</span>', esc_html( $field['help'] ) );
		}

		echo '</p>';
	}

	echo '</div>';
}

function awm_save_meta( $post_id ) {
	if ( ! isset( $_POST['awm_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['awm_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'awm_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( awm_meta_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}

		$raw   = wp_unslash( $_POST[ $key ] );
		$value = 'textarea' === $field['type'] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );

		if ( 'select' === $field['type'] && ! array_key_exists( $value, $field['options'] ) ) {
			$value = '';
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
			continue;
		}

		update_post_meta( $post_id, $key, $value );
	}
}
add_action( 'save_post_pelatihan', 'awm_save_meta' );
