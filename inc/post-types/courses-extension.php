<?php
/**
 * Register extension meta for Tutor LMS courses (JetEngine friendly)
 * Does not modify Tutor internals; provides a place for additional fields.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_course_extension_meta() {
    // Try to attach to the Tutor LMS course post type if exists, otherwise 'ehba_course'
    $post_type = post_type_exists( 'courses' ) ? 'courses' : ( post_type_exists( 'tutor_course' ) ? 'tutor_course' : 'ehba_course' );

    $meta = array(
        'course_level' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
        'course_duration' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
        'course_certificate' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
        'course_certificate_name' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
        'course_learning_outcomes' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
        'course_requirements' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
        'course_tools_required' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
        'course_featured' => array( 'type' => 'integer', 'single' => true, 'show_in_rest' => true ),
        'course_category' => array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ),
    );

    foreach ( $meta as $key => $args ) {
        register_post_meta( $post_type, $key, $args );
    }
}
add_action( 'init', 'ehba_register_course_extension_meta' );

?>