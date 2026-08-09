<?php
/**
 * Search results template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<section class="ehba-section">
	<div class="ehba-container">
		<?php get_template_part( 'template-parts/global/breadcrumbs' ); ?>
		<?php global $wp_query; ?>
		<header class="archive-header">
			<h1 class="archive-title"><?php printf( esc_html__( 'Search Results for: %s', 'ehba-luxury-academy' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
			<p class="ehba-search-summary"><?php printf( esc_html( _n( 'We found %s result for your search.', 'We found %s results for your search.', absint( $wp_query->found_posts ), 'ehba-luxury-academy' ) ), number_format_i18n( $wp_query->found_posts ) ); ?></p>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="ehba-card-wrapper">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
				<?php endwhile; ?>
			</div>
		<?php else: ?>
			<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/global/pagination' ); ?>
	</div>
</section>

<?php get_footer(); ?>
