<?php
/**
 * Single post template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<section class="ehba-section">
	<div class="ehba-container">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'template-parts/content/content-single' ); ?>
		<?php endwhile; ?>
	</div>
</section>

<?php get_footer(); ?>
