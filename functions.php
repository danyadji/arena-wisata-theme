<?php
/**
 * Tema Fresh Consultant: setup, aset, dan hook global.
 *
 * @package arena-wisata-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AWM_VERSION', '1.0.0' );
define( 'AWM_DIR', get_template_directory() );
define( 'AWM_URI', get_template_directory_uri() );

require AWM_DIR . '/inc/helpers.php';
require AWM_DIR . '/inc/post-types.php';
require AWM_DIR . '/inc/meta-boxes.php';
require AWM_DIR . '/inc/customizer.php';
require AWM_DIR . '/inc/form-handler.php';
require AWM_DIR . '/inc/demo-content.php';

function awm_setup() {
	load_theme_textdomain( 'arena-wisata-theme', AWM_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'arena-wisata-theme' ),
			'footer'  => __( 'Menu Footer', 'arena-wisata-theme' ),
		)
	);

	add_image_size( 'awm-card', 400, 400, true );

	$GLOBALS['content_width'] = 843;
}
add_action( 'after_setup_theme', 'awm_setup' );

function awm_enqueue_assets() {
	$css_file = AWM_DIR . '/assets/css/app.css';
	$css_ver  = file_exists( $css_file ) ? (string) filemtime( $css_file ) : AWM_VERSION;
	$js_ver   = AWM_VERSION;

	wp_enqueue_style( 'awm-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'awm-aos', 'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css', array(), '2.3.4' );
	wp_enqueue_style( 'awm-toastify', 'https://cdn.jsdelivr.net/npm/toastify-js@1.12.0/src/toastify.css', array(), '1.12.0' );
	wp_enqueue_style( 'awm-app', AWM_URI . '/assets/css/app.css', array( 'awm-fonts' ), $css_ver );

	wp_enqueue_script( 'awm-aos', 'https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js', array(), '2.3.4', true );
	wp_enqueue_script( 'awm-toastify', 'https://cdn.jsdelivr.net/npm/toastify-js@1.12.0/src/toastify.js', array(), '1.12.0', true );
	wp_enqueue_script( 'awm-main', AWM_URI . '/assets/js/main.js', array( 'awm-aos', 'awm-toastify' ), $js_ver, true );
	wp_localize_script( 'awm-main', 'awmData', awm_form_config() );

	wp_enqueue_script( 'awm-forms', AWM_URI . '/assets/js/forms.js', array( 'awm-main' ), $js_ver, true );

	if ( is_singular( 'pelatihan' ) ) {
		wp_enqueue_script( 'awm-accordion', AWM_URI . '/assets/js/accordion.js', array( 'awm-main' ), $js_ver, true );
		wp_enqueue_script( 'awm-tabs', AWM_URI . '/assets/js/tabs.js', array( 'awm-main' ), $js_ver, true );
	}

	foreach ( array( 'awm-aos', 'awm-toastify', 'awm-main', 'awm-forms', 'awm-accordion', 'awm-tabs' ) as $handle ) {
		wp_script_add_data( $handle, 'strategy', 'defer' );
	}
}
add_action( 'wp_enqueue_scripts', 'awm_enqueue_assets' );

function awm_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = 'https://fonts.gstatic.com';
		$urls[] = 'https://cdn.jsdelivr.net';
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'awm_resource_hints', 10, 2 );

function awm_favicon() {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}

	printf(
		'<link rel="icon" href="%s" type="image/svg+xml">' . "\n",
		esc_url( AWM_URI . '/assets/images/favicon.svg' )
	);
}
add_action( 'wp_head', 'awm_favicon' );

function awm_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'awm_excerpt_length' );

function awm_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'awm_excerpt_more' );

function awm_nav_item_classes( $classes ) {
	$classes[] = 'relative';
	$classes[] = 'awm-menu-item';

	return $classes;
}
add_filter( 'nav_menu_css_class', 'awm_nav_item_classes' );

function awm_nav_link_attributes( $atts, $item ) {
	if ( empty( $item->menu_item_parent ) && empty( $atts['class'] ) ) {
		$atts['class'] = 'awm-nav-link';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'awm_nav_link_attributes', 10, 2 );

function awm_submenu_classes( $classes ) {
	return array( 'awm-submenu' );
}
add_filter( 'nav_menu_submenu_css_class', 'awm_submenu_classes' );

function awm_nav_item_title( $title, $item ) {
	if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$title .= awm_icon( 'chevron-down', 16, 'ml-1' );
	}

	return $title;
}
add_filter( 'nav_menu_item_title', 'awm_nav_item_title', 10, 2 );

function awm_header_is_overlay() {
	return is_post_type_archive( 'pelatihan' ) || is_front_page();
}

function awm_body_classes( $classes ) {
	if ( is_singular( 'pelatihan' ) || is_page_template( 'page-pendaftaran.php' ) ) {
		$classes[] = 'bg-surface';
	}

	return $classes;
}
add_filter( 'body_class', 'awm_body_classes' );

/**
 * Judul halaman pendaftaran memakai header terang seperti Design1.3.
 */
function awm_template_include( $template ) {
	if ( is_page( 'pendaftaran' ) ) {
		$custom = locate_template( 'page-pendaftaran.php' );
		if ( $custom ) {
			return $custom;
		}
	}

	return $template;
}
add_filter( 'template_include', 'awm_template_include' );
