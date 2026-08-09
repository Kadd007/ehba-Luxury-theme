<?php
/**
 * Register Team CPT
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_team_post_type() {
    $labels = array(
        'name' => __( 'Team', 'ehba-luxury-academy' ),
        'singular_name' => __( 'Team Member', 'ehba-luxury-academy' ),
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => false,
        'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'rewrite' => array( 'slug' => 'team' ),
        'show_in_rest' => true,
    );
    register_post_type( 'ehba_team', $args );
}
add_action( 'init', 'ehba_register_team_post_type' );

?>