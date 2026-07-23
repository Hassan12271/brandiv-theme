<?php
/**
 * Theme setup & assets.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme supports and menus.
 */
function brandiv_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 280,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'brandiv' ),
			'footer'  => __( 'Footer Menu', 'brandiv' ),
		)
	);
}
add_action( 'after_setup_theme', 'brandiv_setup' );

/**
 * Enqueue scripts and styles.
 */
function brandiv_assets() {
	$theme_ver = defined( 'BRANDIV_VERSION' ) ? BRANDIV_VERSION : wp_get_theme()->get( 'Version' );
	$css_path  = get_template_directory() . '/assets/css/main.css';
	$js_path   = get_template_directory() . '/assets/js/main.js';
	$css_ver   = file_exists( $css_path ) ? (string) filemtime( $css_path ) : $theme_ver;
	$js_ver    = file_exists( $js_path ) ? (string) filemtime( $js_path ) : $theme_ver;

	wp_enqueue_style(
		'brandiv-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,500&family=Outfit:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'brandiv-swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
		array(),
		'11'
	);

	wp_enqueue_style(
		'brandiv-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'brandiv-fonts', 'brandiv-swiper' ),
		$css_ver
	);

	wp_enqueue_script(
		'brandiv-swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
		array(),
		'11',
		true
	);

	wp_enqueue_script(
		'brandiv-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array( 'brandiv-swiper' ),
		$js_ver,
		true
	);

	wp_localize_script(
		'brandiv-main',
		'brandivData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'brandiv_contact' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'brandiv_assets' );

/**
 * ACF options pages.
 */
function brandiv_acf_options() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Brandiv Theme Settings', 'brandiv' ),
			'menu_title' => __( 'Theme Settings', 'brandiv' ),
			'menu_slug'  => 'brandiv-settings',
			'capability' => 'edit_theme_options',
			'redirect'   => false,
			'icon_url'   => 'dashicons-admin-customizer',
			'position'   => 59,
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Header', 'brandiv' ),
			'menu_title'  => __( 'Header', 'brandiv' ),
			'parent_slug' => 'brandiv-settings',
			'menu_slug'   => 'brandiv-header',
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Footer', 'brandiv' ),
			'menu_title'  => __( 'Footer', 'brandiv' ),
			'parent_slug' => 'brandiv-settings',
			'menu_slug'   => 'brandiv-footer',
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Homepage Content', 'brandiv' ),
			'menu_title'  => __( 'Homepage', 'brandiv' ),
			'parent_slug' => 'brandiv-settings',
			'menu_slug'   => 'brandiv-homepage',
		)
	);

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'SMTP & Email', 'brandiv' ),
			'menu_title'  => __( 'SMTP', 'brandiv' ),
			'parent_slug' => 'brandiv-settings',
			'menu_slug'   => 'brandiv-smtp',
		)
	);
}
add_action( 'acf/init', 'brandiv_acf_options' );