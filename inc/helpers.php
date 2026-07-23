<?php
/**
 * Theme helpers.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Safe ACF get_field with fallback.
 *
 * @param string $key     Field key.
 * @param mixed  $default Default value.
 * @param mixed  $post_id Post ID or 'option'.
 * @return mixed
 */
function brandiv_field( $key, $default = '', $post_id = false ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, $post_id );
		if ( null !== $value && false !== $value && '' !== $value ) {
			return $value;
		}
	}
	return $default;
}

/**
 * Option field helper.
 *
 * @param string $key     Field key.
 * @param mixed  $default Default.
 * @return mixed
 */
function brandiv_option( $key, $default = '' ) {
	return brandiv_field( $key, $default, 'option' );
}

/**
 * Escape and echo HTML allowing basic tags.
 *
 * @param string $html HTML string.
 */
function brandiv_kses( $html ) {
	echo wp_kses_post( $html );
}

/**
 * Get post meta with ACF fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field name.
 * @param mixed  $default Default.
 * @return mixed
 */
function brandiv_meta( $post_id, $key, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, $post_id );
		if ( null !== $value && false !== $value && '' !== $value ) {
			return $value;
		}
	}
	$meta = get_post_meta( $post_id, $key, true );
	return ( '' !== $meta && false !== $meta ) ? $meta : $default;
}

/**
 * Default logo URL.
 *
 * @return string
 */
function brandiv_logo_url() {
	$custom = brandiv_option( 'header_logo' );
	if ( is_array( $custom ) && ! empty( $custom['url'] ) ) {
		return $custom['url'];
	}
	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$url     = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	$official = get_template_directory() . '/assets/images/logo/logo-update-01-2.png';
	if ( file_exists( $official ) ) {
		return get_template_directory_uri() . '/assets/images/logo/logo-update-01-2.png';
	}

	$svg = get_template_directory() . '/assets/images/logo.svg';
	if ( file_exists( $svg ) ) {
		return get_template_directory_uri() . '/assets/images/logo.svg';
	}

	return get_template_directory_uri() . '/assets/images/logo.png';
}