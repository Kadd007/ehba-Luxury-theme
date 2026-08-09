<?php
/**
 * Pagination template part
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

the_posts_pagination( array(
	'mid_size'  => 2,
	'prev_text' => esc_html__( 'Previous', 'ehba-luxury-academy' ),
	'next_text' => esc_html__( 'Next', 'ehba-luxury-academy' ),
) );
