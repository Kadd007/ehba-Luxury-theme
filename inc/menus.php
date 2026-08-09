<?php
/**
 * Menu registration for EHBA theme
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_menus() {
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'ehba-luxury-academy' ),
        'mobile'  => esc_html__( 'Mobile Menu', 'ehba-luxury-academy' ),
        'footer'  => esc_html__( 'Footer Menu', 'ehba-luxury-academy' ),
    ) );
}
add_action( 'after_setup_theme', 'ehba_register_menus' );

?>