<?php
/**
 * SVG icon + illustration helpers.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a named SVG icon.
 *
 * @param string $name  Icon key.
 * @param string $class Extra class.
 * @return string
 */
function brandiv_icon( $name, $class = '' ) {
	$icons = array(
		'calendar'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>',
		'arrow'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
		'play'       => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7L8 5z"/></svg>',
		'check'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 13l4 4L19 7"/></svg>',
		'team'       => '<svg viewBox="0 0 48 48" fill="none"><circle cx="18" cy="16" r="6" fill="#00AEEF"/><circle cx="32" cy="16" r="6" fill="#0054A6"/><path d="M8 38c0-6 4.5-10 10-10h2c5.5 0 10 4 10 10" stroke="#00AEEF" stroke-width="3"/><path d="M28 38c0-4 2-7 6-8" stroke="#0054A6" stroke-width="3"/></svg>',
		'legal'      => '<svg viewBox="0 0 48 48" fill="none"><path d="M24 6l14 6v10c0 9-6 16-14 20-8-4-14-11-14-20V12l14-6z" fill="#E8F7FD" stroke="#00AEEF" stroke-width="2"/><path d="M18 24l4 4 8-9" stroke="#0054A6" stroke-width="2.5" stroke-linecap="round"/></svg>',
		'camera'     => '<svg viewBox="0 0 48 48" fill="none"><rect x="6" y="14" width="36" height="26" rx="4" fill="#E8F7FD" stroke="#00AEEF" stroke-width="2"/><circle cx="24" cy="27" r="8" stroke="#0054A6" stroke-width="2.5"/><path d="M16 14l3-6h10l3 6" stroke="#00AEEF" stroke-width="2"/></svg>',
		'chart'      => '<svg viewBox="0 0 48 48" fill="none"><path d="M8 38V18M18 38V10M28 38V22M38 38V14" stroke="#00AEEF" stroke-width="4" stroke-linecap="round"/><path d="M8 18l10-8 10 12 10-8" stroke="#0054A6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'burn'       => '<svg viewBox="0 0 48 48" fill="none"><path d="M24 42c8 0 14-6 14-14 0-8-6-12-8-18-4 4-4 10-4 10s-4-2-6-8c-6 6-10 12-10 16 0 8 6 14 14 14z" fill="#E8F7FD" stroke="#00AEEF" stroke-width="2"/><path d="M24 36c3 0 6-2 6-6" stroke="#0054A6" stroke-width="2.5" stroke-linecap="round"/></svg>',
		'pipeline'   => '<svg viewBox="0 0 48 48" fill="none"><rect x="6" y="10" width="14" height="10" rx="2" fill="#00AEEF"/><rect x="28" y="10" width="14" height="10" rx="2" fill="#0054A6"/><rect x="6" y="28" width="14" height="10" rx="2" fill="#0054A6"/><rect x="28" y="28" width="14" height="10" rx="2" fill="#00AEEF"/><path d="M20 15h8M13 20v8M35 20v8M20 33h8" stroke="#0a0a0a" stroke-width="2"/></svg>',
		'influencer' => '<svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="18" r="8" fill="#E8F7FD" stroke="#00AEEF" stroke-width="2"/><path d="M10 40c2-8 8-12 14-12s12 4 14 12" stroke="#0054A6" stroke-width="2.5"/><path d="M34 12l3-5M38 18h5M34 24l3 4" stroke="#00AEEF" stroke-width="2" stroke-linecap="round"/></svg>',
		'ambassador' => '<svg viewBox="0 0 48 48" fill="none"><path d="M24 6l4 10h10l-8 6 3 10-9-6-9 6 3-10-8-6h10L24 6z" fill="#E8F7FD" stroke="#00AEEF" stroke-width="2"/></svg>',
		'ownership'  => '<svg viewBox="0 0 48 48" fill="none"><rect x="10" y="14" width="28" height="24" rx="3" fill="#E8F7FD" stroke="#00AEEF" stroke-width="2"/><path d="M18 14v-2a6 6 0 0112 0v2" stroke="#0054A6" stroke-width="2.5"/><circle cx="24" cy="26" r="3" fill="#0054A6"/></svg>',
		'instagram'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
		'tiktok'     => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.77 1.52V6.76a4.85 4.85 0 01-1-.07z"/></svg>',
		'youtube'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
		'meta'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M2.5 12c0-2.2 1.3-5 3.5-5s3.2 2.2 4 5-1.3 5-3.5 5-4-2.8-4-5zm12 0c0-2.2 1.3-5 3.5-5s3.5 2.8 3.5 5-1.8 5-3.5 5-4-2.8-4-5zM10 12c.8-2.8 2-5 4-5"/></svg>',
		'ads'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11v2a1 1 0 001 1h2l5 5V5L6 10H4a1 1 0 00-1 1z"/><path d="M16 9a4 4 0 010 6M18.5 7a7 7 0 010 10"/></svg>',
		'star'       => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.6L22 10l-5 4.6L18.2 22 12 18.2 5.8 22 7 14.6 2 10l7.1-1.4L12 2z"/></svg>',
		'spark'      => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1l1.8 6.2L20 9l-6.2 1.8L12 17l-1.8-6.2L4 9l6.2-1.8L12 1z"/></svg>',
		'clock'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg>',
		'users'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3.5"/><circle cx="17" cy="10" r="2.5"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6M14 20c0-2.5 1.5-4.5 4-4.5" stroke-linecap="round"/></svg>',
		'globe'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 3 4 6 4 9s-1.5 6-4 9M12 3c-2.5 3-4 6-4 9s1.5 6 4 9"/></svg>',
		'award'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="9" r="5"/><path d="M8.5 14L7 21l5-2.5L17 21l-1.5-7" stroke-linejoin="round"/></svg>',
		'email'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>',
		'phone'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3.1-8.7A2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.6a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.5-1.1a2 2 0 012.1-.4c.8.3 1.7.5 2.6.6a2 2 0 011.7 2z"/></svg>',
		'linkedin'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.5 8.5h3v11h-3v-11zM8 5.5a1.75 1.75 0 110 3.5 1.75 1.75 0 010-3.5zM11 8.5h2.9v1.5h.1c.4-.8 1.5-1.7 3.1-1.7 3.3 0 3.9 2.2 3.9 5v5.2h-3v-4.6c0-1.1 0-2.5-1.5-2.5s-1.7 1.2-1.7 2.4v4.7H11V8.5z"/></svg>',
		'twitter'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 4h3.1l-6.8 7.8L21.5 20h-6.2l-4.8-6.3L4.8 20H1.7l7.3-8.4L2.5 4h6.4l4.4 5.8L17.5 4zm-1.1 14.3h1.7L7.2 5.6H5.4l11 12.7z"/></svg>',
		'quote'      => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 10H4a4 4 0 014-4v2a2 2 0 00-2 2H5v6h2V10zm9 0h-3a4 4 0 014-4v2a2 2 0 00-2 2h-1v6h2V10z"/></svg>',
	);

	$svg = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['spark'];
	// Match real SVG width attr only (not stroke-width=).
	if ( ! preg_match( '/<svg\b[^>]*\swidth=/i', $svg ) ) {
		$svg = preg_replace( '/<svg\b/', '<svg width="24" height="24"', $svg, 1 );
	}
	$class_attr = trim( 'bt-icon bt-icon--' . sanitize_html_class( $name ) . ' ' . $class );
	return '<span class="' . esc_attr( $class_attr ) . '" aria-hidden="true">' . $svg . '</span>';
}

/**
 * Echo icon.
 *
 * @param string $name  Icon.
 * @param string $class Class.
 */
function brandiv_the_icon( $name, $class = '' ) {
	echo brandiv_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Theme image URL helper.
 *
 * @param string $file Relative to assets/images.
 * @return string
 */
function brandiv_img( $file ) {
	$relative = ltrim( $file, '/' );
	$path     = get_template_directory() . '/assets/images/' . $relative;

	if ( ! file_exists( $path ) ) {
		$svg = preg_replace( '/\.(jpe?g|png|webp)$/i', '.svg', $relative );
		if ( $svg !== $relative && file_exists( get_template_directory() . '/assets/images/' . $svg ) ) {
			$relative = $svg;
		}
	}

	return get_template_directory_uri() . '/assets/images/' . $relative;
}

/**
 * Image URL from ACF/array/string with fallback.
 *
 * @param mixed  $image    ACF image or URL.
 * @param string $fallback Fallback relative path.
 * @return string
 */
function brandiv_image_url( $image, $fallback = '' ) {
	if ( is_array( $image ) && ! empty( $image['url'] ) ) {
		return $image['url'];
	}
	if ( is_numeric( $image ) && (int) $image > 0 ) {
		$url = wp_get_attachment_image_url( (int) $image, 'large' );
		if ( $url ) {
			return $url;
		}
	}
	if ( is_string( $image ) && $image ) {
		return $image;
	}
	return $fallback ? brandiv_img( $fallback ) : '';
}

/**
 * Highlight primary words in a headline (wrap known keywords).
 *
 * @param string $text Headline.
 * @return string
 */
function brandiv_highlight_headline( $text ) {
	$words = array( 'Digital Marketing', 'Brandiv', 'SEO', 'Karachi', 'Pakistan', 'Web Development', 'Social Media' );
	$safe  = esc_html( $text );
	foreach ( $words as $word ) {
		$safe = preg_replace(
			'/\b(' . preg_quote( esc_html( $word ), '/' ) . ')\b/i',
			'<span class="text-primary">$1</span>',
			$safe,
			1
		);
	}
	return nl2br( $safe );
}