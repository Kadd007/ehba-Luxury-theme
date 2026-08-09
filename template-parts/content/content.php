<?php
/**
 * Generic content template fallback
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ehba-card ehba-generic-content' ); ?>>
	<header class="ehba-card-body">
		<h2 class="ehba-card-title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
		<div class="ehba-post-excerpt"><?php the_excerpt(); ?></div>
		<a class="ehba-button secondary" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Read more', 'ehba-luxury-academy' ); ?></a>
	</header>
</article>
