<?php
/**
 * Asset enqueues for EHBA theme
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_enqueue_assets() {
    if ( class_exists( 'EHBA_Assets' ) ) {
        EHBA_Assets::instance()->enqueue();
        return;
    }
}
add_action( 'wp_enqueue_scripts', 'ehba_enqueue_assets', 10 );

// Editor styles
function ehba_add_editor_styles() {
    add_theme_support( 'editor-styles' );
    add_editor_style( array( 'assets/css/ehba-core.css', 'assets/css/ehba-components.css' ) );
}
add_action( 'after_setup_theme', 'ehba_add_editor_styles' );

?>