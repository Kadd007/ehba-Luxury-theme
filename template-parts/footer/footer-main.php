<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="ehba-footer-main">
	<div class="ehba-grid">
		<div class="ehba-col-4">
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<?php dynamic_sidebar( 'footer-1' ); ?>
			<?php else : ?>
				<div class="ehba-footer-widget ehba-footer-widget--brand">
					<h3 class="ehba-footer-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h3>
					<p class="ehba-footer-description"><?php esc_html_e( 'EHBA Luxury Salon & Academy brings together elevated beauty appointments, professional education, and curated luxury products in one seamless experience.', 'ehba-luxury-academy' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<div class="ehba-col-4">
			<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
				<?php dynamic_sidebar( 'footer-2' ); ?>
			<?php else : ?>
				<div class="ehba-footer-widget ehba-footer-widget--nav">
					<h3 class="ehba-footer-title"><?php esc_html_e( 'Explore EHBA', 'ehba-luxury-academy' ); ?></h3>
					<ul class="ehba-footer-nav-list">
						<li><a href="<?php echo esc_url( site_url( '/services' ) ); ?>"><?php esc_html_e( 'Salon Services', 'ehba-luxury-academy' ); ?></a></li>
						<li><a href="<?php echo esc_url( site_url( '/courses' ) ); ?>"><?php esc_html_e( 'Academy Pathways', 'ehba-luxury-academy' ); ?></a></li>
						<li><a href="<?php echo esc_url( site_url( '/shop' ) ); ?>"><?php esc_html_e( 'Boutique Shop', 'ehba-luxury-academy' ); ?></a></li>
						<li><a href="<?php echo esc_url( site_url( '/about' ) ); ?>"><?php esc_html_e( 'About EHBA', 'ehba-luxury-academy' ); ?></a></li>
						<li><a href="<?php echo esc_url( site_url( '/contact' ) ); ?>"><?php esc_html_e( 'Get in Touch', 'ehba-luxury-academy' ); ?></a></li>
					</ul>
				</div>
			<?php endif; ?>
		</div>
		<div class="ehba-col-4">
			<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
				<?php dynamic_sidebar( 'footer-3' ); ?>
			<?php else : ?>
				<div class="ehba-footer-widget ehba-footer-widget--contact">
					<h3 class="ehba-footer-title"><?php esc_html_e( 'Bookings & Support', 'ehba-luxury-academy' ); ?></h3>
					<p class="ehba-footer-contact-item">
						<?php echo esc_html( ehba_get_theme_option( 'ehba_contact_phone', get_option( 'phone', '' ) ) ); ?>
					</p>
					<p class="ehba-footer-contact-item">
						<?php echo esc_html( ehba_get_theme_option( 'ehba_contact_email', get_option( 'admin_email' ) ) ); ?>
					</p>
					<div class="ehba-footer-action">
						<?php echo ehba_booking_button( array(
							'text'         => esc_html__( 'Book Consultation', 'ehba-luxury-academy' ),
							'fallback_url' => esc_url( site_url( '/book' ) ),
							'class'        => 'primary',
						) ); ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>