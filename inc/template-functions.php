<?php
/**
 * Template related functions and handlers (forms, helpers)
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handle frontend contact form submission
 */
function ehba_handle_contact_form() {
    if ( ! isset( $_POST['ehba_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ehba_contact_nonce'] ) ), 'ehba_contact' ) ) {
        wp_safe_redirect( wp_get_referer() ? wp_get_referer() : home_url() );
        exit;
    }

    $name = isset( $_POST['ehba_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ehba_name'] ) ) : '';
    $email = isset( $_POST['ehba_email'] ) ? sanitize_email( wp_unslash( $_POST['ehba_email'] ) ) : '';
    $message = isset( $_POST['ehba_message'] ) ? wp_kses_post( wp_unslash( $_POST['ehba_message'] ) ) : '';
    $phone = isset( $_POST['ehba_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['ehba_phone'] ) ) : '';
    $interest = isset( $_POST['ehba_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['ehba_interest'] ) ) : '';
    $enquiry_type = isset( $_POST['ehba_enquiry_type'] ) ? sanitize_text_field( wp_unslash( $_POST['ehba_enquiry_type'] ) ) : '';
    $whatsapp_context = isset( $_POST['ehba_whatsapp_context'] ) ? sanitize_text_field( wp_unslash( $_POST['ehba_whatsapp_context'] ) ) : '';
    $whatsapp_message = isset( $_POST['ehba_whatsapp_message'] ) ? wp_kses_post( wp_unslash( $_POST['ehba_whatsapp_message'] ) ) : '';
    $marketing_funnel = isset( $_POST['ehba_marketing_funnel'] ) ? sanitize_key( wp_unslash( $_POST['ehba_marketing_funnel'] ) ) : ehba_get_marketing_funnel_context();
    $marketing_stage = isset( $_POST['ehba_marketing_stage'] ) ? sanitize_text_field( wp_unslash( $_POST['ehba_marketing_stage'] ) ) : ehba_get_marketing_funnel_stage();
    $context = isset( $_POST['ehba_form_context'] ) ? sanitize_key( wp_unslash( $_POST['ehba_form_context'] ) ) : 'contact';

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        $redirect = add_query_arg( 'ehba_contact', 'missing', wp_get_referer() ? wp_get_referer() : home_url() );
        wp_safe_redirect( $redirect );
        exit;
    }

    $to = get_option( 'admin_email' );
    $subject = sprintf( '[%s] %s', get_bloginfo( 'name' ), 'New contact form message' );
    $body = "Name: " . $name . "\n" . "Email: " . $email . "\n" . "Phone: " . $phone . "\n" . "Interest: " . $interest . "\n" . "Enquiry Type: " . $enquiry_type . "\n\n" . $message;
    $headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' );

    ehba_wp_mail( $to, $subject, $body, $headers );

    if ( function_exists( 'ehba_sync_fluentcrm_contact' ) ) {
		ehba_sync_fluentcrm_contact( $context, array(
			'name'             => $name,
			'email'            => $email,
			'phone'            => $phone,
			'interest'         => $interest,
			'enquiry_type'     => $enquiry_type,
			'message'          => $message,
			'whatsapp_context' => $whatsapp_context,
			'whatsapp_message' => $whatsapp_message,
			'marketing_funnel' => $marketing_funnel,
			'marketing_stage'  => $marketing_stage,
		) );
    }

    $redirect = add_query_arg( 'ehba_contact', 'sent', wp_get_referer() ? wp_get_referer() : home_url() );
    wp_safe_redirect( $redirect );
    exit;
}
add_action( 'admin_post_nopriv_ehba_contact_submit', 'ehba_handle_contact_form' );
add_action( 'admin_post_ehba_contact_submit', 'ehba_handle_contact_form' );

/**
 * Simple pagination renderer
 *
 * @param WP_Query $query
 */
function ehba_pagination( $query = null ) {
    if ( ! $query ) {
        global $wp_query;
        $query = $wp_query;
    }
    $big = 999999999; // need an unlikely integer
    $pages = paginate_links( array(
        'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
        'format' => '?paged=%#%',
        'current' => max( 1, get_query_var( 'paged' ) ),
        'total' => $query->max_num_pages,
        'type' => 'array',
        'prev_text' => '&larr;',
        'next_text' => '&rarr;',
    ) );

    if ( is_array( $pages ) ) {
        echo '<nav class="ehba-pagination" aria-label="Pagination"><ul class="ehba-pagination-list">';
        foreach ( $pages as $page ) {
            echo '<li class="ehba-pagination-item">' . $page . '</li>';
        }
        echo '</ul></nav>';
    }
}

/**
 * Render the mobile sticky conversion action bar.
 *
 * Output is intentionally mobile-only via CSS. This hook ensures the bar appears even
 * if the theme header is overridden by Elementor.
 */
function ehba_render_mobile_action_bar() {
    if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
        return;
    }

    get_template_part( 'template-parts/header/mobile-action-bar' );
}
add_action( 'wp_footer', 'ehba_render_mobile_action_bar', 5 );

/**
 * Render the floating WhatsApp business button.
 *
 * This button is a theme-level enhancement and does not replace existing booking or enquiry systems.
 */
function ehba_render_whatsapp_button() {
    if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
        return;
    }

    $message = ehba_get_whatsapp_message();
    $whatsapp_url = ehba_get_whatsapp_url( $message );
    if ( empty( $whatsapp_url ) ) {
        return;
    }

    set_query_var( 'ehba_whatsapp_button_url', $whatsapp_url );
    set_query_var( 'ehba_whatsapp_button_message', $message );
    set_query_var( 'ehba_whatsapp_button_context', ehba_get_whatsapp_context() );
    get_template_part( 'template-parts/footer/whatsapp-button' );
    set_query_var( 'ehba_whatsapp_button_url', null );
    set_query_var( 'ehba_whatsapp_button_message', null );
    set_query_var( 'ehba_whatsapp_button_context', null );
}
add_action( 'wp_footer', 'ehba_render_whatsapp_button', 10 );

/**
 * Output a breadcrumb trail with Rank Math / Yoast compatibility fallback.
 *
 * @return void
 */
function ehba_display_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
        rank_math_the_breadcrumbs();
        return;
    }

    if ( function_exists( 'yoast_breadcrumb' ) ) {
        yoast_breadcrumb( '<nav class="ehba-breadcrumbs" aria-label="Breadcrumb">', '</nav>' );
        return;
    }

    $breadcrumbs = array();
    $breadcrumbs[] = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'ehba-luxury-academy' ) . '</a>';

    if ( is_singular() ) {
        if ( is_singular( 'page' ) ) {
            $ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
            foreach ( $ancestors as $ancestor ) {
                $breadcrumbs[] = '<a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( get_the_title( $ancestor ) ) . '</a>';
            }
            $breadcrumbs[] = esc_html( get_the_title() );
        } else {
            $post_type = get_post_type();
            if ( $post_type && ! in_array( $post_type, array( 'post', 'page' ), true ) ) {
                $post_type_object = get_post_type_object( $post_type );
                if ( $post_type_object ) {
                    $archive_link = post_type_archive_link( $post_type );
                    if ( $archive_link ) {
                        $breadcrumbs[] = '<a href="' . esc_url( $archive_link ) . '">' . esc_html( $post_type_object->labels->name ) . '</a>';
                    }
                }
            } elseif ( is_singular( 'post' ) ) {
                $posts_page_id = get_option( 'page_for_posts' );
                if ( $posts_page_id ) {
                    $breadcrumbs[] = '<a href="' . esc_url( get_permalink( $posts_page_id ) ) . '">' . esc_html( get_the_title( $posts_page_id ) ) . '</a>';
                }
            }
            $breadcrumbs[] = esc_html( get_the_title() );
        }
    } elseif ( is_home() ) {
        $breadcrumbs[] = esc_html__( 'Blog', 'ehba-luxury-academy' );
    } elseif ( is_search() ) {
        $breadcrumbs[] = sprintf( esc_html__( 'Search results for "%s"', 'ehba-luxury-academy' ), esc_html( get_search_query() ) );
    } elseif ( is_category() || is_tag() || is_tax() ) {
        $breadcrumbs[] = wp_kses_post( get_the_archive_title() );
    } elseif ( is_author() ) {
        $breadcrumbs[] = wp_kses_post( get_the_archive_title() );
    } elseif ( is_archive() ) {
        $breadcrumbs[] = wp_kses_post( get_the_archive_title() );
    }

    if ( count( $breadcrumbs ) > 1 ) {
        echo '<nav class="ehba-breadcrumbs" aria-label="Breadcrumb">' . implode( '<span class="ehba-breadcrumb-separator" aria-hidden="true">&rsaquo;</span>', $breadcrumbs ) . '</nav>';
    }
}

/**
 * Render a reusable EHBA related content section.
 *
 * @param array $args {
 *     Arguments for the related section.
 *     @type string $title Section heading.
 *     @type string $description Optional description text.
 *     @type array  $posts Array of related post IDs.
 *     @type string $class Optional additional class.
 * }
 * @return void
 */
function ehba_render_related_ecosystem_section( $args = array() ) {
    $defaults = array(
        'title'       => '',
        'description' => '',
        'posts'       => array(),
        'class'       => '',
    );
    $args = wp_parse_args( $args, $defaults );

    if ( empty( $args['posts'] ) || ! is_array( $args['posts'] ) ) {
        return;
    }

    set_query_var( 'ehba_related_section_args', $args );
    get_template_part( 'template-parts/sections/related-ecosystem' );
    set_query_var( 'ehba_related_section_args', null );
}

?>