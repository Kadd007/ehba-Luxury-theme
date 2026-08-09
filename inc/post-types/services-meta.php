<?php
/**
 * Register meta fields for services (compatible with JetEngine meta boxes)
 * This file registers meta fields in WP for REST and fallback usage. JetEngine will manage meta boxes in admin.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_service_meta() {
    $meta = array(
        'service_price' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'service_duration' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'service_booking_link' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        '_ehba_amelia_service_id' => array('type' => 'integer','single'=>true,'show_in_rest'=>true),
        'service_featured' => array('type' => 'integer','single'=>true,'show_in_rest'=>true),
        'service_gallery' => array(
            'type'         => 'array',
            'single'       => true,
            'show_in_rest' => array(
                'schema' => array(
                    'type'  => 'array',
                    'items' => array(
                        'type' => 'integer',
                    ),
                ),
            ),
        ),
        'service_short_description' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'service_requirements' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
    );

    foreach ( $meta as $key => $args ) {
        register_post_meta( 'ehba_service', $key, $args );
    }
}
add_action( 'init', 'ehba_register_service_meta' );

?>