<?php
/**
 * Brandiv Technologies theme functions.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRANDIV_VERSION', '1.4.4' );
define( 'BRANDIV_DIR', get_template_directory() );
define( 'BRANDIV_URI', get_template_directory_uri() );

require_once BRANDIV_DIR . '/inc/helpers.php';
require_once BRANDIV_DIR . '/inc/icons.php';
require_once BRANDIV_DIR . '/inc/pages.php';
require_once BRANDIV_DIR . '/inc/setup.php';
require_once BRANDIV_DIR . '/inc/cpt.php';
require_once BRANDIV_DIR . '/inc/acf-fields.php';
require_once BRANDIV_DIR . '/inc/smtp.php';
require_once BRANDIV_DIR . '/inc/seed.php';

/**
 * Admin notice if ACF is missing.
 */
function brandiv_acf_notice() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Brandiv theme works best with Advanced Custom Fields (ACF). Please install and activate ACF so Theme Settings, SMTP options, and editable fields appear.', 'brandiv' );
	echo '</p></div>';
}
add_action( 'admin_notices', 'brandiv_acf_notice' );