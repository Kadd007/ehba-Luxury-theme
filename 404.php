<?php
/**
 * 404 template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<section class="ehba-section">
	<div class="ehba-container">
		<header class="error-404">
			<h1><?php esc_html_e( 'Page not found', 'ehba-luxury-academy' ); ?></h1>
			<p><?php esc_html_e( 'Sorry, but the page you are looking for does not exist.', 'ehba-luxury-academy' ); ?></p>
		</header>
		<?php get_search_form(); ?>
	</div>
</section>

<?php get_footer(); ?>
