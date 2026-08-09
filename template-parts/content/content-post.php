<?php
/**
 * Post listing template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ehba-card ehba-blog-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="ehba-card-media">
			<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo get_the_post_thumbnail( get_the_ID(), 'large', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?></a>
		</div>
	<?php endif; ?>
	<div class="ehba-card-body">
		<div class="ehba-post-meta">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<?php $categories = get_the_category(); if ( ! empty( $categories ) ) : ?>
				<span><?php echo esc_html( wp_strip_all_tags( implode( ', ', wp_list_pluck( $categories, 'name' ) ) ) ); ?></span>
			<?php endif; ?>
		</div>
		<h2 class="ehba-card-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
		<div class="ehba-post-excerpt"><?php the_excerpt(); ?></div>
		<div class="ehba-card-actions">
			<a class="ehba-button secondary" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Read more', 'ehba-luxury-academy' ); ?></a>
		</div>
	</div>
</article>
