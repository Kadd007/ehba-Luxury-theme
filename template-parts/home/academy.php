<?php
/**
 * Academy section — Tutor LMS courses preview
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'academy' ) ) {
    return;
}

get_template_part( 'template-parts/academy/academy-home' );
