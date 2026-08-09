<?php
/**
 * Course archive partial for Tutor LMS and EHBA courses
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="ehba-section ehba-courses-archive" aria-label="<?php esc_attr_e( 'Course Archive', 'ehba-luxury-academy' ); ?>">
    <div class="ehba-container">
        <?php get_template_part( 'template-parts/global/breadcrumbs' ); ?>
        <header class="ehba-section-header">
            <h1><?php post_type_archive_title(); ?></h1>
        </header>

        <?php if ( function_exists( 'ehba_render_tutor_course_filters' ) ) : ?>
            <?php ehba_render_tutor_course_filters(); ?>
        <?php endif; ?>

        <div class="ehba-filterable-courses" data-post-type="<?php echo esc_attr( get_post_type() ); ?>">
            <div class="<?php echo esc_attr( ehba_get_tutor_course_listing_classes() ); ?>">
                <?php if ( have_posts() ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php get_template_part( 'template-parts/academy/course-card' ); ?>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="ehba-no-results">
                        <p><?php esc_html_e( 'No courses found.', 'ehba-luxury-academy' ); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php get_template_part( 'template-parts/global/pagination' ); ?>
    </div>
</section>
