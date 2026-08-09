<?php
/**
 * Gallery section — JetEngine CPT based gallery and JetSmartFilters ready
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'gallery' ) ) {
    return;
}

$post_type = ehba_get_dynamic_post_type( 'ehba_gallery', array( 'gallery', 'portfolio' ) );
$args = array( 'post_type' => $post_type, 'posts_per_page' => 9, 'post_status' => 'publish' );
$q = new WP_Query( $args );
?>
<section class="ehba-section ehba-gallery" aria-label="Gallery">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Visual Portfolio', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Gallery Transformations', 'ehba-luxury-academy' ); ?></h2>
            <div class="description"><?php echo esc_html( ehba_get_business_content( 'homepage', 'gallery_description', esc_html__( 'Beauty transformations captured through salon, styling and academy work.', 'ehba-luxury-academy' ) ) ); ?></div>
        </div>
        <div class="ehba-grid ehba-gallery-grid">
            <?php if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>
                <?php get_template_part( 'template-parts/cards/gallery-card' ); ?>
            <?php endwhile; wp_reset_postdata(); else: ?>
                <p class="ehba-no-results"><?php esc_html_e( 'No gallery items.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </div>

        <?php $gallery_archive_link = post_type_exists( $post_type ) ? get_post_type_archive_link( $post_type ) : ''; ?>
        <?php if ( $gallery_archive_link ) : ?>
            <div class="ehba-section-footer ehba-section-footer--centered">
                <?php echo ehba_button( array(
                    'url'   => esc_url( $gallery_archive_link ),
                    'text'  => esc_html__( 'Browse the full gallery', 'ehba-luxury-academy' ),
                    'class' => 'secondary',
                ) ); ?>
            </div>
        <?php endif; ?>
    </div>
</section>