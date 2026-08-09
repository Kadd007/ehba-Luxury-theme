<?php
/**
 * Register meta fields for gallery items
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_register_gallery_meta() {
    $meta = array(
        'gallery_images' => array(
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
        'gallery_video_url' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
        'gallery_featured' => array('type' => 'integer','single'=>true,'show_in_rest'=>true),
        'gallery_description' => array('type' => 'string','single'=>true,'show_in_rest'=>true),
    );

    foreach ( $meta as $key => $args ) {
        register_post_meta( 'ehba_gallery', $key, $args );
    }
}
add_action( 'init', 'ehba_register_gallery_meta' );

?>