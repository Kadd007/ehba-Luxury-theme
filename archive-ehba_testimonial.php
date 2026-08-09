<?php
/**
 * Archive template for EHBA Testimonials
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

$paged = get_query_var( 'paged', 1 );
$post_type = ehba_get_dynamic_post_type( 'ehba_testimonial', array( 'testimonials' ) );
$testimonial_query = new WP_Query( array(
    'post_type' => $post_type,
    'posts_per_page' => 12,
    'paged' => $paged,
    'post_status' => 'publish',
) );
?>
<section class="ehba-section ehba-testimonials-archive">
    <div class="ehba-container">
        <header class="ehba-section-header">
            <h1><?php post_type_archive_title(); ?></h1>
        </header>

        <div class="ehba-cards-grid ehba-testimonials-grid">
            <?php if ( $testimonial_query->have_posts() ) : while ( $testimonial_query->have_posts() ) : $testimonial_query->the_post(); ?>
                <?php get_template_part( 'template-parts/cards/testimonial-card' ); ?>
            <?php endwhile; wp_reset_postdata(); else : ?>
                <p><?php esc_html_e( 'No testimonials found.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </div>

        <?php if ( function_exists( 'ehba_pagination' ) ) { ehba_pagination( $testimonial_query ); } ?>
    </div>
</section>

<?php get_footer();
