<?php
/**
 * Tutor LMS course loop override
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ehba-filterable-courses" data-post-type="<?php echo esc_attr( ehba_get_tutor_course_post_type() ); ?>">
    <?php if ( function_exists( 'ehba_render_tutor_course_filters' ) ) : ?>
        <?php ehba_render_tutor_course_filters(); ?>
    <?php endif; ?>
    <div class="ehba-course-loop <?php echo esc_attr( ehba_get_tutor_course_listing_classes() ); ?>">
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
