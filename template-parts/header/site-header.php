<?php
/**
 * Site header content
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ehba-header-inner">
	<div class="ehba-branding">
		<?php if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) { the_custom_logo(); } else { ?>
			<a class="ehba-site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
		<?php } ?>
	</div>
	<button class="ehba-mobile-toggle" type="button" aria-controls="ehba-mobile-menu-panel" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open navigation menu', 'ehba-luxury-academy' ); ?>">
		<span></span><span></span><span></span>
	</button>
	<nav class="ehba-primary-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'ehba-luxury-academy' ); ?>">
		<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'ehba-menu' ) ); ?>
	</nav>
	<div class="ehba-header-actions">
		<?php
		$account_url = is_user_logged_in() ? ehba_get_user_account_url() : wp_login_url();
		?>
		<a class="ehba-account-link" href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Account', 'ehba-luxury-academy' ); ?></a>
		<?php echo ehba_booking_button( array(
			'text' => esc_html__( 'Book Appointment', 'ehba-luxury-academy' ),
			'fallback_url' => ehba_get_amelia_booking_page_url(),
			'class' => 'primary',
		) ); ?>
		<?php if ( ehba_is_woocommerce_active() && function_exists( 'WC' ) && WC()->cart ) : ?>
			<div class="ehba-cart-wrapper">
				<?php $cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : esc_url( site_url( '/cart' ) ); $cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0; ?>
				<a class="ehba-cart-link" href="<?php echo esc_url( $cart_url ); ?>" aria-haspopup="true" aria-expanded="false" aria-controls="ehba-mini-cart" data-ehba-mini-cart-trigger>
					<?php esc_html_e( 'Cart', 'ehba-luxury-academy' ); ?>
					<?php if ( $cart_count ) : ?>
						<span class="ehba-cart-count" aria-label="<?php echo esc_attr( sprintf( _n( '%d item', '%d items', $cart_count, 'ehba-luxury-academy' ), $cart_count ) ); ?>"><?php echo esc_html( $cart_count ); ?></span>
					<?php endif; ?>
				</a>
				<div id="ehba-mini-cart" class="ehba-mini-cart woocommerce widget_shopping_cart" aria-hidden="true">
					<div class="widget_shopping_cart_content">
						<?php if ( function_exists( 'woocommerce_mini_cart' ) ) : ?>
							<?php woocommerce_mini_cart(); ?>
						<?php else : ?>
							<p><?php esc_html_e( 'Your cart is not available at the moment.', 'ehba-luxury-academy' ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>