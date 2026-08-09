<?php
/**
 * EHBA Luxury Academy Theme functions
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

// Theme constants
if ( ! defined( 'EHBA_VERSION' ) ) {
	define( 'EHBA_VERSION', '1.0.0' );
}
if ( ! defined( 'EHBA_PATH' ) ) {
	define( 'EHBA_PATH', get_template_directory() );
}
if ( ! defined( 'EHBA_URI' ) ) {
	define( 'EHBA_URI', get_template_directory_uri() );
}

// Required files
$required_files = array(
	EHBA_PATH . '/inc/setup.php',
	EHBA_PATH . '/inc/helpers.php',
	EHBA_PATH . '/inc/enqueue.php',
	EHBA_PATH . '/inc/security.php',
	EHBA_PATH . '/inc/migration.php',
	EHBA_PATH . '/inc/demo-content.php',
	EHBA_PATH . '/inc/customizer.php',
	EHBA_PATH . '/inc/widgets.php',
	EHBA_PATH . '/inc/emails.php',
	EHBA_PATH . '/inc/analytics.php',
	EHBA_PATH . '/inc/social.php',
	EHBA_PATH . '/inc/integrations/fluent.php',
	EHBA_PATH . '/inc/integrations/fluent-smtp.php',
	EHBA_PATH . '/inc/integrations/jetengine.php',
	EHBA_PATH . '/inc/integrations/jetsmartfilters.php',
	EHBA_PATH . '/inc/integrations/woocommerce.php',
	EHBA_PATH . '/inc/integrations/tutor-lms.php',
	EHBA_PATH . '/inc/integrations/amelia.php',
	EHBA_PATH . '/inc/integrations/elementor.php',
	EHBA_PATH . '/inc/integrations/rank-math.php',
	EHBA_PATH . '/inc/template-functions.php',
	EHBA_PATH . '/inc/user-experience.php',
	EHBA_PATH . '/inc/image-sizes.php',
	EHBA_PATH . '/inc/menus.php',
	EHBA_PATH . '/inc/queries.php',
	EHBA_PATH . '/inc/scalability.php',
	EHBA_PATH . '/inc/academy.php',
	EHBA_PATH . '/inc/membership.php',
	EHBA_PATH . '/inc/community.php',
	EHBA_PATH . '/inc/admin.php',
	EHBA_PATH . '/inc/classes/class-ehba-theme.php',
	EHBA_PATH . '/inc/classes/class-ehba-assets.php',
	EHBA_PATH . '/inc/classes/class-ehba-hooks.php',
	EHBA_PATH . '/inc/classes/class-ehba-options.php',
);

foreach ( $required_files as $file ) {
	if ( file_exists( $file ) ) {
		require_once $file;
	} else {
		// Fail gracefully but log when WP_DEBUG is on
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( sprintf( 'EHBA missing required file: %s', $file ) );
		}
	}
}

// Initialize theme
if ( class_exists( 'EHBA_Theme' ) ) {
	EHBA_Theme::instance();
}

?>