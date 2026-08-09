<?php
/**
 * Register Services post type
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_service_post_type() {
    $labels = array(
        'name' => __( 'Services', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Service', 'ehba-luxury-academy' ),
        'add_new_item' => __( 'Add New Service', 'ehba-luxury-academy' ),
        'edit_item' => __( 'Edit Service', 'ehba-luxury-academy' ),
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'rewrite' => array( 'slug' => 'services' ),
        'show_in_rest' => true,
    );
    register_post_type( 'ehba_service', $args );

    // Service taxonomies
    $cat_labels = array(
        'name' => __( 'Service Categories', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Service Category', 'ehba-luxury-academy' ),
    );
    register_taxonomy( 'service_category', 'ehba_service', array(
        'labels' => $cat_labels,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => array( 'slug' => 'service-category' ),
    ) );

    $aud_labels = array(
        'name' => __( 'Service Audiences', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Service Audience', 'ehba-luxury-academy' ),
    );
    register_taxonomy( 'service_audience', 'ehba_service', array(
        'labels' => $aud_labels,
        'hierarchical' => false,
        'show_in_rest' => true,
        'rewrite' => array( 'slug' => 'service-audience' ),
    ) );
}
add_action( 'init', 'ehba_register_service_post_type' );

?>