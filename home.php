<?php
/**
 * Blog home template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<section class="ehba-section">
	<div class="ehba-container">
		<?php get_template_part( 'template-parts/global/breadcrumbs' ); ?>
		<header class="archive-header">
			<h1 class="archive-title"><?php esc_html_e( 'Blog', 'ehba-luxury-academy' ); ?></h1>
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
