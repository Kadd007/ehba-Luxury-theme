<?php
/**
 * Academy platform helpers and Tutor LMS wrappers
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add rewrite rules for student and instructor dashboards.
 */
function ehba_add_dashboard_rewrite_rules() {
    add_rewrite_rule( '^student-dashboard/?$', 'index.php?ehba_dashboard=student', 'top' );
    add_rewrite_rule( '^instructor-dashboard/?$', 'index.php?ehba_dashboard=instructor', 'top' );
}
add_action( 'init', 'ehba_add_dashboard_rewrite_rules' );

/**
 * Register dashboard query var.
 *
 * @param array $vars
 * @return array
 */
function ehba_register_dashboard_query_var( $vars ) {
    $vars[] = 'ehba_dashboard';
    return $vars;
}
add_filter( 'query_vars', 'ehba_register_dashboard_query_var' );

/**
 * Use custom dashboard templates for dashboard rewrite rules.
 *
 * @param string $template
 * @return string
 */
function ehba_dashboard_template_include( $template ) {
    $dashboard = get_query_var( 'ehba_dashboard' );
    if ( 'student' === $dashboard && file_exists( get_template_directory() . '/page-templates/student-dashboard.php' ) ) {
        return get_template_directory() . '/page-templates/student-dashboard.php';
    }
    if ( 'instructor' === $dashboard && file_exists( get_template_directory() . '/page-templates/instructor-dashboard.php' ) ) {
        return get_template_directory() . '/page-templates/instructor-dashboard.php';
    }
    return $template;
}
add_filter( 'template_include', 'ehba_dashboard_template_include' );

/**
 * Flush rewrites when the theme is activated to register dashboard routes.
 */
function ehba_flush_rewrite_rules() {
    ehba_add_dashboard_rewrite_rules();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ehba_flush_rewrite_rules' );

/**
 * Get a list of Tutor course category terms.
 *
 * @param int $limit
 * @return array
 */
function ehba_get_tutor_course_categories( $limit = 6 ) {
    $taxonomy = ehba_get_tutor_course_category_taxonomy();
    if ( ! $taxonomy ) {
        return array();
    }
    $terms = get_terms( array(
        'taxonomy' => $taxonomy,
        'hide_empty' => true,
        'number' => $limit,
    ) );
    return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Get the enrolled courses for a student.
 *
 * @param int|null $user_id
 * @return array
 */
function ehba_get_student_enrolled_courses( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id || ! function_exists( 'tutor_utils' ) ) {
        return array();
    }

    $utils = tutor_utils();
    if ( method_exists( $utils, 'get_enrolled_courses' ) ) {
        $courses = $utils->get_enrolled_courses( $user_id );
        if ( is_array( $courses ) ) {
            return $courses;
        }
    }

    return array();
}

/**
 * Get courses assigned to an instructor.
 *
 * @param int|null $user_id
 * @return array
 */
function ehba_get_instructor_courses( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return array();
    }

    if ( function_exists( 'tutor_utils' ) ) {
        $utils = tutor_utils();
        if ( method_exists( $utils, 'get_instructor_courses' ) ) {
            $courses = $utils->get_instructor_courses( $user_id );
            if ( is_array( $courses ) ) {
                return $courses;
            }
        }
    }

    $post_type = ehba_get_tutor_course_post_type();
    $query = new WP_Query( array(
        'post_type' => $post_type,
        'author' => $user_id,
        'posts_per_page' => 12,
    ) );
    return $query->posts;
}

/**
 * Get certificates for a student, if Tutor LMS exposes them.
 *
 * @param int|null $user_id
 * @return array
 */
function ehba_get_user_certificates( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id || ! function_exists( 'tutor_utils' ) ) {
        return array();
    }

    $utils = tutor_utils();
    if ( method_exists( $utils, 'get_user_certificates' ) ) {
        $certificates = $utils->get_user_certificates( $user_id );
        if ( is_array( $certificates ) ) {
            return $certificates;
        }
    }

    return array();
}

/**
 * Get a total student count for the current instructor across their courses.
 *
 * @param int|null $user_id
 * @return int
 */
function ehba_get_instructor_student_count( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return 0;
    }

    $courses = ehba_get_instructor_courses( $user_id );
    $students = 0;
    foreach ( $courses as $course ) {
        $course_id = is_object( $course ) ? (int) $course->ID : (int) $course;
        if ( ! $course_id ) {
            continue;
        }

        if ( function_exists( 'tutor_utils' ) ) {
            $utils = tutor_utils();
            if ( method_exists( $utils, 'get_course_student_count' ) ) {
                $count = (int) $utils->get_course_student_count( $course_id );
                $students += $count;
                continue;
            }
        }

        $student_query = new WP_Query( array(
            'post_type' => ehba_get_tutor_course_post_type(),
            'post__in' => array( $course_id ),
            'posts_per_page' => 1,
            'fields' => 'ids',
        ) );
        if ( $student_query->have_posts() ) {
            // Fallback to a safe, non-destructive approximation when Tutor does not expose the count.
            $students += 0;
        }
    }

    return $students;
}

/**
 * Get a safe instructor earnings summary for display without modifying Tutor LMS.
 *
 * @param int|null $user_id
 * @return array
 */
function ehba_get_instructor_earnings_summary( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return array(
            'total' => 0,
            'currency' => get_woocommerce_currency_symbol() ?: '$',
            'available' => false,
        );
    }

    $summary = array(
        'total' => 0,
        'currency' => get_woocommerce_currency_symbol() ?: '$',
        'available' => false,
    );

    if ( function_exists( 'tutor_utils' ) ) {
        $utils = tutor_utils();
        if ( method_exists( $utils, 'get_instructor_earnings' ) ) {
            $summary['total'] = (float) $utils->get_instructor_earnings( $user_id );
            $summary['available'] = true;
            return $summary;
        }
    }

    return $summary;
}

/**
 * Get user progress for a Tutor course.
 *
 * @param int      $course_id
 * @param int|null $user_id
 * @return int
 */
function ehba_get_user_course_progress( $course_id, $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $course_id || ! $user_id || ! function_exists( 'tutor_utils' ) ) {
        return 0;
    }

    $utils = tutor_utils();
    if ( method_exists( $utils, 'course_progress' ) ) {
        return (int) $utils->course_progress( $course_id, $user_id );
    }
    if ( method_exists( $utils, 'get_course_progress' ) ) {
        return (int) $utils->get_course_progress( $course_id, $user_id );
    }

    return 0;
}

?>