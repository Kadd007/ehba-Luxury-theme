<?php
/**
 * Tutor LMS integration layer
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check if Tutor LMS is active.
 *
 * @return bool
 */
function ehba_is_tutor_lms_active() {
    return function_exists( 'tutor' ) || defined( 'TUTOR_VERSION' );
}

/**
 * Register Tutor LMS template path for EHBA theme overrides.
 * This allows the theme to override Tutor templates without modifying the plugin.
 *
 * @return void
 */
function ehba_register_tutor_template_path() {
    if ( ! ehba_is_tutor_lms_active() ) {
        return;
    }

    // Register multiple hooks for compatibility with different Tutor versions
    add_filter( 'tutor_templates_path', function( $path ) {
        return get_template_directory() . '/tutor';
    } );

    add_filter( 'tutor/templates/path', function( $path ) {
        return get_template_directory() . '/tutor';
    } );

    // Ensure theme templates take priority
    add_filter( 'tutor_get_template_path', function( $path ) {
        $theme_path = get_template_directory() . '/tutor/' . basename( $path );
        if ( file_exists( $theme_path ) ) {
            return $theme_path;
        }
        return $path;
    } );
}
add_action( 'init', 'ehba_register_tutor_template_path', 15 );

/**
 * Add EHBA styling classes to Tutor course elements.
 * This ensures course content integrates seamlessly with the EHBA design system.
 *
 * @return void
 */
function ehba_enqueue_tutor_integration_assets() {
    if ( ! ehba_is_tutor_lms_active() ) {
        return;
    }

    // Enqueue a custom stylesheet for Tutor-specific styling integration
    wp_enqueue_style( 'ehba-tutor-integration', EHBA_URI . '/assets/css/ehba-tutor-integration.css', array( 'ehba-components' ), defined( 'EHBA_VERSION' ) ? EHBA_VERSION : wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'ehba_enqueue_tutor_integration_assets', 30 );

/**
 * Prevent duplicate course CPT registration.
 * If Tutor LMS is active, don't register the EHBA fallback course CPT.
 *
 * @return void
 */
function ehba_maybe_disable_fallback_course_cpt() {
    if ( ehba_is_tutor_lms_active() ) {
        // Tutor LMS handles course post type registration
        remove_action( 'init', 'ehba_register_course_post_type' );
    }
}
add_action( 'init', 'ehba_maybe_disable_fallback_course_cpt', 5 );

/**
 * Override Tutor LMS course sections visibility to respect EHBA settings.
 *
 * @param array $sections The course sections array from Tutor.
 * @return array
 */
function ehba_tutor_course_sections_filter( $sections ) {
    // Allow theme to control which sections display
    // This respects Tutor LMS structure while allowing EHBA customization
    return apply_filters( 'ehba_tutor_course_sections', $sections );
}
add_filter( 'tutor_course/single/enabled_sections', 'ehba_tutor_course_sections_filter', 10 );

/**
 * Ensure Tutor course archive pages and dashboard pages use EHBA layout classes.
 * This hook allows styling and layout integration.
 *
 * @return void
 */
function ehba_tutor_archive_integration() {
    if ( ! ehba_is_tutor_lms_active() ) {
        return;
    }

    add_filter( 'body_class', function( $classes ) {
        $post_type = ehba_get_tutor_course_post_type();

        if ( is_post_type_archive( $post_type ) || is_tax( ehba_get_tutor_course_category_taxonomy() ) ) {
            $classes[] = 'ehba-tutor-archive';
        }

        if ( get_post_type() === $post_type ) {
            $classes[] = 'ehba-tutor-single';
        }

        if ( is_page_template( 'page-templates/student-dashboard.php' ) || is_page_template( 'page-templates/instructor-dashboard.php' ) ) {
            $classes[] = 'ehba-tutor-dashboard';
        }

        return $classes;
    } );
}
add_action( 'init', 'ehba_tutor_archive_integration', 20 );

/**
 * Add EHBA button styling to Tutor LMS enrollment buttons.
 * This ensures all CTA buttons match the EHBA design system.
 *
 * @return void
 */
function ehba_tutor_enrollment_button_filter() {
    if ( ! ehba_is_tutor_lms_active() ) {
        return;
    }

    // Hook into Tutor's enrollment button generation
    add_filter( 'tutor_course_enroll_btn_class', function( $class ) {
        return 'ehba-button primary ' . $class;
    } );

    add_filter( 'tutor_course_enroll_text', function( $text ) {
        return esc_html__( 'Enroll Now', 'ehba-luxury-academy' );
    } );
}
add_action( 'init', 'ehba_tutor_enrollment_button_filter', 20 );

?>