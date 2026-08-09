<?php
defined( 'ABSPATH' ) || exit;
?>
<div id="ehba-mobile-menu-panel" class="ehba-mobile-menu" aria-hidden="true">
	<div class="ehba-container">
		<div class="ehba-mobile-menu__top">
			<button class="ehba-mobile-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'ehba-luxury-academy' ); ?>">&times;</button>
		</div>
		<?php wp_nav_menu( array( 'theme_location' => 'mobile', 'container' => false, 'menu_class' => 'ehba-mobile-nav' ) ); ?>
		<?php
		$phone = ehba_get_theme_option( 'ehba_contact_phone', get_option( 'phone', '' ) );
		$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
		$whatsapp_url = $phone_digits ? 'https://wa.me/' . $phone_digits . '?text=' . rawurlencode( "Hi Elly's Hair & Beauty Academy, I would like to book an appointment." ) : '';
		?>
		<?php if ( $phone_digits ) : ?>
			<div class="ehba-mobile-contact-actions">
				<a class="ehba-button secondary" href="tel:<?php echo esc_attr( $phone_digits ); ?>"><?php esc_html_e( 'Call', 'ehba-luxury-academy' ); ?></a>
				<a class="ehba-button secondary" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WhatsApp', 'ehba-luxury-academy' ); ?></a>
			</div>
		<?php endif; ?>
		<div class="ehba-mobile-booking">
			<?php echo ehba_booking_button( array(
				'text' => esc_html__( 'Book Appointment', 'ehba-luxury-academy' ),
				'fallback_url' => ehba_get_amelia_booking_page_url(),
				'class' => 'primary',
			) ); ?>
		</div>
	</div>
</div>