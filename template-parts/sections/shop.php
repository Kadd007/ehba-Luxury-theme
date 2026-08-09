<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="ehba-section ehba-shop">
	<div class="ehba-container">
		<h2><?php esc_html_e( 'Shop', 'ehba-luxury-academy' ); ?></h2>
		<?php if ( ehba_is_woocommerce_active() ) : ?>
			<?php echo do_shortcode( '[products limit="6" columns="3"]' ); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'WooCommerce is not active.', 'ehba-luxury-academy' ); ?></p>
		<?php endif; ?>
	</div>
</div>