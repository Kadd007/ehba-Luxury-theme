<?php
/**
 * Shop section — shows featured WooCommerce products (homepage)
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'shop' ) ) {
    return;
}
$shop_url = ehba_is_woocommerce_active() ? wc_get_page_permalink( 'shop' ) : esc_url( site_url( '/shop' ) );
?>
<section class="ehba-section ehba-shop" aria-label="Shop">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Beauty Boutique', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Featured Products', 'ehba-luxury-academy' ); ?></h2>
        </div>
        <div class="ehba-conversion-panel">
            <div>
                <span class="eyebrow"><?php esc_html_e( 'Professional favourites', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Combine salon care, academy learning and premium products', 'ehba-luxury-academy' ); ?></h3>
                <p><?php esc_html_e( 'From styling essentials to beauty education, the EHBA shop is designed to support every step of your beauty journey.', 'ehba-luxury-academy' ); ?></p>
            </div>
            <div class="ehba-conversion-actions">
                <a class="ehba-button primary" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Browse Products', 'ehba-luxury-academy' ); ?></a>
                <a class="ehba-button secondary" href="<?php echo esc_url( site_url( '/courses' ) ); ?>"><?php esc_html_e( 'View Academy Courses', 'ehba-luxury-academy' ); ?></a>
            </div>
            <ul class="ehba-conversion-badges">
                <li><?php esc_html_e( 'Trusted beauty formulas', 'ehba-luxury-academy' ); ?></li>
                <li><?php esc_html_e( 'Salon-friendly essentials', 'ehba-luxury-academy' ); ?></li>
                <li><?php esc_html_e( 'Fast online ordering', 'ehba-luxury-academy' ); ?></li>
            </ul>
        </div>
        <div class="ehba-grid">
            <?php if ( ehba_is_woocommerce_active() ) : ?>
                <div class="ehba-col-12">
                    <?php echo do_shortcode( '[products limit="6" columns="3" visibility="featured"]' ); ?>
                </div>
            <?php else : ?>
                <div class="ehba-col-12">
                    <p><?php esc_html_e( 'WooCommerce is not active.', 'ehba-luxury-academy' ); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>