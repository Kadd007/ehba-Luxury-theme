<?php
/**
 * Theme setup for EHBA Luxury Academy
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_setup_theme() {
    // Translation
    load_theme_textdomain( 'ehba-luxury-academy', get_template_directory() . '/languages' );

    // Title tag
    add_theme_support( 'title-tag' );

    // Post thumbnails
    add_theme_support( 'post-thumbnails' );

    // Custom logo
    add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 300, 'flex-width' => true, 'flex-height' => true ) );

    // Responsive embeds
    add_theme_support( 'responsive-embeds' );

    // Wide & full alignment
    add_theme_support( 'align-wide' );

    // Editor styles
    add_theme_support( 'editor-styles' );
    add_editor_style( array( 'assets/css/ehba-core.css', 'assets/css/ehba-components.css' ) );

    // HTML5
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

    // Register default menus (menus.php also registers, but ensure defaults)
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'ehba-luxury-academy' ),
        'mobile'  => esc_html__( 'Mobile Menu', 'ehba-luxury-academy' ),
        'footer'  => esc_html__( 'Footer Menu', 'ehba-luxury-academy' ),
    ) );
}
add_action( 'after_setup_theme', 'ehba_setup_theme' );

?>