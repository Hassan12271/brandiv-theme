<?php
/**
 * SMTP configuration via theme options.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure PHPMailer with theme SMTP settings.
 *
 * @param PHPMailer\PHPMailer\PHPMailer $phpmailer Mailer instance.
 */
function brandiv_phpmailer_smtp( $phpmailer ) {
	$host = brandiv_option( 'smtp_host' );
	if ( empty( $host ) ) {
		return;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host       = $host;
	$phpmailer->SMTPAuth   = (bool) brandiv_option( 'smtp_auth', true );
	$phpmailer->Port       = (int) brandiv_option( 'smtp_port', 587 );
	$phpmailer->Username   = brandiv_option( 'smtp_username' );
	$phpmailer->Password   = brandiv_option( 'smtp_password' );
	$encryption            = brandiv_option( 'smtp_encryption', 'tls' );

	if ( 'ssl' === $encryption ) {
		$phpmailer->SMTPSecure = 'ssl';
	} elseif ( 'tls' === $encryption ) {
		$phpmailer->SMTPSecure = 'tls';
	} else {
		$phpmailer->SMTPSecure = '';
		$phpmailer->SMTPAutoTLS = false;
	}

	$from_email = brandiv_option( 'from_email' );
	$from_name  = brandiv_option( 'from_name', get_bloginfo( 'name' ) );

	if ( $from_email ) {
		$phpmailer->setFrom( $from_email, $from_name, false );
	}
}
add_action( 'phpmailer_init', 'brandiv_phpmailer_smtp' );

/**
 * Force From email/name from options when set.
 *
 * @param string $from Email.
 * @return string
 */
function brandiv_mail_from( $from ) {
	$custom = brandiv_option( 'from_email' );
	return $custom ? $custom : $from;
}
add_filter( 'wp_mail_from', 'brandiv_mail_from' );

/**
 * Force From name.
 *
 * @param string $name Name.
 * @return string
 */
function brandiv_mail_from_name( $name ) {
	$custom = brandiv_option( 'from_name' );
	return $custom ? $custom : $name;
}
add_filter( 'wp_mail_from_name', 'brandiv_mail_from_name' );

/**
 * Handle contact / strategy form AJAX.
 */
function brandiv_handle_contact() {
	check_ajax_referer( 'brandiv_contact', 'nonce' );

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';

	if ( empty( $name ) || empty( $email ) || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please provide a valid name and email.', 'brandiv' ) ) );
	}

	$to = brandiv_option( 'to_email', get_option( 'admin_email' ) );

	$subject = sprintf(
		/* translators: %s: site name */
		__( '[%s] New strategy call request', 'brandiv' ),
		get_bloginfo( 'name' )
	);

	$body  = "Name: {$name}\n";
	$body .= "Email: {$email}\n";
	if ( $phone ) {
		$body .= "Phone: {$phone}\n";
	}
	$body .= "\nMessage:\n{$message}\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => __( 'Thanks! We will get back to you shortly.', 'brandiv' ) ) );
	}

	wp_send_json_error( array( 'message' => __( 'Could not send email. Please check SMTP settings.', 'brandiv' ) ) );
}
add_action( 'wp_ajax_brandiv_contact', 'brandiv_handle_contact' );
add_action( 'wp_ajax_nopriv_brandiv_contact', 'brandiv_handle_contact' );