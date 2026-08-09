<?php
/**
 * Instructors section — JetEngine CPT or fallback
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'instructors' ) ) {
    return;
}

$post_type = ehba_get_dynamic_post_type( 'ehba_instructor', array( 'instructors' ) );
$args = array( 'post_type' => $post_type, 'posts_per_page' => 6, 'post_status' => 'publish' );
$q = new WP_Query( $args );
?>
<section class="ehba-section ehba-instructors" aria-label="Instructors">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Meet the Team', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Our Instructors', 'ehba-luxury-academy' ); ?></h2>
            <div class="description"><?php esc_html_e( 'Experienced educators and stylists.', 'ehba-luxury-academy' ); ?></div>
        </div>
        <div class="ehba-cards-grid">
            <?php if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>
                <?php get_template_part( 'template-parts/cards/team-card' ); ?>
            <?php endwhile; wp_reset_postdata(); else: ?>
                <p class="ehba-no-results"><?php esc_html_e( 'No instructors found.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>