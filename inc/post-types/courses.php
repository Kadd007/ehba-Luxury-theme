<?php
/**
 * Register Courses post type (fallback if Tutor not installed)
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_course_post_type() {
    $labels = array(
        'name' => __( 'Courses', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Course', 'ehba-luxury-academy' ),
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => false,
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'rewrite' => array( 'slug' => 'courses' ),
        'show_in_rest' => true,
    );
    register_post_type( 'ehba_course', $args );
}
add_action( 'init', 'ehba_register_course_post_type' );

?>