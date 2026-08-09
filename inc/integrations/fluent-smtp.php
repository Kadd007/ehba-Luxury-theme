<?php
/**
 * FluentSMTP compatibility helpers for EHBA mail delivery.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether FluentSMTP is active.
 *
 * @return bool
 */
function ehba_is_fluent_smtp_active() {
	if ( class_exists( 'FluentSMTP\Plugin' ) || class_exists( 'FluentSmtp' ) || class_exists( 'FluentSmtpPlugin' ) ) {
		return true;
	}

	if ( defined( 'FLUENTSMTP_PLUGIN_FILE' ) || defined( 'FLUENTSMTP_VERSION' ) ) {
		return true;
	}

	return false;
}

/**
 * Return the current mail transport status.
 *
 * @return array{active:bool,plugin:string,mode:string}
 */
function ehba_get_mail_transport_status() {
	$status = array(
		'active' => false,
		'plugin' => '',
		'mode'   => 'wp_mail',
	);

	if ( ehba_is_fluent_smtp_active() ) {
		$status['active'] = true;
		$status['plugin'] = 'FluentSMTP';
		$status['mode']   = 'smtp';
	}

	return $status;
}

/**
 * Send mail through WordPress's wp_mail() API so SMTP plugins can handle it.
 *
 * @param string|array $to          Recipient(s).
 * @param string       $subject     Subject.
 * @param string       $message     Message body.
 * @param array        $headers     Headers.
 * @param array        $attachments Attachments.
 * @return bool
 */
function ehba_wp_mail( $to, $subject, $message, $headers = array(), $attachments = array() ) {
	$args = array(
		'to'          => (array) $to,
		'subject'     => $subject,
		'message'     => $message,
		'headers'     => $headers,
		'attachments' => $attachments,
	);

	$args = apply_filters( 'ehba_wp_mail_args', $args );

	if ( ! is_array( $args['headers'] ) ) {
		$args['headers'] = array( $args['headers'] );
	}

	if ( ! is_array( $args['attachments'] ) ) {
		$args['attachments'] = array( $args['attachments'] );
	}

	return wp_mail( $args['to'], $args['subject'], $args['message'], $args['headers'], $args['attachments'] );
}

/**
 * Show a lightweight admin notice recommending SMTP configuration.
 *
 * @return void
 */
function ehba_admin_smtp_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ehba_is_fluent_smtp_active() ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'dashboard' !== $screen->id && 'toplevel_page_ehba-luxury-academy' !== $screen->id ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>' . esc_html__( 'EHBA recommends FluentSMTP (or another SMTP plugin) for reliable WordPress email delivery. Contact forms, booking emails, FluentCRM, WooCommerce, and Tutor LMS notifications will send through wp_mail() and use the configured SMTP transport when available.', 'ehba-luxury-academy' ) . '</p></div>';
}
add_action( 'admin_notices', 'ehba_admin_smtp_notice' );
