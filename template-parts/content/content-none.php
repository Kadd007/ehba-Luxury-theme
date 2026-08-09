<?php
/**
 * No content found template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="ehba-no-results ehba-card" aria-label="Search suggestions">
	<header>
		<h2><?php esc_html_e( 'Nothing matched your search.', 'ehba-luxury-academy' ); ?></h2>
	</header>
	<p><?php esc_html_e( 'Try a different keyword or explore our salon services, academy courses or premium products.', 'ehba-luxury-academy' ); ?></p>
	<ul class="ehba-list ehba-list--inline">
		<li><a class="ehba-button secondary" href="<?php echo esc_url( home_url( '/services' ) ); ?>"><?php esc_html_e( 'Browse services', 'ehba-luxury-academy' ); ?></a></li>
		<li><a class="ehba-button secondary" href="<?php echo esc_url( home_url( '/courses' ) ); ?>"><?php esc_html_e( 'Explore courses', 'ehba-luxury-academy' ); ?></a></li>
		<li><a class="ehba-button secondary" href="<?php echo esc_url( home_url( '/shop' ) ); ?>"><?php esc_html_e( 'Shop products', 'ehba-luxury-academy' ); ?></a></li>
	</ul>
	<?php get_search_form(); ?>
</section>
