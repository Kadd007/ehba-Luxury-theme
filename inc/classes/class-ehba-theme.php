<?php
/**
 * EHBA_Theme core class
 *
 * Bootstraps the theme: setup, hooks, integrations
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'EHBA_Theme' ) ) :

class EHBA_Theme {
	/**
	 * Singleton instance
	 *
	 * @var EHBA_Theme
	 */
	private static $instance;

	/**
	 * Get instance
	 *
	 * @return EHBA_Theme
	 */	
	public static function instance() {
		if ( ! isset( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->includes();
		$this->init_hooks();
	}

	/**
	 * Include additional files
	 */
	protected function includes() {
		// Integrations
		$integrations = EHBA_PATH . '/inc/integrations';
		if ( is_dir( $integrations ) ) {
			$files = glob( $integrations . '/*.php' );
			if ( $files ) {
				foreach ( $files as $file ) {
					require_once $file;
				}
			}
		}

		// Post types
		$post_types = EHBA_PATH . '/inc/post-types';
		if ( is_dir( $post_types ) ) {
			$files = glob( $post_types . '/*.php' );
			if ( $files ) {
				foreach ( $files as $file ) {
					require_once $file;
				}
			}
		}

		// Classes
		$classes = EHBA_PATH . '/inc/classes';
		if ( is_dir( $classes ) ) {
			$files = glob( $classes . '/*.php' );
			if ( $files ) {
				foreach ( $files as $file ) {
					if ( basename( $file ) !== basename( __FILE__ ) ) {
						require_once $file;
					}
				}
			}
		}
	}

	/**
	 * Initialize hooks
	 */
	protected function init_hooks() {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
		add_action( 'widgets_init', array( $this, 'register_sidebars' ) );
	}

	/**
	 * Theme setup logic
	 */
	public function setup() {
		// Editor style
		add_editor_style( EHBA_URI . '/assets/css/ehba-core.css' );
	}

	/**
	 * Enqueue assets via EHBA_Assets if available
	 */
	public function enqueue_assets() {
		if ( class_exists( 'EHBA_Assets' ) ) {
			EHBA_Assets::instance()->enqueue();
		}
	}

	/**
	 * Register widget areas
	 */
	public function register_sidebars() {
		register_sidebar( array(
			'name' => __( 'Footer Column 1', 'ehba-luxury-academy' ),
			'id' => 'footer-1',
			'before_widget' => '<div class="ehba-footer-widget">',
			'after_widget' => '</div>',
			'before_title' => '<h4 class="ehba-footer-title">',
			'after_title' => '</h4>',
		) );

		register_sidebar( array(
			'name' => __( 'Footer Column 2', 'ehba-luxury-academy' ),
			'id' => 'footer-2',
			'before_widget' => '<div class="ehba-footer-widget">',
			'after_widget' => '</div>',
			'before_title' => '<h4 class="ehba-footer-title">',
			'after_title' => '</h4>',
		) );

		register_sidebar( array(
			'name' => __( 'Footer Column 3', 'ehba-luxury-academy' ),
			'id' => 'footer-3',
			'before_widget' => '<div class="ehba-footer-widget">',
			'after_widget' => '</div>',
			'before_title' => '<h4 class="ehba-footer-title">',
			'after_title' => '</h4>',
		) );

		register_sidebar( array(
			'name' => __( 'Footer Column 4', 'ehba-luxury-academy' ),
			'id' => 'footer-4',
			'before_widget' => '<div class="ehba-footer-widget">',
			'after_widget' => '</div>',
			'before_title' => '<h4 class="ehba-footer-title">',
			'after_title' => '</h4>',
		) );
	}

}

endif;
