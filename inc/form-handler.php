<?php
/**
 * Penanganan form pendaftaran: validasi server, simpan CPT, kirim email.
 *
 * @package arena-wisata-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Validasi dan simpan satu kiriman pendaftaran.
 *
 * @param array<string, mixed> $data Data mentah dari request.
 * @return true|WP_Error
 */
function awm_process_pendaftaran( $data ) {
	$honeypot = isset( $data['awm_website'] ) ? trim( (string) $data['awm_website'] ) : '';

	if ( '' !== $honeypot ) {
		return new WP_Error( 'awm_spam', __( 'Pendaftaran belum terkirim. Muat ulang halaman lalu coba lagi.', 'arena-wisata-theme' ), array() );
	}

	$ip_key = 'awm_rate_' . md5( awm_client_ip() );

	if ( get_transient( $ip_key ) ) {
		return new WP_Error(
			'awm_rate',
			__( 'Pendaftaran sebelumnya baru saja terkirim. Tunggu satu menit sebelum mengirim lagi.', 'arena-wisata-theme' ),
			array()
		);
	}

	$fields = array(
		'nama'            => isset( $data['nama'] ) ? sanitize_text_field( $data['nama'] ) : '',
		'nama_depan'    => isset( $data['nama_depan'] ) ? sanitize_text_field( $data['nama_depan'] ) : '',
		'nama_belakang' => isset( $data['nama_belakang'] ) ? sanitize_text_field( $data['nama_belakang'] ) : '',
		'perusahaan'    => isset( $data['perusahaan'] ) ? sanitize_text_field( $data['perusahaan'] ) : '',
		'email'         => isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '',
		'hp'            => isset( $data['hp'] ) ? sanitize_text_field( $data['hp'] ) : '',
		'judul'         => isset( $data['judul'] ) ? sanitize_text_field( $data['judul'] ) : '',
		'pesan'         => isset( $data['pesan'] ) ? sanitize_textarea_field( $data['pesan'] ) : '',
		'jabatan'       => isset( $data['jabatan'] ) ? sanitize_text_field( $data['jabatan'] ) : '',
		'jumlah'        => isset( $data['jumlah'] ) ? absint( $data['jumlah'] ) : 0,
		'catatan'       => isset( $data['catatan'] ) ? sanitize_textarea_field( $data['catatan'] ) : '',
		'form'          => isset( $data['form_type'] ) ? sanitize_key( $data['form_type'] ) : 'samping',
	);

	if ( 'kontak' === $fields['form'] ) {
		$fields['nama'] = trim( $fields['nama_depan'] . ' ' . $fields['nama_belakang'] );

		if ( '' === $fields['judul'] ) {
			$fields['judul'] = __( 'Pesan Kontak', 'arena-wisata-theme' );
		}
	}

	$errors = array();

	if ( 'kontak' === $fields['form'] ) {
		if ( '' === $fields['nama_depan'] ) {
			$errors['nama_depan'] = __( 'Nama depan belum diisi.', 'arena-wisata-theme' );
		}

		if ( '' === $fields['nama_belakang'] ) {
			$errors['nama_belakang'] = __( 'Nama belakang belum diisi.', 'arena-wisata-theme' );
		}

		if ( '' === $fields['pesan'] ) {
			$errors['pesan'] = __( 'Pesan belum diisi.', 'arena-wisata-theme' );
		}
	} else {
		if ( '' === $fields['nama'] ) {
			$errors['nama'] = __( 'Nama lengkap belum diisi.', 'arena-wisata-theme' );
		}

		if ( '' === $fields['perusahaan'] ) {
			$errors['perusahaan'] = __( 'Nama perusahaan belum diisi.', 'arena-wisata-theme' );
		}
	}

	if ( '' === $fields['email'] ) {
		$errors['email'] = __( 'Email belum diisi.', 'arena-wisata-theme' );
	} elseif ( ! is_email( $fields['email'] ) ) {
		$errors['email'] = __( 'Format email belum benar, contoh: nama@perusahaan.com.', 'arena-wisata-theme' );
	}

	if ( 'kontak' !== $fields['form'] ) {
		if ( '' === $fields['hp'] ) {
			$errors['hp'] = __( 'Nomor HP belum diisi.', 'arena-wisata-theme' );
		} elseif ( ! preg_match( '/^[0-9+\-\s]{6,20}$/', $fields['hp'] ) ) {
			$errors['hp'] = __( 'Nomor HP hanya boleh berisi angka, spasi, tanda +, dan -.', 'arena-wisata-theme' );
		}

		if ( '' === $fields['judul'] ) {
			$errors['judul'] = __( 'Judul pelatihan belum diisi.', 'arena-wisata-theme' );
		}

		if ( 'samping' === $fields['form'] && '' === $fields['pesan'] ) {
			$errors['pesan'] = __( 'Pesan belum diisi.', 'arena-wisata-theme' );
		}

		if ( 'bertahap' === $fields['form'] && $fields['jumlah'] < 1 ) {
			$errors['jumlah'] = __( 'Jumlah peserta harus bilangan bulat lebih dari 0.', 'arena-wisata-theme' );
		}
	}

	if ( $errors ) {
		return new WP_Error( 'awm_invalid', __( 'Pendaftaran belum terkirim. Periksa isian yang ditandai lalu coba lagi.', 'arena-wisata-theme' ), $errors );
	}

	$title = sprintf( '%s - %s', $fields['nama'], $fields['judul'] );
	$title = mb_substr( $title, 0, 120 );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'private',
			'post_title'  => $title,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error(
			'awm_save',
			__( 'Pendaftaran belum terkirim karena data gagal disimpan. Coba lagi, atau hubungi kami lewat telepon.', 'arena-wisata-theme' ),
			array()
		);
	}

	$meta_map = array(
		'_awm_reg_nama'       => $fields['nama'],
		'_awm_reg_perusahaan' => $fields['perusahaan'],
		'_awm_reg_email'      => $fields['email'],
		'_awm_reg_hp'         => $fields['hp'],
		'_awm_reg_judul'      => $fields['judul'],
		'_awm_reg_pesan'      => $fields['pesan'],
		'_awm_reg_jabatan'    => $fields['jabatan'],
		'_awm_reg_jumlah'     => $fields['jumlah'],
		'_awm_reg_catatan'    => $fields['catatan'],
		'_awm_reg_form'       => $fields['form'],
	);

	foreach ( $meta_map as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	$lines = array(
		'Nama: ' . $fields['nama'],
		'Perusahaan: ' . $fields['perusahaan'],
		'Email: ' . $fields['email'],
		'No HP: ' . $fields['hp'],
		'Pelatihan: ' . $fields['judul'],
	);

	if ( $fields['jabatan'] ) {
		$lines[] = 'Jabatan: ' . $fields['jabatan'];
	}

	if ( $fields['jumlah'] ) {
		$lines[] = 'Jumlah peserta: ' . $fields['jumlah'];
	}

	if ( $fields['pesan'] ) {
		$lines[] = 'Pesan: ' . $fields['pesan'];
	}

	if ( $fields['catatan'] ) {
		$lines[] = 'Catatan: ' . $fields['catatan'];
	}

	$lines[] = 'Sumber form: ' . $fields['form'];

	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[Pendaftaran] %s', $fields['judul'] ),
		implode( "\n", $lines )
	);

	set_transient( $ip_key, 1, MINUTE_IN_SECONDS );

	return true;
}

/**
 * Endpoint AJAX.
 */
function awm_ajax_pendaftaran() {
	check_ajax_referer( 'awm_pendaftaran', 'nonce' );

	$data   = wp_unslash( $_POST );
	$result = awm_process_pendaftaran( $data );

	if ( is_wp_error( $result ) ) {
		$status = 'awm_rate' === $result->get_error_code() ? 429 : 400;

		wp_send_json(
			array(
				'success' => false,
				'message' => $result->get_error_message(),
				'errors'  => (array) $result->get_error_data(),
			),
			$status
		);
	}

	wp_send_json(
		array(
			'success' => true,
			'message' => __( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda.', 'arena-wisata-theme' ),
			'errors'  => array(),
		),
		200
	);
}
add_action( 'wp_ajax_awm_pendaftaran', 'awm_ajax_pendaftaran' );
add_action( 'wp_ajax_nopriv_awm_pendaftaran', 'awm_ajax_pendaftaran' );

/**
 * Cadangan tanpa JavaScript: proses POST biasa lalu arahkan ulang dengan pesan.
 */
function awm_handle_form_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['awm_form_id'] ) ) {
		return;
	}

	$nonce = isset( $_POST['awm_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['awm_nonce'] ) ) : '';

	if ( ! wp_verify_nonce( $nonce, 'awm_pendaftaran_form' ) ) {
		return;
	}

	$result = awm_process_pendaftaran( wp_unslash( $_POST ) );
	$notice = is_wp_error( $result )
		? array( 'type' => 'error', 'message' => $result->get_error_message() )
		: array( 'type' => 'success', 'message' => __( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda.', 'arena-wisata-theme' ) );

	set_transient( 'awm_notice_' . md5( awm_client_ip() . '|' . get_current_user_id() ), $notice, MINUTE_IN_SECONDS );

	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect = remove_query_arg( 'awm_notice', $redirect );

	wp_safe_redirect( add_query_arg( 'awm_notice', '1', $redirect ) );
	exit;
}
add_action( 'template_redirect', 'awm_handle_form_post' );
