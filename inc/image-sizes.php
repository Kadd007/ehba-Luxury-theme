<?php
/**
 * Image sizes used by EHBA theme
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_image_sizes() {
    add_image_size( 'ehba-card', 480, 320, true );
    add_image_size( 'ehba-course', 720, 420, true );
    add_image_size( 'ehba-service', 560, 420, true );
    add_image_size( 'ehba-gallery', 600, 600, true );
}
add_action( 'after_setup_theme', 'ehba_register_image_sizes' );

?>