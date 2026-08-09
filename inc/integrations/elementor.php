<?php
/**
 * Elementor compatibility file - support header/footer override only
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'Elementor\\Plugin' ) ) {
    // Allow Elementor to take over theme locations if user chooses
    add_filter( 'theme_page_templates', function( $templates ) { return $templates; } );
}

?>