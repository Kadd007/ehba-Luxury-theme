<?php
/**
 * Breadcrumbs template part
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
	rank_math_the_breadcrumbs();
	return;
}

if ( function_exists( 'yoast_breadcrumb' ) ) {
	yoast_breadcrumb( '<nav class="ehba-breadcrumbs" aria-label="Breadcrumb">', '</nav>' );
	return;
}

if ( function_exists( 'ehba_display_breadcrumbs' ) ) {
	ehba_display_breadcrumbs();
}
