<?php
/**
 * Register Instructors CPT
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_instructor_post_type() {
    $labels = array(
        'name' => __( 'Instructors', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Instructor', 'ehba-luxury-academy' ),
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'rewrite' => array( 'slug' => 'instructors' ),
        'show_in_rest' => true,
    );
    register_post_type( 'ehba_instructor', $args );

    // Instructor specialty taxonomy
    $spec_labels = array(
        'name' => __( 'Instructor Specialties', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Instructor Specialty', 'ehba-luxury-academy' ),
    );
    register_taxonomy( 'instructor_specialty', 'ehba_instructor', array(
        'labels' => $spec_labels,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => array( 'slug' => 'instructor-specialty' ),
    ) );
}
add_action( 'init', 'ehba_register_instructor_post_type' );

?>