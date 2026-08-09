<?php
/**
 * Homepage contact section
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'contact' ) ) {
    return;
}

$phone = ehba_get_theme_option( 'ehba_contact_phone', get_option( 'phone', '' ) );
$email = ehba_get_theme_option( 'ehba_contact_email', get_option( 'admin_email' ) );
$address = ehba_get_theme_option( 'ehba_contact_address', '' );
?>
<section class="ehba-section ehba-contact" aria-label="Contact">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Get in touch', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Contact Us', 'ehba-luxury-academy' ); ?></h2>
        </div>
        <div class="ehba-grid">
            <div class="ehba-col-4">
                <div class="ehba-card">
                    <h3><?php esc_html_e( 'Call', 'ehba-luxury-academy' ); ?></h3>
                    <?php if ( $phone ) : ?>
                        <p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
                    <?php endif; ?>

                    <h3><?php esc_html_e( 'Email', 'ehba-luxury-academy' ); ?></h3>
                    <?php if ( $email ) : ?>
                        <p><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
                    <?php endif; ?>

                    <h3><?php esc_html_e( 'Address', 'ehba-luxury-academy' ); ?></h3>
                    <?php if ( $address ) : ?>
                        <p><?php echo esc_html( $address ); ?></p>
                    <?php endif; ?>

                    <?php echo ehba_booking_button( array(
                        'text'         => esc_html__( 'Book with us', 'ehba-luxury-academy' ),
                        'fallback_url' => esc_url( site_url( '/appointments' ) ),
                    ) ); ?>
                </div>
            </div>
            <div class="ehba-col-8">
                <div class="ehba-card">
                    <?php echo ehba_render_form_by_context( 'contact' ); ?>
                </div>
            </div>
        </div>
    </div>
</section>