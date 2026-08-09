<?php
/**
 * EHBA Hooks collector - small utility to centralise hook callbacks
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'EHBA_Hooks' ) ) :

class EHBA_Hooks {
	private static $instance;

	public static function instance() {
		if ( ! isset( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		add_action( 'init', array( $this, 'maybe_disable_gutenberg_styles' ), 20 );
	}

	public function maybe_disable_gutenberg_styles() {
		// Prevent block library from narrowing content; handled by theme CSS
		add_filter( 'should_load_separate_core_block_assets', '__return_false' );
	}
}

endif;
