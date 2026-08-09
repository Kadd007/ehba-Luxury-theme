<?php
defined( 'ABSPATH' ) || exit;
?>
<?php
$business_email = ehba_global_setting( 'ehba_business_email', get_bloginfo( 'admin_email' ) );
$business_phone = ehba_global_setting( 'ehba_business_phone', '' );
?>
<div class="ehba-top-bar">
	<div class="ehba-container">
		<div class="ehba-top-left">
			<?php if ( $business_phone ) : ?>
				<span class="ehba-contact">
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $business_phone ) ); ?>"><?php echo esc_html( $business_phone ); ?></a>
				</span>
			<?php endif; ?>
			<span class="ehba-contact"><?php echo esc_html( $business_email ); ?></span>
		</div>
		<div class="ehba-top-right">
			<?php if ( is_user_logged_in() ) : ?>
				<a href="<?php echo esc_url( ehba_get_user_account_url() ); ?>"><?php esc_html_e( 'Account', 'ehba-luxury-academy' ); ?></a>
				<a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>"><?php esc_html_e( 'Logout', 'ehba-luxury-academy' ); ?></a>
			<?php else: ?>
				<a href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( 'Login', 'ehba-luxury-academy' ); ?></a>
				<?php if ( get_option( 'users_can_register' ) ) : ?>
					<a href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( 'Register', 'ehba-luxury-academy' ); ?></a>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</div>