<?php
/**
 * Homepage booking CTA section
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'booking_cta' ) ) {
    return;
}

$booking_text = esc_html__( 'Book your premium appointment or consultation with EHBA.', 'ehba-luxury-academy' );
$booking_description = esc_html__( 'Our team is ready to guide your beauty, wellness and learning journey with personalised care and elegant service.', 'ehba-luxury-academy' );
$booking_url = function_exists( 'ehba_get_amelia_booking_page_url' ) ? ehba_get_amelia_booking_page_url() : esc_url( site_url( '/book' ) );
$course_url = get_post_type_archive_link( ehba_get_tutor_course_post_type() );
if ( ! $course_url ) {
    $course_url = esc_url( site_url( '/courses' ) );
}
$shop_url = ehba_is_woocommerce_active() ? wc_get_page_permalink( 'shop' ) : esc_url( site_url( '/shop' ) );
?>
<section class="ehba-section ehba-booking-cta" aria-label="Booking call to action">
    <div class="ehba-container">
        <div class="ehba-booking-cta__panel ehba-glass-card">
            <div class="ehba-booking-cta__content">
                <span class="eyebrow ehba-booking-cta__eyebrow"><?php esc_html_e( 'Book with EHBA', 'ehba-luxury-academy' ); ?></span>
                <h2 class="title ehba-booking-cta__title"><?php echo esc_html( $booking_text ); ?></h2>
                <p class="ehba-booking-cta__description"><?php echo esc_html( $booking_description ); ?></p>
                <div class="ehba-conversion-actions">
                    <?php echo ehba_booking_button( array(
                        'text' => esc_html__( 'Start your booking', 'ehba-luxury-academy' ),
                        'fallback_url' => $booking_url,
                        'class' => 'primary',
                    ) ); ?>
                    <?php echo ehba_button( array( 'url' => $course_url, 'text' => esc_html__( 'Explore Courses', 'ehba-luxury-academy' ), 'class' => 'secondary' ) ); ?>
                    <?php echo ehba_button( array( 'url' => $shop_url, 'text' => esc_html__( 'Shop Products', 'ehba-luxury-academy' ), 'class' => 'secondary' ) ); ?>
                </div>
            </div>
            <div class="ehba-booking-cta__highlights">
                <ul class="ehba-list ehba-list--inline ehba-booking-cta__highlights-list">
                    <li><?php esc_html_e( 'Amelia booking integration', 'ehba-luxury-academy' ); ?></li>
                    <li><?php esc_html_e( 'Salon appointments and consultations', 'ehba-luxury-academy' ); ?></li>
                    <li><?php esc_html_e( 'Flexible academy and shop access', 'ehba-luxury-academy' ); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>
