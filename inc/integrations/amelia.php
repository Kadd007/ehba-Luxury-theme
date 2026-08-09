<?php
/**
 * Amelia integration helpers
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get a list of Amelia shortcodes supported by EHBA.
 *
 * @return array
 */
function ehba_get_amelia_shortcodes() {
    return apply_filters(
        'ehba_amelia_shortcodes',
        array(
            'ameliacatalog',
            'ameliaevents',
            'ameliabooking',
            'amelia',
        )
    );
}

/**
 * Return the first available registered Amelia shortcode.
 *
 * @return string|false
 */
function ehba_get_active_amelia_shortcode() {
    foreach ( ehba_get_amelia_shortcodes() as $shortcode ) {
        if ( shortcode_exists( $shortcode ) ) {
            return $shortcode;
        }
    }

    return false;
}

/**
 * Get the expected Amelia booking page slug.
 * Use a filter to allow later customization.
 *
 * @return string
 */
function ehba_get_amelia_booking_page_slug() {
    return apply_filters( 'ehba_amelia_booking_page_slug', 'appointments' );
}

/**
 * Get the default Amelia booking page URL.
 *
 * @return string
 */
function ehba_get_amelia_booking_page_url() {
    return esc_url( trailingslashit( site_url( '/' . trim( ehba_get_amelia_booking_page_slug(), '/' ) ) ) );
}

/**
 * Build a safe Amelia booking shortcode string.
 *
 * @param array $args {
 *     Optional shortcode arguments.
 *     @type int    $service_id  Amelia service id or EHBA service post ID.
 *     @type string $view        Booking view parameter.
 *     @type string $step        Booking step.
 * }
 * @return string
 */
function ehba_get_amelia_booking_shortcode( $args = array() ) {
    $shortcode = ehba_get_active_amelia_shortcode();
    if ( ! $shortcode ) {
        return '';
    }

    $defaults = array(
        'service_id' => 0,
        'view'       => '',
        'step'       => '',
    );
    $args = wp_parse_args( $args, $defaults );

    $atts = array();
    if ( $args['service_id'] ) {
        $atts['service'] = absint( $args['service_id'] );
    }
    if ( $args['view'] ) {
        $atts['view'] = sanitize_text_field( $args['view'] );
    }
    if ( $args['step'] ) {
        $atts['step'] = sanitize_text_field( $args['step'] );
    }

    $attribute_string = '';
    foreach ( $atts as $key => $value ) {
        $attribute_string .= ' ' . $key . '="' . esc_attr( $value ) . '"';
    }

    return sprintf( '[%s%s]', $shortcode, $attribute_string );
}

/**
 * Get the rendered Amelia booking interface markup.
 *
 * @param array $args Optional shortcode arguments.
 * @return string
 */
function ehba_get_amelia_booking_content( $args = array() ) {
    $shortcode = ehba_get_amelia_booking_shortcode( $args );
    if ( ! $shortcode ) {
        return '';
    }

    return do_shortcode( $shortcode );
}

/**
 * Get the Amelia service ID mapped to an EHBA service post.
 *
 * @param int $ehba_service_id
 * @return int
 */
function ehba_get_amelia_service_id( $ehba_service_id ) {
    $ehba_service_id = absint( $ehba_service_id );
    if ( ! $ehba_service_id ) {
        return 0;
    }

    $post = get_post( $ehba_service_id );
    if ( ! $post || 'ehba_service' !== get_post_type( $post ) ) {
        return 0;
    }

    return absint( get_post_meta( $ehba_service_id, '_ehba_amelia_service_id', true ) );
}

/**
 * Determine whether the requested EHBA service has a valid Amelia service reference.
 *
 * @param int $ehba_service_id
 * @return bool
 */
function ehba_has_amelia_service_reference( $ehba_service_id ) {
    return ehba_get_amelia_service_id( $ehba_service_id ) > 0;
}

/**
 * Get an EHBA-friendly Amelia booking URL or trigger.
 *
 * @param array $args {
 *     Optional arguments.
 *     @type int    $service_id     Amelia service identifier.
 *     @type int    $ehba_service_id EHBA service post ID.
 *     @type string $fallback_url   Fallback URL when Amelia is not active.
 * }
 * @return string
 */
function ehba_get_amelia_booking_url( $args = array() ) {
    $defaults = array(
        'service_id'     => 0,
        'ehba_service_id' => 0,
        'fallback_url'   => ehba_get_amelia_booking_page_url(),
    );
    $args = wp_parse_args( $args, $defaults );

    $service_id = absint( $args['service_id'] );
    if ( ! $service_id && $args['ehba_service_id'] ) {
        $service_id = ehba_get_amelia_service_id( $args['ehba_service_id'] );
    }

    if ( $service_id && ehba_is_amelia_active() && ehba_get_active_amelia_shortcode() ) {
        return '#ehba-amelia-booking-modal';
    }

    if ( empty( $args['service_id'] ) && empty( $args['ehba_service_id'] ) && ehba_is_amelia_active() && ehba_get_active_amelia_shortcode() ) {
        return '#ehba-amelia-booking-modal';
    }

    return esc_url( $args['fallback_url'] );
}

/**
 * Output a booking button that triggers the EHBA Amelia experience or falls back gracefully.
 *
 * @param array $args {
 *     Arguments for the booking button.
 *     @type string $text           Button label.
 *     @type int    $service_id     Amelia service ID.
 *     @type int    $ehba_service_id EHBA service post ID.
 *     @type string $url            Fallback URL.
 *     @type string $class          Additional button classes.
 *     @type array  $attrs          Additional HTML attributes.
 * }
 * @return string
 */
function ehba_amelia_booking_button( $args = array() ) {
    $defaults = array(
        'text'            => __( 'Book Appointment', 'ehba-luxury-academy' ),
        'service_id'      => 0,
        'ehba_service_id' => 0,
        'url'             => '',
        'class'           => 'primary',
        'attrs'           => array(),
        'fallback_url'    => ehba_get_amelia_booking_page_url(),
    );
    $args = wp_parse_args( $args, $defaults );

    $ehba_service_id   = absint( $args['ehba_service_id'] );
    $amelia_service_id = absint( $args['service_id'] );
    if ( ! $amelia_service_id && $ehba_service_id ) {
        $amelia_service_id = ehba_get_amelia_service_id( $ehba_service_id );
    }

    $button_url = $args['url'] ? esc_url( $args['url'] ) : ehba_get_amelia_booking_url( array(
        'service_id'      => $amelia_service_id,
        'ehba_service_id' => $ehba_service_id,
        'fallback_url'    => $args['fallback_url'],
    ) );

    $attrs = (array) $args['attrs'];
    if ( '#ehba-amelia-booking-modal' === $button_url ) {
        $attrs['data-ehba-modal'] = 'ehba-amelia-booking-modal';
        $attrs['aria-controls']  = 'ehba-amelia-booking-modal';
        $attrs['aria-expanded']  = 'false';
        if ( $ehba_service_id ) {
            $attrs['data-ehba-service-id'] = $ehba_service_id;
        }
        if ( $amelia_service_id ) {
            $attrs['data-ehba-amelia-service-id'] = $amelia_service_id;
        }
    }

    return ehba_button( array(
        'url'   => $button_url,
        'text'  => $args['text'],
        'class' => trim( 'ehba-booking-button ' . $args['class'] ),
        'attrs' => $attrs,
    ) );
}

/**
 * Reusable EHBA booking button wrapper.
 *
 * @param array $args {
 *     Arguments for the booking button.
 *     @type string $text           Button label.
 *     @type int    $service_id     Amelia service ID.
 *     @type int    $ehba_service_id EHBA service post ID.
 *     @type string $url            Fallback URL.
 *     @type string $class          Additional button classes.
 *     @type array  $attrs          Additional HTML attributes.
 * }
 * @return string
 */
function ehba_booking_button( $args = array() ) {
    return ehba_amelia_booking_button( $args );
}

/**
 * Shortcode handler for the EHBA booking button.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function ehba_booking_button_shortcode( $atts ) {
    $defaults = array(
        'text'            => __( 'Book Appointment', 'ehba-luxury-academy' ),
        'service_id'      => 0,
        'ehba_service_id' => 0,
        'url'             => '',
        'class'           => 'primary',
        'fallback_url'    => ehba_get_amelia_booking_page_url(),
    );
    $args = shortcode_atts( $defaults, $atts, 'ehba_booking_button' );
    foreach ( array( 'service_id', 'ehba_service_id' ) as $key ) {
        $args[ $key ] = absint( $args[ $key ] );
    }
    return ehba_booking_button( $args );
}
add_shortcode( 'ehba_booking_button', 'ehba_booking_button_shortcode' );

/**
 * AJAX handler to return Amelia booking content for a given EHBA service.
 *
 * @return void
 */
function ehba_ajax_get_amelia_booking_content() {
    check_ajax_referer( 'ehba-nonce', 'nonce' );

    $ehba_service_id   = isset( $_REQUEST['ehba_service_id'] ) ? absint( $_REQUEST['ehba_service_id'] ) : 0;
    $amelia_service_id = isset( $_REQUEST['amelia_service_id'] ) ? absint( $_REQUEST['amelia_service_id'] ) : 0;

    // Legacy fallback check if generic service_id was passed
    if ( ! $ehba_service_id && ! $amelia_service_id && isset( $_REQUEST['service_id'] ) ) {
        $raw_id = absint( $_REQUEST['service_id'] );
        if ( $raw_id ) {
            $post = get_post( $raw_id );
            if ( $post && 'ehba_service' === get_post_type( $post ) ) {
                $ehba_service_id = $raw_id;
            } else {
                $amelia_service_id = $raw_id;
            }
        }
    }

    if ( $ehba_service_id ) {
        $post = get_post( $ehba_service_id );
        if ( ! $post || 'ehba_service' !== get_post_type( $post ) ) {
            wp_send_json_error( array( 'message' => esc_html__( 'Invalid EHBA service post.', 'ehba-luxury-academy' ) ) );
        }

        $mapped_amelia_id = ehba_get_amelia_service_id( $ehba_service_id );
        if ( ! $mapped_amelia_id ) {
            wp_send_json_error( array( 'message' => esc_html__( 'Amelia service mapping not found for this EHBA service.', 'ehba-luxury-academy' ) ) );
        }

        $amelia_service_id = $mapped_amelia_id;
    }

    $args = array();
    if ( $amelia_service_id ) {
        $args['service_id'] = $amelia_service_id;
    }

    $content = ehba_get_amelia_booking_content( $args );
    if ( ! $content ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Unable to render Amelia booking content.', 'ehba-luxury-academy' ) ) );
    }

    wp_send_json_success( array( 'content' => $content ) );
}
add_action( 'wp_ajax_ehba_get_amelia_booking_content', 'ehba_ajax_get_amelia_booking_content' );
add_action( 'wp_ajax_nopriv_ehba_get_amelia_booking_content', 'ehba_ajax_get_amelia_booking_content' );

/**
 * Render the EHBA Amelia booking modal container.
 *
 * @return void
 */
function ehba_render_amelia_booking_modal() {
    if ( ! ehba_is_amelia_active() || ! ehba_get_active_amelia_shortcode() ) {
        return;
    }

    ?>
    <div id="ehba-amelia-booking-modal" class="ehba-modal" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="ehba-modal-overlay" data-ehba-modal-close></div>
        <div class="ehba-modal-dialog">
            <div class="ehba-modal-content">
                <button type="button" class="ehba-modal-close" data-ehba-modal-close><?php esc_html_e( 'Close', 'ehba-luxury-academy' ); ?></button>
                <div class="ehba-amelia-booking-shell">
                    <?php echo ehba_get_amelia_booking_content(); ?>
                </div>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'wp_footer', 'ehba_render_amelia_booking_modal', 5 );

/**
 * Enqueue Amelia integration frontend scripts.
 *
 * @return void
 */
function ehba_enqueue_amelia_assets() {
    if ( ! ehba_is_amelia_active() || ! ehba_get_active_amelia_shortcode() ) {
        return;
    }

    wp_enqueue_script( 'ehba-modal', EHBA_URI . '/assets/js/modal.js', array(), defined( 'EHBA_VERSION' ) ? EHBA_VERSION : wp_get_theme()->get( 'Version' ), true );
    wp_script_add_data( 'ehba-modal', 'defer', true );
    wp_enqueue_script( 'ehba-booking', EHBA_URI . '/assets/js/booking.js', array( 'ehba-main', 'ehba-modal' ), defined( 'EHBA_VERSION' ) ? EHBA_VERSION : wp_get_theme()->get( 'Version' ), true );
    wp_script_add_data( 'ehba-booking', 'defer', true );
}
add_action( 'wp_enqueue_scripts', 'ehba_enqueue_amelia_assets', 25 );

?>