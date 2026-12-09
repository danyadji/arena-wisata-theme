<?php
/**
 * Pengaturan kontak dan tautan sosial lewat Customizer.
 *
 * @package arena-wisata-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function awm_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'awm_kontak',
		array(
			'title'       => __( 'Kontak dan Sosial', 'arena-wisata-theme' ),
			'description' => __( 'Data ini dipakai di footer dan tombol Hubungi Kami.', 'arena-wisata-theme' ),
			'priority'    => 30,
		)
	);

	$fields = array(
		'awm_phone'            => array( 'label' => __( 'Nomor telepon', 'arena-wisata-theme' ), 'type' => 'text' ),
		'awm_email'            => array( 'label' => __( 'Alamat email', 'arena-wisata-theme' ), 'type' => 'email' ),
		'awm_address'          => array( 'label' => __( 'Alamat kantor', 'arena-wisata-theme' ), 'type' => 'textarea' ),
		'awm_social_linkedin'  => array( 'label' => __( 'URL LinkedIn', 'arena-wisata-theme' ), 'type' => 'url' ),
		'awm_social_instagram' => array( 'label' => __( 'URL Instagram', 'arena-wisata-theme' ), 'type' => 'url' ),
		'awm_social_facebook'  => array( 'label' => __( 'URL Facebook', 'arena-wisata-theme' ), 'type' => 'url' ),
		'awm_social_youtube'   => array( 'label' => __( 'URL YouTube', 'arena-wisata-theme' ), 'type' => 'url' ),
		'awm_social_tiktok'    => array( 'label' => __( 'URL TikTok', 'arena-wisata-theme' ), 'type' => 'url' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => awm_option( $key ),
				'sanitize_callback' => 'email' === $field['type'] ? 'sanitize_email' : ( 'url' === $field['type'] ? 'esc_url_raw' : 'sanitize_text_field' ),
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$key,
			array(
				'label'   => $field['label'],
				'section' => 'awm_kontak',
				'type'    => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'awm_customize_register' );
