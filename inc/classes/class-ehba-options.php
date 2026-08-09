<?php
/**
 * EHBA Options wrapper
 *
 * Simple wrapper around get_theme_mod with defaults
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'EHBA_Options' ) ) :

class EHBA_Options {
	private static $instance;

	public static function instance() {
		if ( ! isset( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function get( $key, $default = '' ) {
		$value = get_theme_mod( $key );
		if ( null === $value || '' === $value ) {
			return $default;
		}
		return $value;
	}
}

endif;
