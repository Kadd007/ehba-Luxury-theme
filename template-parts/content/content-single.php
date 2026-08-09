<?php
/**
 * Singular post template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<?php get_template_part( 'template-parts/global/breadcrumbs' ); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ehba-article ehba-card ehba-post-single' ); ?>>
	<header class="ehba-article-header">
		<h1><?php the_title(); ?></h1>
		<div class="ehba-post-meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<?php if ( has_category() ) : ?>
				<span><?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?></span>
			<?php endif; ?>
			<?php if ( has_tag() ) : ?>
				<span><?php echo wp_kses_post( get_the_tag_list( '', ', ' ) ); ?></span>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="ehba-article-media">
			<?php echo get_the_post_thumbnail( get_the_ID(), 'large', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
		</div>
	<?php endif; ?>

	<div class="ehba-article-content">
		<?php the_content(); ?>
	</div>

	<footer class="ehba-article-footer">
		<?php if ( has_category() ) : ?>
			<div class="ehba-article-tags">
				<strong><?php esc_html_e( 'Category:', 'ehba-luxury-academy' ); ?></strong>
				<?php echo wp_kses_post( get_the_category_list( ', ' ) ); ?>
			</div>
		<?php endif; ?>
		<?php if ( has_tag() ) : ?>
			<div class="ehba-article-tags">
				<strong><?php esc_html_e( 'Tags:', 'ehba-luxury-academy' ); ?></strong>
				<?php echo wp_kses_post( get_the_tag_list( '', ', ' ) ); ?>
			</div>
		<?php endif; ?>
	</footer>
</article>

<?php
if ( function_exists( 'ehba_render_business_recommendations' ) ) {
	ehba_render_business_recommendations( get_the_ID(), 'post' );
}
?>
