<?php
/**
 * Testimonials section
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'testimonials' ) ) {
    return;
}

$post_type = ehba_get_dynamic_post_type( 'ehba_testimonial', array( 'testimonials' ) );
$args = array( 'post_type' => $post_type, 'posts_per_page' => 6, 'post_status' => 'publish' );
$q = new WP_Query( $args );
?>
<section class="ehba-section ehba-testimonials" aria-label="Testimonials">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'What Clients Say', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Testimonials', 'ehba-luxury-academy' ); ?></h2>
        </div>
        <div class="ehba-cards-grid">
            <?php if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>
                <?php get_template_part( 'template-parts/cards/testimonial-card' ); ?>
            <?php endwhile; wp_reset_postdata(); else: ?>
                <p class="ehba-no-results"><?php esc_html_e( 'No testimonials yet.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>