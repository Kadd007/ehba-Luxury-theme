<?php
/**
 * JetSmartFilters integration helpers
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the configured Tutor LMS course filter shortcode.
 * Use a filter to allow theme or site customization.
 *
 * @return string
 */
function ehba_get_tutor_course_filter_shortcode() {
    return trim( (string) apply_filters( 'ehba_tutor_course_filter_shortcode', '' ) );
}

/**
 * Get normalized filter values from the request.
 *
 * @return array
 */
function ehba_get_course_filter_values() {
    $values = array(
        'category' => '',
        'level'    => '',
        'featured' => '',
    );

    if ( isset( $_GET['course_category'] ) ) {
        $values['category'] = sanitize_text_field( wp_unslash( $_GET['course_category'] ) );
    }

    if ( isset( $_GET['course_cat'] ) ) {
        $values['category'] = sanitize_text_field( wp_unslash( $_GET['course_cat'] ) );
    }

    if ( isset( $_GET['course_level'] ) ) {
        $values['level'] = sanitize_text_field( wp_unslash( $_GET['course_level'] ) );
    }

    if ( isset( $_GET['course_featured'] ) ) {
        $values['featured'] = sanitize_text_field( wp_unslash( $_GET['course_featured'] ) );
    }

    return $values;
}

/**
 * Get the configured service filter shortcode.
 *
 * @return string
 */
function ehba_get_service_filter_shortcode() {
    return trim( (string) apply_filters( 'ehba_service_filter_shortcode', '' ) );
}

/**
 * Get normalized service filter values from the request.
 *
 * @return array
 */
function ehba_get_service_filter_values() {
    $values = array(
        'category' => '',
        'audience' => '',
    );

    if ( isset( $_GET['service_category'] ) ) {
        $values['category'] = sanitize_text_field( wp_unslash( $_GET['service_category'] ) );
    }

    if ( isset( $_GET['service_cat'] ) ) {
        $values['category'] = sanitize_text_field( wp_unslash( $_GET['service_cat'] ) );
    }

    if ( isset( $_GET['service_audience'] ) ) {
        $values['audience'] = sanitize_text_field( wp_unslash( $_GET['service_audience'] ) );
    }

    return $values;
}

/**
 * Apply EHBA course filters to the main course archive query when query variables are present.
 *
 * @param WP_Query $query WordPress query object.
 * @return void
 */
function ehba_apply_course_filters_to_query( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    $post_type = ehba_get_tutor_course_post_type();
    $course_types = array( $post_type, 'courses', 'tutor_course' );

    if ( ! $query->is_post_type_archive( $course_types ) && ! $query->is_tax( ehba_get_tutor_course_category_taxonomy() ) ) {
        return;
    }

    $filter_values = ehba_get_course_filter_values();
    $meta_query = (array) $query->get( 'meta_query' );
    $tax_query = (array) $query->get( 'tax_query' );

    if ( ! empty( $filter_values['level'] ) ) {
        $meta_query[] = array(
            'key'     => 'course_level',
            'value'   => $filter_values['level'],
            'compare' => '=',
        );
    }

    if ( ! empty( $filter_values['featured'] ) ) {
        $meta_query[] = array(
            'key'     => 'course_featured',
            'value'   => '1',
            'compare' => '=',
        );
    }

    $taxonomy = ehba_get_tutor_course_category_taxonomy();
    if ( ! empty( $taxonomy ) && ! empty( $filter_values['category'] ) ) {
        $tax_query[] = array(
            'taxonomy' => $taxonomy,
            'field'    => 'slug',
            'terms'    => array( $filter_values['category'] ),
        );
    }

    if ( ! empty( $meta_query ) ) {
        $query->set( 'meta_query', $meta_query );
    }

    if ( ! empty( $tax_query ) ) {
        $query->set( 'tax_query', $tax_query );
    }
}
add_action( 'pre_get_posts', 'ehba_apply_course_filters_to_query', 20 );

/**
 * Apply service filters to the EHBA services archive when request params are present.
 *
 * @param WP_Query $query WordPress query object.
 * @return void
 */
function ehba_apply_service_filters_to_query( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    $service_post_type = ehba_get_dynamic_post_type( 'ehba_service', array( 'ehba_service', 'services' ) );

    if ( $query->is_post_type_archive( $service_post_type ) ) {
        $query->set( 'posts_per_page', 12 );
    }

    if ( ! $query->is_post_type_archive( $service_post_type ) && ! $query->is_tax( array( 'service_category', 'service_audience' ) ) ) {
        return;
    }

    $values = ehba_get_service_filter_values();
    $tax_query = (array) $query->get( 'tax_query' );

    if ( ! empty( $values['category'] ) ) {
        $tax_query[] = array(
            'taxonomy' => 'service_category',
            'field'    => 'slug',
            'terms'    => array( $values['category'] ),
            'operator' => 'IN',
        );
    }

    if ( ! empty( $values['audience'] ) ) {
        $tax_query[] = array(
            'taxonomy' => 'service_audience',
            'field'    => 'slug',
            'terms'    => array( $values['audience'] ),
            'operator' => 'IN',
        );
    }

    if ( ! empty( $tax_query ) ) {
        $query->set( 'tax_query', $tax_query );
    }
}
add_action( 'pre_get_posts', 'ehba_apply_service_filters_to_query', 20 );

/**
 * Render the Tutor course filters if JetSmartFilters is active and a shortcode is configured.
 *
 * @return void
 */
function ehba_get_tutor_course_level_options() {
    return array(
        ''             => __( 'All difficulty levels', 'ehba-luxury-academy' ),
        'Beginner'      => __( 'Beginner', 'ehba-luxury-academy' ),
        'Intermediate'  => __( 'Intermediate', 'ehba-luxury-academy' ),
        'Advanced'      => __( 'Advanced', 'ehba-luxury-academy' ),
    );
}

/**
 * Render a simple native course filter panel when JetSmartFilters is unavailable.
 *
 * @return void
 */
function ehba_render_tutor_course_filters_fallback() {
    $values = ehba_get_course_filter_values();
    $taxonomy = ehba_get_tutor_course_category_taxonomy();
    $categories = array();

    if ( $taxonomy ) {
        $terms = get_terms(
            array(
                'taxonomy'   => $taxonomy,
                'hide_empty' => true,
                'orderby'    => 'name',
                'order'      => 'ASC',
            )
        );
        if ( ! is_wp_error( $terms ) ) {
            $categories = $terms;
        }
    }

    $action = get_post_type_archive_link( ehba_get_tutor_course_post_type() );
    if ( ! $action ) {
        $action = home_url( '/' );
    }

    $reset_url = remove_query_arg( array( 'course_category', 'course_cat', 'course_level', 's', 'course_featured' ), $action );

    echo '<div class="ehba-course-filters ehba-course-filter-panel ehba-glass-panel">';
    echo '<form method="get" action="' . esc_url( $action ) . '" class="ehba-course-filter-form">';
    echo '<div class="ehba-course-filter-grid">';
    $search_value = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
    echo '<label class="ehba-form-field"><span>' . esc_html__( 'Search courses', 'ehba-luxury-academy' ) . '</span><input type="search" name="s" value="' . esc_attr( $search_value ) . '" placeholder="' . esc_attr__( 'Search by course name or skill', 'ehba-luxury-academy' ) . '" /></label>';

    echo '<label class="ehba-form-field"><span>' . esc_html__( 'Category', 'ehba-luxury-academy' ) . '</span><select name="course_category">';
    echo '<option value="">' . esc_html__( 'All categories', 'ehba-luxury-academy' ) . '</option>';
    foreach ( $categories as $term ) {
        if ( ! $term instanceof WP_Term ) {
            continue;
        }
        printf(
            '<option value="%s" %s>%s</option>',
            esc_attr( $term->slug ),
            selected( $values['category'], $term->slug, false ),
            esc_html( $term->name )
        );
    }
    echo '</select></label>';

    echo '<label class="ehba-form-field"><span>' . esc_html__( 'Difficulty', 'ehba-luxury-academy' ) . '</span><select name="course_level">';
    foreach ( ehba_get_tutor_course_level_options() as $key => $label ) {
        printf(
            '<option value="%s" %s>%s</option>',
            esc_attr( $key ),
            selected( $values['level'], $key, false ),
            esc_html( $label )
        );
    }
    echo '</select></label>';

    echo '</div>';
    echo '<div class="ehba-course-filter-actions">';
    echo '<button type="submit" class="ehba-button primary">' . esc_html__( 'Filter Courses', 'ehba-luxury-academy' ) . '</button>';
    if ( ! empty( $values['category'] ) || ! empty( $values['level'] ) || ! empty( $_GET['s'] ) ) {
        echo '<a class="ehba-button secondary" href="' . esc_url( $reset_url ) . '">' . esc_html__( 'Reset Filters', 'ehba-luxury-academy' ) . '</a>';
    }
    echo '</div>';
    echo '</form>';
    echo '</div>';
}

/**
 * Render the Tutor course filters if JetSmartFilters is active and a shortcode is configured.
 * Falls back to a native EHBA filter panel when JetSmartFilters is unavailable.
 *
 * @return void
 */
function ehba_render_tutor_course_filters() {
    if ( ehba_is_jetsmartfilters_active() ) {
        $shortcode = ehba_get_tutor_course_filter_shortcode();
        if ( $shortcode ) {
            echo '<div class="ehba-course-filters">' . do_shortcode( $shortcode ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            return;
        }
    }

    ehba_render_tutor_course_filters_fallback();
}

/**
 * Render the EHBA service filters when JetSmartFilters is active and a shortcode is configured.
 *
 * @return void
 */
function ehba_render_service_filters() {
    if ( ! ehba_is_jetsmartfilters_active() ) {
        return;
    }

    $shortcode = ehba_get_service_filter_shortcode();
    if ( ! $shortcode ) {
        return;
    }

    echo '<div class="ehba-service-filters">' . do_shortcode( $shortcode ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Get the configured gallery filter shortcode.
 *
 * @return string
 */
function ehba_get_gallery_filter_shortcode() {
    return trim( (string) apply_filters( 'ehba_gallery_filter_shortcode', '' ) );
}

/**
 * Get normalized gallery filter values from the request.
 *
 * @return array
 */
function ehba_get_gallery_filter_values() {
    $values = array(
        'category' => '',
    );

    if ( isset( $_GET['gallery_category'] ) ) {
        $values['category'] = sanitize_text_field( wp_unslash( $_GET['gallery_category'] ) );
    }

    if ( isset( $_GET['gallery_cat'] ) ) {
        $values['category'] = sanitize_text_field( wp_unslash( $_GET['gallery_cat'] ) );
    }

    return $values;
}

/**
 * Apply gallery filters to the EHBA gallery archive when request params are present.
 *
 * @param WP_Query $query WordPress query object.
 * @return void
 */
function ehba_apply_gallery_filters_to_query( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( ! $query->is_post_type_archive( 'ehba_gallery' ) && ! $query->is_tax( 'gallery_category' ) ) {
        return;
    }

    $values = ehba_get_gallery_filter_values();
    $tax_query = (array) $query->get( 'tax_query' );

    if ( ! empty( $values['category'] ) ) {
        $tax_query[] = array(
            'taxonomy' => 'gallery_category',
            'field'    => 'slug',
            'terms'    => array( $values['category'] ),
            'operator' => 'IN',
        );
    }

    if ( ! empty( $tax_query ) ) {
        $query->set( 'tax_query', $tax_query );
    }
}
add_action( 'pre_get_posts', 'ehba_apply_gallery_filters_to_query', 20 );

/**
 * Render the EHBA gallery filters when JetSmartFilters is active and a shortcode is configured.
 *
 * @return void
 */
function ehba_render_gallery_filters() {
    if ( ! ehba_is_jetsmartfilters_active() ) {
        return;
    }

    $shortcode = ehba_get_gallery_filter_shortcode();
    if ( ! $shortcode ) {
        return;
    }

    echo '<div class="ehba-gallery-filters">' . do_shortcode( $shortcode ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Get CSS classes for a Tutor LMS course listing.
 * This adds JetSmartFilters listing support when available.
 *
 * @return string
 */
function ehba_get_tutor_course_listing_classes() {
    $classes = array( 'ehba-cards-grid', 'ehba-course-grid' );
    if ( ehba_is_jetsmartfilters_active() ) {
        $classes[] = 'jet-listing-grid';
    }
    return implode( ' ', array_map( 'sanitize_html_class', $classes ) );
}

?>