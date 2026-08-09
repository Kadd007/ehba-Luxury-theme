<?php
/**
 * EHBA_Assets
 *
 * Handles enqueueing theme assets in a centralized and testable way.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'EHBA_Assets' ) ) :

class EHBA_Assets {
	/**
	 * Singleton instance
	 *
	 * @var EHBA_Assets
	 */
	private static $instance;

	/**
	 * Track if assets have been registered
	 *
	 * @var bool
	 */
	private $registered = false;

	public static function instance() {
		if ( ! isset( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_and_enqueue' ), 10 );
	}

	/**
	 * Register all core EHBA theme styles and scripts.
	 */
	public function register_assets() {
		if ( $this->registered ) {
			return;
		}

		$ver = defined( 'EHBA_VERSION' ) ? EHBA_VERSION : wp_get_theme()->get( 'Version' );

		// Fonts
		wp_register_style( 'ehba-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:wght@400;700&display=swap', array(), null );

		// Core styles - in the required order
		wp_register_style( 'ehba-core', EHBA_URI . '/assets/css/ehba-core.css', array(), $ver );
		wp_register_style( 'ehba-layout', EHBA_URI . '/assets/css/ehba-layout.css', array( 'ehba-core' ), $ver );
		wp_register_style( 'ehba-components', EHBA_URI . '/assets/css/ehba-components.css', array( 'ehba-layout' ), $ver );

		$load_integrations = ( function_exists( 'ehba_is_woocommerce_active' ) && ehba_is_woocommerce_active() )
			|| ( function_exists( 'ehba_is_tutor_active' ) && ehba_is_tutor_active() )
			|| ( function_exists( 'ehba_is_amelia_active' ) && ehba_is_amelia_active() )
			|| ( function_exists( 'ehba_is_jetengine_active' ) && ehba_is_jetengine_active() )
			|| ( function_exists( 'ehba_is_jetsmartfilters_active' ) && ehba_is_jetsmartfilters_active() )
			|| ( function_exists( 'ehba_is_fluent_forms_active' ) && ehba_is_fluent_forms_active() )
			|| ( function_exists( 'ehba_is_fluentcrm_active' ) && ehba_is_fluentcrm_active() );

		if ( $load_integrations ) {
			wp_register_style( 'ehba-integrations', EHBA_URI . '/assets/css/ehba-integrations.css', array( 'ehba-components' ), $ver );
			wp_register_style( 'ehba-responsive', EHBA_URI . '/assets/css/ehba-responsive.css', array( 'ehba-integrations' ), $ver );
		} else {
			wp_register_style( 'ehba-responsive', EHBA_URI . '/assets/css/ehba-responsive.css', array( 'ehba-components' ), $ver );
		}

		wp_register_style( 'ehba-social', EHBA_URI . '/assets/css/social.css', array( 'ehba-responsive' ), $ver );
		wp_register_style( 'ehba-style', get_stylesheet_uri(), array( 'ehba-responsive' ), $ver );

		// Core scripts - in required order
		wp_register_script( 'ehba-main', EHBA_URI . '/assets/js/main.js', array(), $ver, true );
		wp_script_add_data( 'ehba-main', 'defer', true );

		wp_register_script( 'ehba-navigation', EHBA_URI . '/assets/js/navigation.js', array( 'ehba-main' ), $ver, true );
		wp_script_add_data( 'ehba-navigation', 'defer', true );

		wp_register_script( 'ehba-modal', EHBA_URI . '/assets/js/modal.js', array( 'ehba-main' ), $ver, true );
		wp_script_add_data( 'ehba-modal', 'defer', true );

		// Localize ehba-main
		wp_localize_script( 'ehba-main', 'ehba', array(
			'ajax_url' => esc_url( admin_url( 'admin-ajax.php' ) ),
			'home_url' => esc_url( home_url( '/' ) ),
			'nonce'    => wp_create_nonce( 'ehba-nonce' ),
			'loading_text' => esc_html__( 'Loading booking details…', 'ehba-luxury-academy' ),
			'error_text'   => esc_html__( 'We\'re unable to load appointments right now. Please try again or contact EHBA directly.', 'ehba-luxury-academy' ),
			'retry_text'   => esc_html__( 'Retry', 'ehba-luxury-academy' ),
			'marketing_funnel' => function_exists( 'ehba_get_marketing_funnel_context' ) ? ehba_get_marketing_funnel_context() : '',
			'marketing_stage'  => function_exists( 'ehba_get_marketing_funnel_stage' ) ? ehba_get_marketing_funnel_stage() : '',
		) );

		$this->registered = true;
	}

	/**
	 * Register and enqueue styles and scripts
	 */
	public function register_and_enqueue() {
		$this->register_assets();

		wp_enqueue_style( 'ehba-fonts' );
		wp_enqueue_style( 'ehba-core' );
		wp_enqueue_style( 'ehba-layout' );
		wp_enqueue_style( 'ehba-components' );

		if ( wp_style_is( 'ehba-integrations', 'registered' ) ) {
			wp_enqueue_style( 'ehba-integrations' );
		}
		wp_enqueue_style( 'ehba-responsive' );
		wp_enqueue_style( 'ehba-social' );
		wp_enqueue_style( 'ehba-style' );

		wp_enqueue_script( 'ehba-main' );
		wp_enqueue_script( 'ehba-navigation' );
	}

	/**
	 * Enqueue styles and scripts
	 */
	public function enqueue() {
		$this->register_and_enqueue();
	}
}

endif;
