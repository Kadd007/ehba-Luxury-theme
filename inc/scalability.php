<?php
/**
 * Scalability preparation helpers for EHBA.
 *
 * Adds upgrade-safe architecture hooks for multi-location, multi-instructor and
 * high-volume growth without replacing existing plugin-driven systems.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register a lightweight location taxonomy for salon branches and future growth.
 *
 * @return void
 */
function ehba_register_scalability_taxonomy() {
    $object_types = array();

    if ( post_type_exists( 'ehba_service' ) ) {
        $object_types[] = 'ehba_service';
    }
    if ( post_type_exists( 'ehba_instructor' ) ) {
        $object_types[] = 'ehba_instructor';
    }
    if ( post_type_exists( 'product' ) ) {
        $object_types[] = 'product';
    }
    if ( post_type_exists( 'tutor_course' ) ) {
        $object_types[] = 'tutor_course';
    }
    if ( post_type_exists( 'courses' ) ) {
        $object_types[] = 'courses';
    }

    $object_types = array_values( array_unique( array_filter( $object_types ) ) );
    if ( empty( $object_types ) ) {
        return;
    }

    $object_types = apply_filters( 'ehba_scalability_location_post_types', $object_types );

    register_taxonomy(
        'ehba_location',
        $object_types,
        array(
            'labels' => array(
                'name' => __( 'Salon Locations', 'ehba-luxury-academy' ),
                'singular_name' => __( 'Salon Location', 'ehba-luxury-academy' ),
                'menu_name' => __( 'Locations', 'ehba-luxury-academy' ),
                'search_items' => __( 'Search locations', 'ehba-luxury-academy' ),
                'all_items' => __( 'All locations', 'ehba-luxury-academy' ),
                'edit_item' => __( 'Edit location', 'ehba-luxury-academy' ),
                'update_item' => __( 'Update location', 'ehba-luxury-academy' ),
                'add_new_item' => __( 'Add new location', 'ehba-luxury-academy' ),
                'new_item_name' => __( 'New location name', 'ehba-luxury-academy' ),
            ),
            'public' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'show_in_rest' => true,
            'hierarchical' => false,
            'rewrite' => array( 'slug' => 'location' ),
            'meta_box_cb' => 'post_tags_meta_box',
        )
    );
}
add_action( 'init', 'ehba_register_scalability_taxonomy', 20 );

/**
 * Return configured business locations for future salon growth.
 *
 * Supports theme mod and taxonomy-based location terms.
 *
 * @param bool $force_refresh Skip cache.
 * @return array<int, array{name:string, slug:string, id:int}>
 */
function ehba_get_business_locations( $force_refresh = false ) {
    $cache_key = 'ehba-business-locations';
    if ( ! $force_refresh ) {
        $cached = wp_cache_get( $cache_key, 'ehba' );
        if ( false !== $cached ) {
            return $cached;
        }
    }

    $locations = array();
    $theme_mod = get_theme_mod( 'ehba_business_locations', '' );

    if ( is_array( $theme_mod ) ) {
        foreach ( $theme_mod as $location ) {
            if ( ! is_array( $location ) ) {
                continue;
            }
            $name = isset( $location['name'] ) ? sanitize_text_field( $location['name'] ) : '';
            $slug = isset( $location['slug'] ) ? sanitize_title( $location['slug'] ) : sanitize_title( $name );
            if ( '' === $name ) {
                continue;
            }
            $locations[] = array(
                'id' => isset( $location['id'] ) ? absint( $location['id'] ) : 0,
                'name' => $name,
                'slug' => $slug,
            );
        }
    } elseif ( is_string( $theme_mod ) ) {
        $parts = array_filter( array_map( 'trim', explode( ',', $theme_mod ) ) );
        foreach ( $parts as $name ) {
            $name = sanitize_text_field( $name );
            if ( '' === $name ) {
                continue;
            }
            $locations[] = array(
                'id' => 0,
                'name' => $name,
                'slug' => sanitize_title( $name ),
            );
        }
    }

    if ( empty( $locations ) ) {
        $terms = get_terms( array(
            'taxonomy' => 'ehba_location',
            'hide_empty' => false,
            'orderby' => 'name',
            'number' => 25,
        ) );
        if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
            foreach ( $terms as $term ) {
                $locations[] = array(
                    'id' => (int) $term->term_id,
                    'name' => sanitize_text_field( $term->name ),
                    'slug' => sanitize_title( $term->slug ),
                );
            }
        }
    }

    $locations = array_values( array_filter( $locations ) );
    wp_cache_set( $cache_key, $locations, 'ehba', 1800 );
    return $locations;
}

/**
 * Return a lightweight scalability readiness summary.
 *
 * @return array<string, mixed>
 */
function ehba_get_scalability_readiness() {
    $locations = ehba_get_business_locations();
    $multi_instructor_ready = post_type_exists( 'ehba_instructor' ) && function_exists( 'get_users' );
    $multi_location_ready = ! empty( $locations );
    $high_volume_ready = function_exists( 'wp_cache_get' ) && function_exists( 'wp_cache_set' );
    $upgrade_safe = true;

    $notes = array();
    if ( $multi_instructor_ready ) {
        $notes[] = __( 'Instructor content can be scaled through a dedicated post type and user-based relationships.', 'ehba-luxury-academy' );
    } else {
        $notes[] = __( 'Add instructor content support to extend beyond a single teaching profile.', 'ehba-luxury-academy' );
    }

    if ( $multi_location_ready ) {
        $notes[] = __( 'Salon locations are configured and ready for future branch-based routing.', 'ehba-luxury-academy' );
    } else {
        $notes[] = __( 'Add salon locations to prepare branch-aware service and staff experiences.', 'ehba-luxury-academy' );
    }

    if ( $high_volume_ready ) {
        $notes[] = __( 'Caching and query wrappers support higher content volume without rebuilding the platform.', 'ehba-luxury-academy' );
    }

    if ( $upgrade_safe ) {
        $notes[] = __( 'Architecture is layered with taxonomies, hooks and helper functions to stay compatible with future upgrades.', 'ehba-luxury-academy' );
    }

    return array(
        'multi_instructor_ready' => $multi_instructor_ready,
        'multi_location_ready' => $multi_location_ready,
        'high_volume_ready' => $high_volume_ready,
        'upgrade_safe' => $upgrade_safe,
        'location_count' => count( $locations ),
        'notes' => $notes,
    );
}

/**
 * Generic cache-aware data accessor.
 *
 * @param string   $cache_key Cache key suffix.
 * @param callable $callback  Callback that returns data.
 * @param int      $ttl       Time to live in seconds.
 * @return mixed
 */
function ehba_get_cached_data( $cache_key, $callback, $ttl = 1800 ) {
    $cache_key = 'ehba-' . sanitize_key( $cache_key );
    $cached = wp_cache_get( $cache_key, 'ehba' );
    if ( false !== $cached ) {
        return $cached;
    }

    $value = $callback();
    wp_cache_set( $cache_key, $value, 'ehba', $ttl );
    return $value;
}

/**
 * Render location labels for a post or term collection.
 *
 * @param int|WP_Post|null $post Optional post or post ID.
 * @return array<int, string>
 */
function ehba_get_post_location_labels( $post = null ) {
    $post_id = $post instanceof WP_Post ? $post->ID : ( is_numeric( $post ) ? (int) $post : 0 );
    if ( ! $post_id ) {
        return array();
    }

    $terms = get_the_terms( $post_id, 'ehba_location' );
    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return array();
    }

    $labels = array();
    foreach ( $terms as $term ) {
        $labels[] = sanitize_text_field( $term->name );
    }

    return array_values( array_unique( $labels ) );
}
