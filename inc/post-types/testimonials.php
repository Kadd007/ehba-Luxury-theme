<?php
/**
 * Register Testimonials CPT
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_testimonial_post_type() {
    $labels = array(
        'name' => __( 'Testimonials', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Testimonial', 'ehba-luxury-academy' ),
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => array( 'title', 'editor', 'thumbnail' ),
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'rewrite' => array( 'slug' => 'testimonials' ),
        'show_in_rest' => true,
    );
    register_post_type( 'ehba_testimonial', $args );

    // Testimonial type taxonomy
    $tt_labels = array(
        'name' => __( 'Testimonial Types', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Testimonial Type', 'ehba-luxury-academy' ),
    );
    register_taxonomy( 'testimonial_type', 'ehba_testimonial', array(
        'labels' => $tt_labels,
        'hierarchical' => false,
        'show_in_rest' => true,
        'rewrite' => array( 'slug' => 'testimonial-type' ),
    ) );
}
add_action( 'init', 'ehba_register_testimonial_post_type' );

?>