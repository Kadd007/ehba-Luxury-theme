<?php
/**
 * Front page controller — loads dynamic homepage sections
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

// Load homepage sections. Each section checks its own visibility.
get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/trust-bar' );
get_template_part( 'template-parts/home/journeys' );
get_template_part( 'template-parts/home/about' );
get_template_part( 'template-parts/home/services' );
get_template_part( 'template-parts/home/academy' );
get_template_part( 'template-parts/home/instructors' );
get_template_part( 'template-parts/home/trust-system' );
get_template_part( 'template-parts/home/testimonials' );
get_template_part( 'template-parts/home/gallery' );
get_template_part( 'template-parts/home/shop' );
get_template_part( 'template-parts/home/booking-cta' );
get_template_part( 'template-parts/home/blog' );
get_template_part( 'template-parts/home/contact' );

get_footer();
