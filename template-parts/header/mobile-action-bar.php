<?php
/**
 * Mobile action bar for EHBA
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

$phone = ehba_get_theme_option( 'ehba_contact_phone', get_option( 'phone', '' ) );
$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
$whatsapp_url = '';
if ( $phone_digits ) {
    $whatsapp_url = 'https://wa.me/' . $phone_digits . '?text=' . rawurlencode( "Hi Elly's Hair & Beauty Academy, I would like to book an appointment." );
}
$booking_url = ehba_get_amelia_booking_page_url();
if ( ! $booking_url ) {
    $booking_url = site_url( '/appointments' );
}
?>
<div class="ehba-mobile-action-bar" aria-label="<?php esc_attr_e( 'Quick mobile actions', 'ehba-luxury-academy' ); ?>">
    <div class="ehba-container ehba-mobile-action-bar__inner">
        <?php if ( $phone_digits ) : ?>
            <a class="ehba-mobile-action-bar__button ehba-button secondary" href="tel:<?php echo esc_attr( $phone_digits ); ?>" aria-label="<?php esc_attr_e( 'Call EHBA', 'ehba-luxury-academy' ); ?>"><?php esc_html_e( 'Call', 'ehba-luxury-academy' ); ?></a>
            <a class="ehba-mobile-action-bar__button ehba-button secondary" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Message EHBA on WhatsApp', 'ehba-luxury-academy' ); ?>"><?php esc_html_e( 'WhatsApp', 'ehba-luxury-academy' ); ?></a>
        <?php endif; ?>
        <a class="ehba-mobile-action-bar__button ehba-button primary" href="<?php echo esc_url( $booking_url ); ?>" aria-label="<?php esc_attr_e( 'Book an appointment with EHBA', 'ehba-luxury-academy' ); ?>"><?php esc_html_e( 'Book Appointment', 'ehba-luxury-academy' ); ?></a>
    </div>
</div>
