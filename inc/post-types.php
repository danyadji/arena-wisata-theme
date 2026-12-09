<?php
/**
 * Custom Post Type dan taxonomy.
 *
 * @package arena-wisata-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function awm_register_post_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'               => __( 'Pelatihan', 'arena-wisata-theme' ),
				'singular_name'      => __( 'Pelatihan', 'arena-wisata-theme' ),
				'add_new_item'       => __( 'Tambah Pelatihan', 'arena-wisata-theme' ),
				'edit_item'          => __( 'Ubah Pelatihan', 'arena-wisata-theme' ),
				'new_item'           => __( 'Pelatihan Baru', 'arena-wisata-theme' ),
				'view_item'          => __( 'Lihat Pelatihan', 'arena-wisata-theme' ),
				'search_items'       => __( 'Cari Pelatihan', 'arena-wisata-theme' ),
				'not_found'          => __( 'Belum ada pelatihan.', 'arena-wisata-theme' ),
				'all_items'          => __( 'Semua Pelatihan', 'arena-wisata-theme' ),
				'menu_name'          => __( 'Pelatihan', 'arena-wisata-theme' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'pelatihan', 'with_front' => false ),
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => false,
		)
	);

	register_post_type(
		'artikel',
		array(
			'labels'       => array(
				'name'               => __( 'Artikel', 'arena-wisata-theme' ),
				'singular_name'      => __( 'Artikel', 'arena-wisata-theme' ),
				'add_new_item'       => __( 'Tambah Artikel', 'arena-wisata-theme' ),
				'edit_item'          => __( 'Ubah Artikel', 'arena-wisata-theme' ),
				'new_item'           => __( 'Artikel Baru', 'arena-wisata-theme' ),
				'view_item'          => __( 'Lihat Artikel', 'arena-wisata-theme' ),
				'search_items'       => __( 'Cari Artikel', 'arena-wisata-theme' ),
				'not_found'          => __( 'Belum ada artikel.', 'arena-wisata-theme' ),
				'all_items'          => __( 'Semua Artikel', 'arena-wisata-theme' ),
				'menu_name'          => __( 'Artikel', 'arena-wisata-theme' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'artikel', 'with_front' => false ),
			'menu_icon'    => 'dashicons-media-document',
			'menu_position' => 5,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author' ),
			'show_in_rest' => false,
		)
	);

	register_post_type(
		'aktivitas',
		array(
			'labels'        => array(
				'name'               => __( 'Aktivitas', 'arena-wisata-theme' ),
				'singular_name'      => __( 'Aktivitas', 'arena-wisata-theme' ),
				'add_new_item'       => __( 'Tambah Aktivitas', 'arena-wisata-theme' ),
				'edit_item'          => __( 'Ubah Aktivitas', 'arena-wisata-theme' ),
				'new_item'           => __( 'Aktivitas Baru', 'arena-wisata-theme' ),
				'view_item'          => __( 'Lihat Aktivitas', 'arena-wisata-theme' ),
				'search_items'       => __( 'Cari Aktivitas', 'arena-wisata-theme' ),
				'not_found'          => __( 'Belum ada aktivitas.', 'arena-wisata-theme' ),
				'all_items'          => __( 'Semua Aktivitas', 'arena-wisata-theme' ),
				'menu_name'          => __( 'Aktivitas', 'arena-wisata-theme' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'aktivitas', 'with_front' => false ),
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author' ),
			'show_in_rest'  => false,
		)
	);

	register_post_type(
		'pendaftaran',
		array(
			'labels'              => array(
				'name'          => __( 'Pendaftaran', 'arena-wisata-theme' ),
				'singular_name' => __( 'Pendaftaran', 'arena-wisata-theme' ),
				'edit_item'     => __( 'Lihat Pendaftaran', 'arena-wisata-theme' ),
				'all_items'     => __( 'Semua Pendaftaran', 'arena-wisata-theme' ),
				'menu_name'     => __( 'Pendaftaran', 'arena-wisata-theme' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);

	register_taxonomy(
		'jenis_pelatihan',
		array( 'pelatihan' ),
		array(
			'labels'            => array(
				'name'          => __( 'Jenis Pelatihan', 'arena-wisata-theme' ),
				'singular_name' => __( 'Jenis Pelatihan', 'arena-wisata-theme' ),
				'add_new_item'  => __( 'Tambah Jenis Pelatihan', 'arena-wisata-theme' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'jenis-pelatihan', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'kategori_pelatihan',
		array( 'pelatihan' ),
		array(
			'labels'            => array(
				'name'          => __( 'Kategori Pelatihan', 'arena-wisata-theme' ),
				'singular_name' => __( 'Kategori Pelatihan', 'arena-wisata-theme' ),
				'add_new_item'  => __( 'Tambah Kategori Pelatihan', 'arena-wisata-theme' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'kategori-pelatihan', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'awm_register_post_types' );
