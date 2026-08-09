<?php
/**
 * Register meta fields for testimonials
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_testimonial_meta() {
    $meta = array(
        'client_name' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'client_photo' => array('type' => 'integer','single'=>true,'show_in_rest'=>true),
        'rating' => array('type' => 'number','single'=>true,'show_in_rest'=>true),
        'service_or_course' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'testimonial_text' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'featured_testimonial' => array('type' => 'integer','single'=>true,'show_in_rest'=>true),
    );

    foreach ( $meta as $key => $args ) {
        register_post_meta( 'ehba_testimonial', $key, $args );
    }
}
add_action( 'init', 'ehba_register_testimonial_meta' );

?>