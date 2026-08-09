<?php
/**
 * Homepage services section — lists JetEngine services CPT or fallback CPT
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'services' ) ) {
    return;
}

$post_type = ehba_get_dynamic_post_type( 'ehba_service', array( 'services', 'service' ) );
$args = array(
    'post_type' => $post_type,
    'posts_per_page' => 6,
    'post_status' => 'publish',
);
$services = new WP_Query( $args );
?>
<section class="ehba-section ehba-services" aria-label="Services">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Signature Services', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Signature Salon Services', 'ehba-luxury-academy' ); ?></h2>
            <div class="description"><?php echo esc_html( ehba_get_business_content( 'salon', 'services_intro', esc_html__( 'Discover our most sought-after treatments designed for personalised luxury and lasting results.', 'ehba-luxury-academy' ) ) ); ?></div>
        </div>

        <div class="ehba-conversion-panel ehba-conversion-panel--compact">
            <div>
                <span class="eyebrow"><?php esc_html_e( 'Consultation first', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Start with a luxury consultation', 'ehba-luxury-academy' ); ?></h3>
                <p><?php echo esc_html( ehba_get_business_content( 'salon', 'consultation_message', esc_html__( 'Discover the right service, treatment plan and beauty recommendation for your goals.', 'ehba-luxury-academy' ) ) ); ?></p>
            </div>
            <div class="ehba-conversion-actions">
                <?php echo ehba_booking_button( array(
                    'text'         => esc_html__( 'Book a Consultation', 'ehba-luxury-academy' ),
                    'fallback_url' => esc_url( site_url( '/book' ) ),
                    'class'        => 'primary',
                ) ); ?>
                <?php echo ehba_button( array( 'url' => esc_url( site_url( '/contact' ) ), 'text' => esc_html__( 'Ask a Question', 'ehba-luxury-academy' ), 'class' => 'secondary' ) ); ?>
            </div>
            <ul class="ehba-conversion-badges">
                <li><?php esc_html_e( 'Tailored treatment plans', 'ehba-luxury-academy' ); ?></li>
                <li><?php esc_html_e( 'Premium salon experience', 'ehba-luxury-academy' ); ?></li>
                <li><?php esc_html_e( 'Flexible booking', 'ehba-luxury-academy' ); ?></li>
            </ul>
        </div>
 
        <div class="ehba-cards-grid">
            <?php if ( $services->have_posts() ) : while ( $services->have_posts() ) : $services->the_post(); ?>
                <?php do_action( 'ehba_before_service_card' ); ?>
                <?php get_template_part( 'template-parts/cards/service-card' ); ?>
                <?php do_action( 'ehba_after_service_card' ); ?>
            <?php endwhile; wp_reset_postdata(); else: ?>
                <p class="ehba-no-results"><?php esc_html_e( 'No services found.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </div>

        <?php $service_archive_link = post_type_exists( $post_type ) ? get_post_type_archive_link( $post_type ) : ''; ?>
        <?php if ( $service_archive_link ) : ?>
            <div class="ehba-section-footer ehba-section-footer--centered">
                <?php echo ehba_button( array(
                    'url'   => esc_url( $service_archive_link ),
                    'text'  => esc_html__( 'View all salon services', 'ehba-luxury-academy' ),
                    'class' => 'secondary',
                ) ); ?>
            </div>
        <?php endif; ?>
    </div>
</section>