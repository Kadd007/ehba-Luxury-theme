<?php
/**
 * User experience helpers for EHBA authentication and account experiences.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the most appropriate dashboard/account URL for the current or supplied user.
 *
 * @param int|WP_User|null $user User ID, user object or null.
 * @return string
 */
function ehba_get_user_account_url( $user = null ) {
	if ( is_numeric( $user ) ) {
		$user = get_userdata( (int) $user );
	}

	if ( $user instanceof WP_User ) {
		$user_id = (int) $user->ID;
	} elseif ( is_object( $user ) ) {
		$user_id = 0;
	} else {
		$user_id = get_current_user_id();
		$user = $user_id ? get_userdata( $user_id ) : null;
	}

	if ( $user && $user->ID ) {
		if ( ehba_is_admin( $user->ID ) ) {
			return admin_url();
		}

		if ( ehba_is_instructor( $user->ID ) ) {
			$dashboard_url = ehba_get_role_dashboard_url( 'instructor', $user->ID );
			if ( $dashboard_url ) {
				return $dashboard_url;
			}
		}

		if ( ehba_is_student( $user->ID ) ) {
			$dashboard_url = ehba_get_role_dashboard_url( 'student', $user->ID );
			if ( $dashboard_url ) {
				return $dashboard_url;
			}
		}
	}

	if ( ehba_is_woocommerce_active() ) {
		$myaccount_id = get_option( 'woocommerce_myaccount_page_id' );
		if ( $myaccount_id ) {
			$myaccount_url = get_permalink( $myaccount_id );
			if ( $myaccount_url ) {
				return $myaccount_url;
			}
		}
	}

	if ( $user && $user->ID ) {
		$dashboard_url = ehba_get_role_dashboard_url( 'client', $user->ID );
		if ( $dashboard_url ) {
			return $dashboard_url;
		}
	}

	return wp_login_url();
}

/**
 * Resolve a role-based dashboard URL from known EHBA page slugs.
 *
 * @param string $role Role key.
 * @param int    $user_id User ID.
 * @return string
 */
function ehba_get_role_dashboard_url( $role = 'client', $user_id = 0 ) {
	$role = sanitize_key( $role );
	$slug_map = array(
		'instructor' => 'instructor-dashboard',
		'student'    => 'student-dashboard',
		'client'     => 'my-account',
	);

	if ( ! isset( $slug_map[ $role ] ) ) {
		return '';
	}

	$slug = $slug_map[ $role ];
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page->ID );
	}

	if ( 'client' === $role && ehba_is_woocommerce_active() ) {
		$myaccount_id = get_option( 'woocommerce_myaccount_page_id' );
		if ( $myaccount_id ) {
			$myaccount_url = get_permalink( $myaccount_id );
			if ( $myaccount_url ) {
				return $myaccount_url;
			}
		}
	}

	if ( 'instructor' === $role && function_exists( 'tutor_utils' ) ) {
		$dashboard_url = apply_filters( 'tutor_student_dashboard_url', '' );
		if ( $dashboard_url ) {
			return $dashboard_url;
		}
	}

	return '';
}

/**
 * Redirect authenticated users to the most appropriate EHBA destination after login.
 *
 * @param string $redirect_to Redirect target.
 * @param string $requested_redirect_to Requested target.
 * @param WP_User|WP_Error $user User object or error.
 * @return string
 */
function ehba_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
	if ( is_wp_error( $user ) ) {
		return $redirect_to;
	}

	if ( ! $user instanceof WP_User ) {
		return $redirect_to;
	}

	$dashboard_url = ehba_get_user_account_url( $user );
	if ( $dashboard_url ) {
		return wp_validate_redirect( $dashboard_url, home_url( '/' ) );
	}

	return $redirect_to;
}
add_filter( 'login_redirect', 'ehba_login_redirect', 10, 3 );

/**
 * Redirect newly registered users to a sensible EHBA destination.
 *
 * @param string $redirect_to Redirect target.
 * @return string
 */
function ehba_registration_redirect( $redirect_to ) {
	$user = wp_get_current_user();
	if ( $user instanceof WP_User && $user->ID ) {
		$dashboard_url = ehba_get_user_account_url( $user );
		if ( $dashboard_url ) {
			return wp_validate_redirect( $dashboard_url, home_url( '/' ) );
		}
	}

	return $redirect_to;
}
add_filter( 'registration_redirect', 'ehba_registration_redirect' );

/**
 * Redirect logged-out users to the homepage after logout.
 *
 * @param string $redirect_to Redirect target.
 * @param string $requested_redirect_to Requested target.
 * @param WP_User $user User object.
 * @return string
 */
function ehba_logout_redirect( $redirect_to, $requested_redirect_to, $user ) {
	return home_url( '/' );
}
add_filter( 'logout_redirect', 'ehba_logout_redirect', 10, 3 );

/**
 * Enqueue EHBA styling on WordPress authentication pages.
 *
 * @return void
 */
function ehba_enqueue_auth_assets() {
	wp_enqueue_style( 'ehba-auth-core', EHBA_URI . '/assets/css/ehba-core.css', array(), EHBA_VERSION );
	wp_enqueue_style( 'ehba-auth', EHBA_URI . '/assets/css/ehba-auth.css', array( 'ehba-auth-core' ), EHBA_VERSION );
}
add_action( 'login_enqueue_scripts', 'ehba_enqueue_auth_assets' );

/**
 * Add an EHBA body class to authentication pages.
 *
 * @param array $classes Body classes.
 * @return array
 */
function ehba_auth_body_class( $classes ) {
	$classes[] = 'ehba-auth-page';
	return $classes;
}
add_filter( 'login_body_class', 'ehba_auth_body_class' );

/**
 * Add a small EHBA branding wrapper around the WordPress login form.
 *
 * @return void
 */
function ehba_login_page_wrapper_open() {
	echo '<div class="ehba-auth-shell">';
	echo '<div class="ehba-auth-card">';
	echo '<div class="ehba-auth-branding">';
	echo '<a class="ehba-auth-brand" href="' . esc_url( home_url( '/' ) ) . '">';
	echo esc_html( get_bloginfo( 'name' ) );
	echo '</a>';
	echo '<p class="ehba-auth-subtitle">' . esc_html__( 'Luxury academy access for clients, students and instructors.', 'ehba-luxury-academy' ) . '</p>';
	echo '</div>';
}
add_action( 'login_header', 'ehba_login_page_wrapper_open' );

/**
 * Close the EHBA branding wrapper around the login form.
 *
 * @return void
 */
function ehba_login_page_wrapper_close() {
	echo '</div></div>';
}
add_action( 'login_footer', 'ehba_login_page_wrapper_close' );

/**
 * Update the login logo URL and title.
 *
 * @return string
 */
function ehba_login_logo_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'ehba_login_logo_url' );

/**
 * Update the login logo title.
 *
 * @return string
 */
function ehba_login_logo_title() {
	return get_bloginfo( 'name' );
}
add_filter( 'login_headertext', 'ehba_login_logo_title' );
