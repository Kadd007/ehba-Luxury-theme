<?php
/**
 * Homepage Hero section
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'hero' ) ) {
    return;
}

$hero_title = ehba_get_theme_option( 'hero_title', ehba_get_business_content( 'homepage', 'hero_title', get_bloginfo( 'name' ) ) );
$hero_description = ehba_get_theme_option( 'hero_description', ehba_get_business_content( 'homepage', 'hero_description', get_bloginfo( 'description' ) ) );
$hero_image_id = ehba_get_theme_option( 'hero_image', '' );
$hero_button = ehba_get_theme_option( 'hero_button_text', ehba_get_business_content( 'homepage', 'hero_cta_primary', esc_html__( 'Book a consultation', 'ehba-luxury-academy' ) ) );
$hero_secondary_button = ehba_get_business_content( 'homepage', 'hero_cta_secondary', esc_html__( 'Explore academy', 'ehba-luxury-academy' ) );
$hero_tertiary_button = ehba_get_business_content( 'homepage', 'hero_cta_tertiary', esc_html__( 'Shop premium products', 'ehba-luxury-academy' ) );
$hero_trust_items = ehba_get_homepage_trust_items();
$hero_stats = ehba_get_homepage_stats();

$has_hero_image = ! empty( $hero_image_id );
$content_col_class = $has_hero_image ? 'ehba-col-6' : 'ehba-col-12';
?>
<section class="ehba-section ehba-hero" aria-label="Homepage hero">
    <div class="ehba-container">
        <div class="ehba-grid">
            <div class="<?php echo esc_attr( $content_col_class ); ?>">
                <div class="hero-content">
                    <span class="eyebrow"><?php echo esc_html__( 'Luxury Salon & Academy', 'ehba-luxury-academy' ); ?></span>
                    <h1><?php echo esc_html( $hero_title ); ?></h1>
                    <p class="lead"><?php echo wp_kses_post( $hero_description ); ?></p>
                    <div class="hero-cta-panel">
                        <div class="hero-actions">
                            <div class="hero-actions__primary">
                                <?php echo ehba_booking_button( array(
                                    'text'         => $hero_button,
                                    'fallback_url' => esc_url( site_url( '/book' ) ),
                                    'class'        => 'primary',
                                ) ); ?>
                            </div>
                            <div class="hero-actions__secondary">
                                <?php echo ehba_button( array( 'url' => esc_url( site_url( '/courses' ) ), 'text' => $hero_secondary_button, 'class' => 'secondary' ) ); ?>
                                <?php echo ehba_button( array( 'url' => esc_url( site_url( '/shop' ) ), 'text' => $hero_tertiary_button, 'class' => 'secondary' ) ); ?>
                            </div>
                        </div>
                        <p class="hero-cta-note">
                            <?php esc_html_e( 'Book a luxury consultation, explore academy pathways, or discover premium products in one streamlined experience.', 'ehba-luxury-academy' ); ?>
                        </p>
                    </div>
                    <div class="ehba-conversion-meta">
                        <?php if ( ! empty( $hero_trust_items ) ) : ?>
                            <ul class="ehba-conversion-badges">
                                <?php foreach ( $hero_trust_items as $trust_item ) : ?>
                                    <li><?php echo esc_html( $trust_item ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if ( ! empty( $hero_stats ) ) : ?>
                            <div class="ehba-conversion-stats">
                                <?php foreach ( $hero_stats as $stat ) : ?>
                                    <div class="ehba-stat-pill"><strong><?php echo esc_html( $stat['value'] ); ?></strong><span><?php echo esc_html( $stat['label'] ); ?></span></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if ( $has_hero_image ) : ?>
                <div class="ehba-col-6">
                    <div class="hero-media" aria-hidden="true">
                        <?php echo ehba_get_image( $hero_image_id, 'large', array( 'alt' => esc_attr( $hero_title ) ) ); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>