<?php
/**
 * Dynamic query helpers for EHBA
 *
 * Provides safe WP_Query wrappers used by homepage and archives.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Generic query wrapper
 *
 * @param array $args
 * @return WP_Query
 */
function ehba_query( $args = array() ) {
    $defaults = array( 'post_status' => 'publish' );
    $args = wp_parse_args( $args, $defaults );
    $query = new WP_Query( $args );
    return $query;
}

/**
 * Get services
 *
 * @param array $args Custom args merged into default query
 * @return WP_Query
 */
function ehba_get_services( $args = array() ) {
    $defaults = array(
        'post_type'      => 'ehba_service',
        'posts_per_page' => isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 9,
        'paged'          => isset( $args['paged'] ) ? (int) $args['paged'] : 1,
    );
    $query_args = wp_parse_args( $args, $defaults );
    return ehba_query( $query_args );
}

/**
 * Get instructors
 *
 * @param array $args
 * @return WP_Query
 */
function ehba_get_instructors( $args = array() ) {
    $defaults = array(
        'post_type' => 'ehba_instructor',
        'posts_per_page' => isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 6,
        'paged' => isset( $args['paged'] ) ? (int) $args['paged'] : 1,
    );
    $query_args = wp_parse_args( $args, $defaults );
    return ehba_query( $query_args );
}

/**
 * Get testimonials
 *
 * @param array $args
 * @return WP_Query
 */
function ehba_get_testimonials( $args = array() ) {
    $defaults = array(
        'post_type' => 'ehba_testimonial',
        'posts_per_page' => isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 6,
        'paged' => isset( $args['paged'] ) ? (int) $args['paged'] : 1,
    );
    $query_args = wp_parse_args( $args, $defaults );
    return ehba_query( $query_args );
}

/**
 * Get gallery items
 *
 * @param array $args
 * @return WP_Query
 */
function ehba_get_gallery( $args = array() ) {
    $defaults = array(
        'post_type' => 'ehba_gallery',
        'posts_per_page' => isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 12,
        'paged' => isset( $args['paged'] ) ? (int) $args['paged'] : 1,
    );
    $query_args = wp_parse_args( $args, $defaults );
    return ehba_query( $query_args );
}

/**
 * Get courses (Tutor LMS integration)
 * Returns a WP_Query of tutor managed courses. Does not duplicate plugin logic.
 *
 * @param array $args
 * @return WP_Query
 */
function ehba_get_courses( $args = array() ) {
    // Tutor uses 'courses' (or 'tutor_course' in some versions). Try both safely.
    $post_type = post_type_exists( 'courses' ) ? 'courses' : ( post_type_exists( 'tutor_course' ) ? 'tutor_course' : 'ehba_course' );

    $defaults = array(
        'post_type' => $post_type,
        'posts_per_page' => isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 6,
        'paged' => isset( $args['paged'] ) ? (int) $args['paged'] : 1,
    );
    $query_args = wp_parse_args( $args, $defaults );
    return ehba_query( $query_args );
}

/**
 * Get featured courses — looks for 'course_featured' meta or JetEngine field
 *
 * @param array $args
 * @return WP_Query
 */
function ehba_get_featured_courses( $args = array() ) {
    $post_type = post_type_exists( 'courses' ) ? 'courses' : ( post_type_exists( 'tutor_course' ) ? 'tutor_course' : 'ehba_course' );
    $defaults = array(
        'post_type' => $post_type,
        'posts_per_page' => isset( $args['posts_per_page'] ) ? (int) $args['posts_per_page'] : 6,
        'paged' => isset( $args['paged'] ) ? (int) $args['paged'] : 1,
        'meta_query' => array(
            array(
                'key' => 'course_featured',
                'value' => '1',
                'compare' => '=',
            ),
        ),
    );
    $query_args = wp_parse_args( $args, $defaults );
    return ehba_query( $query_args );
}

?>