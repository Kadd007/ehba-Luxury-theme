<?php
/**
 * Membership compatibility layer for EHBA platform access.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check if a membership plugin is active.
 *
 * @return bool
 */
function ehba_is_membership_plugin_active() {
    return ehba_is_memberpress_active() || ehba_is_pmpro_active() || ehba_is_wc_memberships_active();
}

/**
 * Check whether MemberPress is active.
 *
 * @return bool
 */
function ehba_is_memberpress_active() {
    return class_exists( 'MemberPress' ) || class_exists( 'MeprRule' );
}

/**
 * Check whether Paid Memberships Pro is active.
 *
 * @return bool
 */
function ehba_is_pmpro_active() {
    return function_exists( 'pmpro_hasMembershipLevel' );
}

/**
 * Check whether WooCommerce Memberships is active.
 *
 * @return bool
 */
function ehba_is_wc_memberships_active() {
    return function_exists( 'wc_memberships_is_user_active_member' ) || class_exists( 'WC_Memberships_User_Memberships' );
}

/**
 * Determine whether a user has an active premium membership.
 *
 * @param int|null $user_id
 * @return bool
 */
function ehba_is_premium_member( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return false;
    }

    if ( ehba_is_pmpro_active() && function_exists( 'pmpro_hasMembershipLevel' ) && pmpro_hasMembershipLevel( null, $user_id ) ) {
        return true;
    }

    if ( ehba_is_wc_memberships_active() && function_exists( 'wc_memberships_is_user_active_member' ) && wc_memberships_is_user_active_member( $user_id ) ) {
        return true;
    }

    if ( ehba_is_memberpress_active() && class_exists( 'MeprUser' ) ) {
        $mepr_user = new MeprUser( $user_id );
        if ( method_exists( $mepr_user, 'is_already_paid' ) && $mepr_user->is_already_paid() ) {
            return true;
        }
    }

    return false;
}

/**
 * Return a normalized user access level for EHBA experiences.
 *
 * @param int|null $user_id
 * @return string
 */
function ehba_get_user_access_level( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return 'visitor';
    }

    if ( ehba_is_admin( $user_id ) ) {
        return 'administrator';
    }

    if ( ehba_is_instructor( $user_id ) ) {
        return 'instructor';
    }

    if ( ehba_is_student( $user_id ) ) {
        return 'student';
    }

    if ( ehba_is_premium_member( $user_id ) ) {
        return 'premium_member';
    }

    if ( user_can( $user_id, 'read' ) ) {
        return 'client';
    }

    return 'visitor';
}

/**
 * Add a role-based CSS class to the page body.
 *
 * @param array $classes
 * @return array
 */
function ehba_membership_body_classes( $classes ) {
    $access_level = ehba_get_user_access_level();
    if ( 'visitor' !== $access_level ) {
        $classes[] = 'ehba-user-' . sanitize_html_class( $access_level );
    }

    return $classes;
}
add_filter( 'body_class', 'ehba_membership_body_classes' );

/**
 * Determine whether a user can access protected academy content.
 *
 * @param int|null $user_id
 * @param array    $required_capabilities
 * @return bool
 */
function ehba_can_access_protected_content( $user_id = null, $required_capabilities = array() ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return false;
    }

    if ( ehba_is_admin( $user_id ) ) {
        return true;
    }

    if ( ! empty( $required_capabilities ) ) {
        foreach ( (array) $required_capabilities as $capability ) {
            if ( current_user_can( $capability ) || user_can( $user_id, $capability ) ) {
                return true;
            }
        }
    }

    return ehba_user_has_academy_access( $user_id );
}

/**
 * Return a membership notice for restricted student/instructor pages.
 *
 * @return string
 */
function ehba_required_membership_notice() {
    $account_url = ehba_get_user_account_url();
    $message = '';
    $button_label = esc_html__( 'Manage account', 'ehba-luxury-academy' );
    $button_url = $account_url;

    if ( ! is_user_logged_in() ) {
        $message = esc_html__( 'Please sign in or register to access this academy experience.', 'ehba-luxury-academy' );
        $button_label = esc_html__( 'Log in', 'ehba-luxury-academy' );
        $button_url = wp_login_url( get_permalink() );
    } elseif ( ! ehba_user_has_academy_access() ) {
        $message = esc_html__( 'Your current account does not yet include this content. Join a student or instructor experience, or activate a premium membership to continue.', 'ehba-luxury-academy' );
        $button_label = esc_html__( 'Manage access', 'ehba-luxury-academy' );
    }

    $actions = array();
    if ( ! is_user_logged_in() ) {
        $actions[] = '<a class="ehba-button secondary" href="' . esc_url( wp_login_url( get_permalink() ) ) . '">' . esc_html__( 'Log in', 'ehba-luxury-academy' ) . '</a>';
        if ( get_option( 'users_can_register' ) ) {
            $actions[] = '<a class="ehba-button" href="' . esc_url( wp_registration_url() ) . '">' . esc_html__( 'Register', 'ehba-luxury-academy' ) . '</a>';
        }
    } elseif ( ehba_is_membership_plugin_active() ) {
        $actions[] = '<a class="ehba-button secondary" href="' . esc_url( $account_url ) . '">' . esc_html__( 'Manage account', 'ehba-luxury-academy' ) . '</a>';
    } else {
        $actions[] = '<a class="ehba-button secondary" href="' . esc_url( $account_url ) . '">' . esc_html__( 'Open account', 'ehba-luxury-academy' ) . '</a>';
    }

    return sprintf(
        '<div class="ehba-membership-notice"><p>%s</p>%s</div>',
        esc_html( $message ),
        implode( '', $actions )
    );
}

/**
 * Determine whether a user has academy access.
 *
 * @param int|null $user_id
 * @return bool
 */
function ehba_user_has_academy_access( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return false;
    }

    if ( ehba_is_admin( $user_id ) || ehba_is_instructor( $user_id ) || ehba_is_student( $user_id ) ) {
        return true;
    }

    return ehba_is_premium_member( $user_id );
}

/**
 * Render a protected content gate for future premium academy sections.
 *
 * @param array  $required_capabilities
 * @param string $fallback_message
 * @return string
 */
function ehba_membership_gate( $required_capabilities = array(), $fallback_message = '' ) {
    $user_id = get_current_user_id();
    if ( ehba_can_access_protected_content( $user_id, $required_capabilities ) ) {
        return '';
    }

    if ( empty( $fallback_message ) ) {
        $fallback_message = esc_html__( 'This area is available to active students, instructors, members, or administrators.', 'ehba-luxury-academy' );
    }

    return sprintf(
        '<div class="ehba-membership-gate"><p>%s</p>%s</div>',
        esc_html( $fallback_message ),
        ehba_required_membership_notice()
    );
}

/**
 * Resolve access requirements stored on a post.
 *
 * @param int $post_id
 * @return array{access_levels:array<string>,required_capabilities:array<string>,require_login:bool,message:string}
 */
function ehba_get_post_access_requirements( $post_id = 0 ) {
    $post_id = $post_id ? (int) $post_id : get_the_ID();
    if ( ! $post_id ) {
        return array();
    }

    $access_levels = array();
    $stored_levels = get_post_meta( $post_id, '_ehba_access_level', true );
    if ( ! empty( $stored_levels ) ) {
        $access_levels = array_filter( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $stored_levels ) ) ) ) );
    }

    $required_capabilities = array();
    $stored_capabilities = get_post_meta( $post_id, '_ehba_required_capability', true );
    if ( ! empty( $stored_capabilities ) ) {
        $required_capabilities = array_filter( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $stored_capabilities ) ) ) ) );
    }

    $require_login = (bool) get_post_meta( $post_id, '_ehba_require_login', true );
    $message = get_post_meta( $post_id, '_ehba_access_message', true );

    if ( empty( $access_levels ) && empty( $required_capabilities ) && ! $require_login ) {
        return array();
    }

    return array(
        'access_levels'         => array_map( 'sanitize_key', $access_levels ),
        'required_capabilities' => array_map( 'sanitize_key', $required_capabilities ),
        'require_login'         => $require_login,
        'message'               => is_string( $message ) ? wp_kses_post( $message ) : '',
    );
}

/**
 * Check whether a user satisfies a required access level.
 *
 * @param string $level
 * @param int|null $user_id
 * @return bool
 */
function ehba_user_matches_access_level( $level, $user_id = null ) {
    $level = sanitize_key( $level );
    $user_id = $user_id ? (int) $user_id : get_current_user_id();

    if ( '' === $level || 'visitor' === $level ) {
        return true;
    }

    if ( 'client' === $level || 'registered' === $level ) {
        return (bool) $user_id;
    }

    if ( 'student' === $level ) {
        return ehba_is_student( $user_id );
    }

    if ( 'member' === $level || 'premium' === $level || 'premium_member' === $level ) {
        return ehba_is_premium_member( $user_id );
    }

    if ( 'instructor' === $level ) {
        return ehba_is_instructor( $user_id );
    }

    if ( 'administrator' === $level || 'admin' === $level ) {
        return ehba_is_admin( $user_id );
    }

    return false;
}

/**
 * Check whether a user can access content protected by EHBA access requirements.
 *
 * @param int $post_id
 * @param int|null $user_id
 * @return bool
 */
function ehba_user_can_access_post( $post_id = 0, $user_id = null ) {
    $post_id = $post_id ? (int) $post_id : get_the_ID();
    if ( ! $post_id ) {
        return true;
    }

    $requirements = ehba_get_post_access_requirements( $post_id );
    if ( empty( $requirements ) ) {
        return true;
    }

    $user_id = $user_id ? (int) $user_id : get_current_user_id();

    if ( ! empty( $requirements['required_capabilities'] ) ) {
        foreach ( $requirements['required_capabilities'] as $capability ) {
            if ( current_user_can( $capability ) || user_can( $user_id, $capability ) ) {
                return true;
            }
        }
    }

    if ( ! empty( $requirements['access_levels'] ) ) {
        foreach ( $requirements['access_levels'] as $level ) {
            if ( ehba_user_matches_access_level( $level, $user_id ) ) {
                return true;
            }
        }
    }

    if ( ! empty( $requirements['require_login'] ) && $user_id ) {
        return true;
    }

    return false;
}

/**
 * Render a protected-content notice for pages and posts.
 *
 * @param int $post_id
 * @return string
 */
function ehba_render_protected_content_notice( $post_id = 0 ) {
    $post_id = $post_id ? (int) $post_id : get_the_ID();
    $requirements = ehba_get_post_access_requirements( $post_id );
    $message = ! empty( $requirements['message'] ) ? $requirements['message'] : esc_html__( 'This content is reserved for registered clients, academy students, premium members, instructors, or administrators.', 'ehba-luxury-academy' );

    return sprintf(
        '<div class="ehba-membership-gate"><p>%s</p>%s</div>',
        wp_kses_post( $message ),
        ehba_required_membership_notice()
    );
}

/**
 * Restrict post content when EHBA access requirements are present.
 *
 * @param string $content
 * @return string
 */
function ehba_filter_protected_content( $content ) {
    if ( is_admin() || ! is_singular() || post_password_required() ) {
        return $content;
    }

    $post_id = get_the_ID();
    if ( ! $post_id ) {
        return $content;
    }

    $requirements = ehba_get_post_access_requirements( $post_id );
    if ( empty( $requirements ) ) {
        return $content;
    }

    if ( ehba_user_can_access_post( $post_id ) ) {
        return $content;
    }

    return ehba_render_protected_content_notice( $post_id );
}
add_filter( 'the_content', 'ehba_filter_protected_content', 20 );

/**
 * Send a student notification email and trigger an EHBA event.
 *
 * @param int    $user_id
 * @param string $subject
 * @param string $message
 * @return bool
 */
function ehba_send_student_notification( $user_id, $subject, $message ) {
    $user = get_userdata( $user_id );
    if ( ! $user || ! is_email( $user->user_email ) ) {
        return false;
    }

    $mail_subject = wp_strip_all_tags( $subject );
    $headers = array( 'Content-Type: text/html; charset=UTF-8' );
    $sent = ehba_wp_mail( $user->user_email, $mail_subject, wpautop( wp_kses_post( $message ) ), $headers );

    do_action( 'ehba_student_notification_sent', $user_id, $subject, $message, $sent );
    return (bool) $sent;
}

/**
 * Trigger an enrollment successful event. Use this hook for Tutor LMS and WooCommerce enrollment flows.
 *
 * @param int $user_id
 * @param int $course_id
 */
function ehba_trigger_enrollment_success( $user_id, $course_id ) {
    do_action( 'ehba_enrollment_successful', $user_id, $course_id );
}

/**
 * Trigger a course completion event.
 *
 * @param int $user_id
 * @param int $course_id
 */
function ehba_trigger_course_completion( $user_id, $course_id ) {
    do_action( 'ehba_course_completed', $user_id, $course_id );
}

/**
 * Trigger a certificate earned event.
 *
 * @param int $user_id
 * @param int $certificate_id
 */
function ehba_trigger_certificate_earned( $user_id, $certificate_id ) {
    do_action( 'ehba_certificate_earned', $user_id, $certificate_id );
}

/**
 * Trigger membership expiration notifications.
 *
 * @param int $user_id
 */
function ehba_trigger_membership_expired( $user_id ) {
    do_action( 'ehba_membership_expired', $user_id );
}

?>