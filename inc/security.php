<?php
/**
 * Security helpers (sanitization helpers) for EHBA
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Validate boolean-like values for customizer
 */
function ehba_sanitize_boolean( $val ) {
    return (bool) $val;
}

/**
 * Sanitize text area but allow basic tags
 */
function ehba_sanitize_textarea( $val ) {
    return wp_kses_post( $val );
}

?>