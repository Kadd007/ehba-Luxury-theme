<?php
/**
 * Register meta fields for instructors (compatible with JetEngine meta boxes)
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_instructor_meta() {
    $meta = array(
        'instructor_position' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'years_experience' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'certifications' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'instagram_url' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'facebook_url' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'linkedin_url' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'featured_instructor' => array('type' => 'integer','single'=>true,'show_in_rest'=>true),
    );

    foreach ( $meta as $key => $args ) {
        register_post_meta( 'ehba_instructor', $key, $args );
    }
}
add_action( 'init', 'ehba_register_instructor_meta' );

?>