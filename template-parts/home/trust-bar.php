<?php
/**
 * Trust bar — small benefits row below hero
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'trust_bar' ) ) {
    return;
}

$items = ehba_get_homepage_trust_items();
if ( empty( $items ) ) {
    $items = apply_filters( 'ehba_trust_bar_items', array(
        esc_html__( 'Expert Stylists', 'ehba-luxury-academy' ),
        esc_html__( 'Certified Courses', 'ehba-luxury-academy' ),
        esc_html__( 'Premium Products', 'ehba-luxury-academy' ),
        esc_html__( 'Flexible Learning', 'ehba-luxury-academy' ),
        esc_html__( 'Professional Results', 'ehba-luxury-academy' ),
    ) );
}
?>
<section class="ehba-section ehba-trust-bar" aria-label="Trust indicators">
    <div class="ehba-container">
        <div class="ehba-trust-panel">
            <div class="ehba-trust-grid">
                <?php foreach ( $items as $item ) : ?>
                    <div class="ehba-trust-item">
                        <span class="ehba-badge"><?php echo esc_html( $item ); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>