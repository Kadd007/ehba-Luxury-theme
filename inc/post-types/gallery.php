<?php
/**
 * Register Gallery CPT
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_gallery_post_type() {
    $labels = array(
        'name' => __( 'Galleries', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Gallery', 'ehba-luxury-academy' ),
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => array( 'title', 'editor', 'thumbnail' ),
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'rewrite' => array( 'slug' => 'gallery' ),
        'show_in_rest' => true,
    );
    register_post_type( 'ehba_gallery', $args );

    // Gallery category taxonomy
    $gc_labels = array(
        'name' => __( 'Gallery Categories', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Gallery Category', 'ehba-luxury-academy' ),
    );
    register_taxonomy( 'gallery_category', 'ehba_gallery', array(
        'labels' => $gc_labels,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => array( 'slug' => 'gallery-category' ),
    ) );
}
add_action( 'init', 'ehba_register_gallery_post_type' );

?>