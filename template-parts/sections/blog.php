<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="ehba-section ehba-blog">
	<div class="ehba-container">
		<h2><?php esc_html_e( 'From the Blog', 'ehba-luxury-academy' ); ?></h2>
		<div class="ehba-grid">
			<?php $recent = get_posts( array( 'posts_per_page' => 3 ) ); if ( $recent ) { foreach ( $recent as $post ) { setup_postdata( $post ); get_template_part( 'template-parts/cards/product-card' ); } wp_reset_postdata(); } ?>
		</div>
	</div>
</div>