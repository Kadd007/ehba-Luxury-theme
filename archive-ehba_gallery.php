<?php
/**
 * Archive template for EHBA Gallery
 * Supports JetSmartFilters via wrapper and data attributes
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

$paged = get_query_var( 'paged', 1 );
$post_type = ehba_get_dynamic_post_type( 'ehba_gallery', array( 'gallery' ) );
$gallery_query = new WP_Query( array(
    'post_type' => $post_type,
    'posts_per_page' => 12,
    'paged' => $paged,
    'post_status' => 'publish',
) );
?>
<section class="ehba-section ehba-gallery-archive">
    <div class="ehba-container">
        <header class="ehba-section-header">
            <h1><?php post_type_archive_title(); ?></h1>
        </header>

        <?php ehba_render_gallery_filters(); ?>

        <div class="ehba-filterable-gallery" data-post-type="<?php echo esc_attr( $post_type ); ?>">
            <div class="ehba-grid ehba-gallery-grid">
                <?php if ( $gallery_query->have_posts() ) : while ( $gallery_query->have_posts() ) : $gallery_query->the_post(); ?>
                    <?php get_template_part( 'template-parts/cards/gallery-card' ); ?>
                <?php endwhile; wp_reset_postdata(); else : ?>
                    <p><?php esc_html_e( 'No gallery items found.', 'ehba-luxury-academy' ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ( function_exists( 'ehba_pagination' ) ) { ehba_pagination( $gallery_query ); } ?>
    </div>
</section>

<?php get_footer();
