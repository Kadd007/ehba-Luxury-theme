<?php
/**
 * JetEngine integration helpers
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve the active post type for a dynamic EHBA content block.
 * Prefers JetEngine-created CPTs when they exist, otherwise falls back to the theme CPT.
 *
 * @param string $fallback Fallback CPT slug.
 * @param array  $candidates JetEngine-compatible CPT slugs.
 * @return string
 */
function ehba_get_dynamic_post_type( $fallback, $candidates = array() ) {
    $candidates = array_unique( array_filter( (array) $candidates ) );
    if ( ! empty( $candidates ) ) {
        foreach ( $candidates as $candidate ) {
            if ( is_string( $candidate ) && '' !== $candidate && post_type_exists( $candidate ) ) {
                return $candidate;
            }
        }
    }

    if ( post_type_exists( $fallback ) ) {
        return $fallback;
    }

    return $fallback;
}

/**
 * Return a dynamic field value safely from a post.
 * Supports direct meta keys and a list of candidate keys.
 *
 * @param int    $post_id Post ID.
 * @param array  $keys    Candidate meta keys.
 * @param mixed  $default Default value.
 * @return mixed
 */
function ehba_get_dynamic_meta_value( $post_id, $keys, $default = '' ) {
    $keys = array_filter( (array) $keys );
    foreach ( $keys as $key ) {
        $value = get_post_meta( (int) $post_id, $key, true );
        if ( '' !== $value && null !== $value && false !== $value ) {
            return $value;
        }
    }

    return $default;
}

/**
 * Return gallery image IDs from either native meta or JetEngine gallery meta.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function ehba_get_dynamic_gallery_ids( $post_id ) {
    $raw = get_post_meta( (int) $post_id, 'gallery_images', true );
    if ( empty( $raw ) ) {
        $raw = get_post_meta( (int) $post_id, 'service_gallery', true );
    }

    if ( empty( $raw ) ) {
        return array();
    }

    if ( is_array( $raw ) ) {
        return array_map( 'intval', array_filter( $raw ) );
    }

    if ( is_string( $raw ) ) {
        $parts = preg_split( '/[ ,]+/', trim( $raw ) );
        if ( ! empty( $parts ) ) {
            return array_values( array_filter( array_map( 'intval', $parts ) ) );
        }
    }

    return array();
}

/**
 * Get the primary image ID for a dynamic content item.
 *
 * @param int $post_id Post ID.
 * @return int
 */
function ehba_get_dynamic_featured_image_id( $post_id ) {
    $gallery_ids = ehba_get_dynamic_gallery_ids( $post_id );
    if ( ! empty( $gallery_ids ) ) {
        return (int) $gallery_ids[0];
    }

    return (int) get_post_thumbnail_id( $post_id );
}

/**
 * Parse a raw meta value into an array of post IDs.
 *
 * @param mixed $value Raw meta value.
 * @return array<int>
 */
function ehba_parse_meta_post_ids( $value ) {
    if ( is_array( $value ) ) {
        return array_values( array_filter( array_map( 'absint', $value ) ) );
    }

    if ( is_numeric( $value ) ) {
        return array( absint( $value ) );
    }

    if ( is_string( $value ) ) {
        $json = json_decode( $value, true );
        if ( is_array( $json ) ) {
            return array_values( array_filter( array_map( 'absint', $json ) ) );
        }

        $parts = preg_split( '/[\s,;|]+/', trim( $value ) );
        return array_values( array_filter( array_map( 'absint', $parts ) ) );
    }

    return array();
}

/**
 * Parse a string list from comma, pipe, semicolon or newline separated values.
 *
 * @param mixed $value Raw value.
 * @return array<string>
 */
function ehba_parse_string_list( $value ) {
    if ( is_array( $value ) ) {
        return array_values( array_filter( array_map( 'sanitize_text_field', $value ) ) );
    }

    if ( ! is_string( $value ) ) {
        return array();
    }

    $value = trim( $value );
    if ( '' === $value ) {
        return array();
    }

    $parts = preg_split( '/[\s,;|\r\n]+/', $value );
    return array_values( array_filter( array_map( 'sanitize_text_field', array_map( 'trim', $parts ) ) ) );
}

/**
 * Retrieve selected post IDs from a JetEngine-style relationship field.
 *
 * @param int   $post_id Post ID.
 * @param array $keys Candidate meta keys.
 * @return array<int>
 */
function ehba_get_jetengine_relationship_ids( $post_id, $keys = array() ) {
    $post_id = absint( $post_id );
    if ( ! $post_id || empty( $keys ) ) {
        return array();
    }

    $related_ids = array();
    foreach ( $keys as $key ) {
        $raw = get_post_meta( $post_id, $key, true );
        if ( '' === $raw || null === $raw ) {
            continue;
        }

        $related_ids = array_merge( $related_ids, ehba_parse_meta_post_ids( $raw ) );
    }

    return array_values( array_unique( array_filter( $related_ids ) ) );
}

/**
 * Get the names of terms attached to a post across candidate taxonomies.
 *
 * @param int   $post_id Post ID.
 * @param array $taxonomies Candidate taxonomies.
 * @return array<string>
 */
function ehba_get_post_term_names( $post_id, $taxonomies = array() ) {
    $post_id = absint( $post_id );
    $term_names = array();

    foreach ( (array) $taxonomies as $taxonomy ) {
        if ( ! taxonomy_exists( $taxonomy ) ) {
            continue;
        }

        $terms = get_the_terms( $post_id, $taxonomy );
        if ( is_array( $terms ) ) {
            foreach ( $terms as $term ) {
                if ( $term instanceof WP_Term && $term->name ) {
                    $term_names[] = sanitize_text_field( $term->name );
                }
            }
        }
    }

    return array_values( array_unique( array_filter( $term_names ) ) );
}

/**
 * Get Tutor course category names from taxonomy or meta.
 *
 * @param int $course_id Course post ID.
 * @return array<string>
 */
function ehba_get_course_category_names( $course_id ) {
    $course_id = absint( $course_id );
    if ( ! $course_id ) {
        return array();
    }

    $names = array();
    $taxonomy = ehba_get_tutor_course_category_taxonomy();
    if ( $taxonomy ) {
        $names = ehba_get_post_term_names( $course_id, array( $taxonomy ) );
    }

    $meta_category = get_post_meta( $course_id, 'course_category', true );
    $names = array_merge( $names, ehba_parse_string_list( $meta_category ) );

    return array_values( array_unique( array_filter( $names ) ) );
}

/**
 * Get EHBA service category names.
 *
 * @param int $service_id Service post ID.
 * @return array<string>
 */
function ehba_get_service_category_names( $service_id ) {
    return ehba_get_post_term_names( absint( $service_id ), array( 'service_category' ) );
}

/**
 * Get WooCommerce product category names.
 *
 * @param int $product_id Product ID.
 * @return array<string>
 */
function ehba_get_product_category_names( $product_id ) {
    $product_id = absint( $product_id );
    if ( ! $product_id ) {
        return array();
    }

    return ehba_get_post_term_names( $product_id, array( 'product_cat' ) );
}

/**
 * Query posts by taxonomy names.
 *
 * @param string $post_type Post type.
 * @param array  $taxonomies Taxonomies to search.
 * @param array  $names Term names.
 * @param array  $exclude_ids Post IDs to exclude.
 * @param int    $limit Number of posts.
 * @return array<int>
 */
function ehba_query_posts_by_taxonomy_names( $post_type, $taxonomies, $names, $exclude_ids = array(), $limit = 4 ) {
    $post_type = sanitize_text_field( $post_type );
    if ( ! post_type_exists( $post_type ) || empty( $taxonomies ) || empty( $names ) ) {
        return array();
    }

    $tax_query = array( 'relation' => 'OR' );
    foreach ( (array) $taxonomies as $taxonomy ) {
        if ( taxonomy_exists( $taxonomy ) ) {
            $tax_query[] = array(
                'taxonomy' => $taxonomy,
                'field'    => 'name',
                'terms'    => $names,
                'operator' => 'IN',
            );
        }
    }

    if ( count( $tax_query ) < 2 ) {
        return array();
    }

    $query = new WP_Query( array(
        'post_type'      => $post_type,
        'posts_per_page' => absint( $limit ),
        'post_status'    => 'publish',
        'post__not_in'   => array_map( 'absint', $exclude_ids ),
        'fields'         => 'ids',
        'tax_query'      => $tax_query,
    ) );

    return $query->posts;
}

/**
 * Query Tutor LMS courses by category meta names.
 *
 * @param array $names Term names.
 * @param array $exclude_ids Post IDs to exclude.
 * @param int   $limit Number of posts.
 * @return array<int>
 */
function ehba_query_courses_by_category_names( $names, $exclude_ids = array(), $limit = 4 ) {
    $post_type = ehba_get_tutor_course_post_type();
    if ( ! post_type_exists( $post_type ) || empty( $names ) ) {
        return array();
    }

    $meta_query = array( 'relation' => 'OR' );
    foreach ( $names as $name ) {
        $meta_query[] = array(
            'key'     => 'course_category',
            'value'   => sanitize_text_field( $name ),
            'compare' => '=',
        );
    }

    $query = new WP_Query( array(
        'post_type'      => $post_type,
        'posts_per_page' => absint( $limit ),
        'post_status'    => 'publish',
        'post__not_in'   => array_map( 'absint', $exclude_ids ),
        'fields'         => 'ids',
        'meta_query'     => $meta_query,
    ) );

    return $query->posts;
}

/**
 * Get related course IDs for a service.
 *
 * @param int $service_id Service post ID.
 * @param int $limit Number of related courses.
 * @return array<int>
 */
function ehba_get_related_courses_for_service( $service_id, $limit = 4 ) {
    $service_id = absint( $service_id );
    if ( ! $service_id ) {
        return array();
    }

    $keys = array( 'related_courses', 'service_related_courses', 'recommended_courses', 'course_recommendations', 'ehba_related_courses' );
    $ids  = ehba_get_jetengine_relationship_ids( $service_id, $keys );
    $course_type = ehba_get_tutor_course_post_type();

    if ( ! empty( $ids ) && post_type_exists( $course_type ) ) {
        $posts = get_posts( array(
            'post_type'      => $course_type,
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_service_category_names( $service_id );
    if ( empty( $names ) ) {
        return array();
    }

    $related = ehba_query_courses_by_category_names( $names, array( $service_id ), $limit );
    if ( count( $related ) < $limit ) {
        $taxonomy = ehba_get_tutor_course_category_taxonomy();
        if ( $taxonomy ) {
            $additional = ehba_query_posts_by_taxonomy_names( $course_type, array( $taxonomy ), $names, $related, $limit );
            $related = array_unique( array_merge( $related, $additional ) );
        }
    }

    return array_slice( array_values( array_filter( $related ) ), 0, absint( $limit ) );
}

/**
 * Get related product IDs for a service.
 *
 * @param int $service_id Service post ID.
 * @param int $limit Number of related products.
 * @return array<int>
 */
function ehba_get_related_products_for_service( $service_id, $limit = 4 ) {
    $service_id = absint( $service_id );
    if ( ! $service_id ) {
        return array();
    }

    $keys = array( 'related_products', 'service_related_products', 'recommended_products', 'product_recommendations', 'ehba_related_products' );
    $ids  = ehba_get_jetengine_relationship_ids( $service_id, $keys );
    if ( ! empty( $ids ) && post_type_exists( 'product' ) ) {
        $posts = get_posts( array(
            'post_type'      => 'product',
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_service_category_names( $service_id );
    if ( empty( $names ) ) {
        return array();
    }

    return ehba_query_posts_by_taxonomy_names( 'product', array( 'product_cat' ), $names, array(), $limit );
}

/**
 * Get related post IDs for a generic post using JetEngine relationship fields.
 *
 * @param int    $post_id
 * @param string $post_type
 * @param array  $keys
 * @param int    $limit
 * @return array<int>
 */
function ehba_get_related_posts_for_post( $post_id, $post_type, $keys = array(), $limit = 4 ) {
    $post_id = absint( $post_id );
    if ( ! $post_id || ! post_type_exists( $post_type ) || empty( $keys ) ) {
        return array();
    }

    $ids = ehba_get_jetengine_relationship_ids( $post_id, $keys );
    if ( ! empty( $ids ) ) {
        $posts = get_posts( array(
            'post_type'      => $post_type,
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    return array();
}

/**
 * Get related service IDs for a native post using existing JetEngine relationships.
 *
 * @param int $post_id
 * @param int $limit
 * @return array<int>
 */
function ehba_get_related_services_for_post( $post_id, $limit = 4 ) {
    $service_type = ehba_get_dynamic_post_type( 'ehba_service', array( 'ehba_service', 'services' ) );
    return ehba_get_related_posts_for_post( $post_id, $service_type, array( 'related_services', 'post_related_services', 'recommended_services', 'service_recommendations', 'ehba_related_services' ), $limit );
}

/**
 * Get related course IDs for a native post using existing JetEngine relationships.
 *
 * @param int $post_id
 * @param int $limit
 * @return array<int>
 */
function ehba_get_related_courses_for_post( $post_id, $limit = 4 ) {
    $course_type = ehba_get_tutor_course_post_type();
    if ( ! post_type_exists( $course_type ) ) {
        return array();
    }

    return ehba_get_related_posts_for_post( $post_id, $course_type, array( 'related_courses', 'post_related_courses', 'recommended_courses', 'course_recommendations', 'ehba_related_courses' ), $limit );
}

/**
 * Get related WooCommerce product IDs for a native post using existing JetEngine relationships.
 *
 * @param int $post_id
 * @param int $limit
 * @return array<int>
 */
function ehba_get_related_products_for_post( $post_id, $limit = 4 ) {
    return ehba_get_related_posts_for_post( $post_id, 'product', array( 'related_products', 'post_related_products', 'recommended_products', 'product_recommendations', 'ehba_related_products' ), $limit );
}

/**
 * Get related gallery IDs for a service.
 *
 * @param int $service_id Service post ID.
 * @param int $limit Number of gallery items.
 * @return array<int>
 */
function ehba_get_related_gallery_for_service( $service_id, $limit = 4 ) {
    $service_id = absint( $service_id );
    if ( ! $service_id || ! post_type_exists( 'ehba_gallery' ) ) {
        return array();
    }

    $keys = array( 'related_gallery', 'service_related_gallery', 'recommended_gallery', 'ehba_related_gallery' );
    $ids  = ehba_get_jetengine_relationship_ids( $service_id, $keys );
    if ( ! empty( $ids ) ) {
        $posts = get_posts( array(
            'post_type'      => 'ehba_gallery',
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_service_category_names( $service_id );
    if ( empty( $names ) ) {
        return array();
    }

    return ehba_query_posts_by_taxonomy_names( 'ehba_gallery', array( 'gallery_category' ), $names, array(), $limit );
}

/**
 * Get related service IDs for a course.
 *
 * @param int $course_id Course post ID.
 * @param int $limit Number of related services.
 * @return array<int>
 */
function ehba_get_related_services_for_course( $course_id, $limit = 4 ) {
    $course_id = absint( $course_id );
    if ( ! $course_id ) {
        return array();
    }

    $keys = array( 'related_services', 'course_related_services', 'recommended_services', 'service_recommendations', 'ehba_related_services' );
    $ids  = ehba_get_jetengine_relationship_ids( $course_id, $keys );
    if ( ! empty( $ids ) && post_type_exists( 'ehba_service' ) ) {
        $posts = get_posts( array(
            'post_type'      => 'ehba_service',
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_course_category_names( $course_id );
    if ( empty( $names ) ) {
        return array();
    }

    return ehba_query_posts_by_taxonomy_names( 'ehba_service', array( 'service_category' ), $names, array(), $limit );
}

/**
 * Get related product IDs for a course.
 *
 * @param int $course_id Course post ID.
 * @param int $limit Number of related products.
 * @return array<int>
 */
function ehba_get_related_products_for_course( $course_id, $limit = 4 ) {
    $course_id = absint( $course_id );
    if ( ! $course_id ) {
        return array();
    }

    $keys = array( 'related_products', 'course_related_products', 'recommended_products', 'product_recommendations', 'ehba_related_products' );
    $ids  = ehba_get_jetengine_relationship_ids( $course_id, $keys );
    if ( ! empty( $ids ) && post_type_exists( 'product' ) ) {
        $posts = get_posts( array(
            'post_type'      => 'product',
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_course_category_names( $course_id );
    if ( empty( $names ) ) {
        return array();
    }

    return ehba_query_posts_by_taxonomy_names( 'product', array( 'product_cat' ), $names, array(), $limit );
}

/**
 * Get related instructor IDs for a course.
 *
 * @param int $course_id Course post ID.
 * @param int $limit Number of related instructors.
 * @return array<int>
 */
function ehba_get_related_instructors_for_course( $course_id, $limit = 4 ) {
    $course_id = absint( $course_id );
    if ( ! $course_id || ! post_type_exists( 'ehba_instructor' ) ) {
        return array();
    }

    $keys = array( 'related_instructors', 'course_instructors', 'ehba_related_instructors' );
    $ids  = ehba_get_jetengine_relationship_ids( $course_id, $keys );
    if ( ! empty( $ids ) ) {
        $posts = get_posts( array(
            'post_type'      => 'ehba_instructor',
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_course_category_names( $course_id );
    if ( empty( $names ) ) {
        return array();
    }

    return ehba_query_posts_by_taxonomy_names( 'ehba_instructor', array( 'instructor_specialty' ), $names, array(), $limit );
}

/**
 * Get related services for a product.
 *
 * @param int $product_id Product ID.
 * @param int $limit Number of related services.
 * @return array<int>
 */
function ehba_get_related_services_for_product( $product_id, $limit = 4 ) {
    $product_id = absint( $product_id );
    if ( ! $product_id ) {
        return array();
    }

    $keys = array( 'related_services', 'product_related_services', 'recommended_services', 'service_recommendations', 'ehba_related_services' );
    $ids  = ehba_get_jetengine_relationship_ids( $product_id, $keys );
    if ( ! empty( $ids ) && post_type_exists( 'ehba_service' ) ) {
        $posts = get_posts( array(
            'post_type'      => 'ehba_service',
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_product_category_names( $product_id );
    if ( empty( $names ) ) {
        return array();
    }

    return ehba_query_posts_by_taxonomy_names( 'ehba_service', array( 'service_category' ), $names, array(), $limit );
}

/**
 * Get related courses for a product.
 *
 * @param int $product_id Product ID.
 * @param int $limit Number of related courses.
 * @return array<int>
 */
function ehba_get_related_courses_for_product( $product_id, $limit = 4 ) {
    $product_id = absint( $product_id );
    if ( ! $product_id ) {
        return array();
    }

    $keys = array( 'related_courses', 'product_related_courses', 'recommended_courses', 'course_recommendations', 'ehba_related_courses' );
    $ids  = ehba_get_jetengine_relationship_ids( $product_id, $keys );
    $course_type = ehba_get_tutor_course_post_type();

    if ( ! empty( $ids ) && post_type_exists( $course_type ) ) {
        $posts = get_posts( array(
            'post_type'      => $course_type,
            'post__in'       => $ids,
            'posts_per_page' => absint( $limit ),
            'orderby'        => 'post__in',
            'post_status'    => 'publish',
            'fields'         => 'ids',
        ) );
        if ( ! empty( $posts ) ) {
            return $posts;
        }
    }

    $names = ehba_get_product_category_names( $product_id );
    if ( empty( $names ) ) {
        return array();
    }

    return ehba_query_courses_by_category_names( $names, array(), $limit );
}

/**
 * Get related beauty categories for a product.
 *
 * @param int $product_id Product ID.
 * @return array<string>
 */
function ehba_get_product_beauty_category_names( $product_id ) {
    return ehba_get_product_category_names( $product_id );
}

/**
 * Render reusable business-recommendation blocks for services, courses, products and posts.
 *
 * These blocks use JetEngine relationships where configured and fall back to WooCommerce/Tutor LMS
 * category-based recommendations when relationships are not present.
 *
 * @param int    $post_id Post ID.
 * @param string $context Context key: service, course, product or post.
 * @return void
 */
function ehba_render_business_recommendations( $post_id = 0, $context = 'service' ) {
    $post_id = absint( $post_id ? $post_id : get_the_ID() );
    if ( ! $post_id ) {
        return;
    }

    $context = sanitize_key( $context );

    if ( 'course' === $context ) {
        $related_services = function_exists( 'ehba_get_related_services_for_course' ) ? ehba_get_related_services_for_course( $post_id, 4 ) : array();
        if ( ! empty( $related_services ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Salon services to support your learning', 'ehba-luxury-academy' ),
                'description' => __( 'Pair this course with salon services and beauty experiences that reinforce your training.', 'ehba-luxury-academy' ),
                'posts'       => $related_services,
                'class'       => 'ehba-related-services',
            ) );
        }

        $related_products = function_exists( 'ehba_get_related_products_for_course' ) ? ehba_get_related_products_for_course( $post_id, 4 ) : array();
        if ( ! empty( $related_products ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Recommended beauty tools', 'ehba-luxury-academy' ),
                'description' => __( 'Discover professional products that support the skills and techniques taught in this course.', 'ehba-luxury-academy' ),
                'posts'       => $related_products,
                'class'       => 'ehba-related-products',
            ) );
        }

        $related_instructors = function_exists( 'ehba_get_related_instructors_for_course' ) ? ehba_get_related_instructors_for_course( $post_id, 4 ) : array();
        if ( ! empty( $related_instructors ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Meet the instructors', 'ehba-luxury-academy' ),
                'description' => __( 'Learn from the specialists behind this course and explore more academy expertise.', 'ehba-luxury-academy' ),
                'posts'       => $related_instructors,
                'class'       => 'ehba-related-instructors',
            ) );
        }

        return;
    }

    if ( 'product' === $context ) {
        $related_services = function_exists( 'ehba_get_related_services_for_product' ) ? ehba_get_related_services_for_product( $post_id, 4 ) : array();
        if ( ! empty( $related_services ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Salon services to complement this product', 'ehba-luxury-academy' ),
                'description' => __( 'Explore salon services that align with the beauty experience of this product.', 'ehba-luxury-academy' ),
                'posts'       => $related_services,
                'class'       => 'ehba-related-services',
            ) );
        }

        $related_courses = function_exists( 'ehba_get_related_courses_for_product' ) ? ehba_get_related_courses_for_product( $post_id, 4 ) : array();
        if ( ! empty( $related_courses ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Courses paired for this product', 'ehba-luxury-academy' ),
                'description' => __( 'Build your confidence with academy courses that match the tools and techniques behind this product.', 'ehba-luxury-academy' ),
                'posts'       => $related_courses,
                'class'       => 'ehba-related-courses',
            ) );
        }

        return;
    }

    if ( 'post' === $context ) {
        $related_services = function_exists( 'ehba_get_related_services_for_post' ) ? ehba_get_related_services_for_post( $post_id, 4 ) : array();
        if ( ! empty( $related_services ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Salon services to explore', 'ehba-luxury-academy' ),
                'description' => __( 'Discover salon services that relate to this topic and elevate your beauty routine.', 'ehba-luxury-academy' ),
                'posts'       => $related_services,
                'class'       => 'ehba-related-services',
            ) );
        }

        $related_courses = function_exists( 'ehba_get_related_courses_for_post' ) ? ehba_get_related_courses_for_post( $post_id, 4 ) : array();
        if ( ! empty( $related_courses ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Courses to expand your skills', 'ehba-luxury-academy' ),
                'description' => __( 'Explore academy courses that support the topic covered in this article.', 'ehba-luxury-academy' ),
                'posts'       => $related_courses,
                'class'       => 'ehba-related-courses',
            ) );
        }

        $related_products = function_exists( 'ehba_get_related_products_for_post' ) ? ehba_get_related_products_for_post( $post_id, 4 ) : array();
        if ( ! empty( $related_products ) ) {
            ehba_render_related_ecosystem_section( array(
                'title'       => __( 'Product recommendations', 'ehba-luxury-academy' ),
                'description' => __( 'Shop beauty products that connect with the advice in this post.', 'ehba-luxury-academy' ),
                'posts'       => $related_products,
                'class'       => 'ehba-related-products',
            ) );
        }

        return;
    }

    $related_courses = function_exists( 'ehba_get_related_courses_for_service' ) ? ehba_get_related_courses_for_service( $post_id, 4 ) : array();
    if ( ! empty( $related_courses ) ) {
        ehba_render_related_ecosystem_section( array(
            'title'       => __( 'Courses to complement this service', 'ehba-luxury-academy' ),
            'description' => __( 'Build your beauty expertise with academy courses that pair perfectly with this treatment.', 'ehba-luxury-academy' ),
            'posts'       => $related_courses,
            'class'       => 'ehba-related-courses',
        ) );
    }

    $related_products = function_exists( 'ehba_get_related_products_for_service' ) ? ehba_get_related_products_for_service( $post_id, 4 ) : array();
    if ( ! empty( $related_products ) ) {
        ehba_render_related_ecosystem_section( array(
            'title'       => __( 'Products for your beauty routine', 'ehba-luxury-academy' ),
            'description' => __( 'Luxury products curated to enhance the results of this service.', 'ehba-luxury-academy' ),
            'posts'       => $related_products,
            'class'       => 'ehba-related-products',
        ) );
    }

    $related_gallery = function_exists( 'ehba_get_related_gallery_for_service' ) ? ehba_get_related_gallery_for_service( $post_id, 4 ) : array();
    if ( ! empty( $related_gallery ) ) {
        ehba_render_related_ecosystem_section( array(
            'title'       => __( 'Beauty inspiration', 'ehba-luxury-academy' ),
            'description' => __( 'Explore service-related beauty looks and gallery content tailored to this experience.', 'ehba-luxury-academy' ),
            'posts'       => $related_gallery,
            'class'       => 'ehba-related-gallery',
        ) );
    }
}

?>