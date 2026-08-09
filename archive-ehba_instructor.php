<?php
/**
 * Archive for EHBA Instructors
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

$paged = get_query_var( 'paged', 1 );
$instructors = ehba_get_instructors( array( 'posts_per_page' => 12, 'paged' => $paged ) );
?>
<section class="ehba-section ehba-instructors-archive">
    <div class="ehba-container">
        <header class="ehba-section-header">
            <h1><?php post_type_archive_title(); ?></h1>
        </header>

        <div class="ehba-grid ehba-instructors-grid">
            <?php if ( $instructors->have_posts() ) : while ( $instructors->have_posts() ) : $instructors->the_post(); ?>
                <?php get_template_part( 'template-parts/cards/team-card' ); ?>
            <?php endwhile; wp_reset_postdata(); else : ?>
                <p><?php esc_html_e( 'No instructors found.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </div>

        <?php if ( function_exists( 'ehba_pagination' ) ) { ehba_pagination( $instructors ); } ?>
    </div>
</section>

<?php get_footer();
