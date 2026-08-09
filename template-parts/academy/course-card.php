<?php
/**
 * Academy course card component
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<?php do_action( 'ehba_before_dynamic_card', get_post() ); ?>
<article <?php post_class( 'ehba-card ehba-course-card jet-listing-item' ); ?> id="post-<?php the_ID(); ?>">
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="ehba-course-card-media"><?php the_post_thumbnail( 'ehba-course' ); ?></div>
    <?php endif; ?>
    <div class="ehba-course-card-body">
        <div class="ehba-course-card-meta">
            <?php $course_categories = ehba_get_course_category_names( get_the_ID() ); ?>
            <?php if ( ! empty( $course_categories ) ) : ?>
                <span class="ehba-course-card-category"><?php echo esc_html( implode( ', ', array_slice( $course_categories, 0, 2 ) ) ); ?></span>
            <?php endif; ?>
            <?php $level = get_post_meta( get_the_ID(), 'course_level', true ); ?>
            <?php if ( $level ) : ?>
                <span class="ehba-badge ehba-course-level"><?php echo esc_html( $level ); ?></span>
            <?php endif; ?>
        </div>

        <h3 class="ehba-course-card-title"><?php the_title(); ?></h3>

        <?php if ( function_exists( 'tutor_course_loop_instructor' ) ) : ?>
            <div class="ehba-course-card-instructor"><?php tutor_course_loop_instructor(); ?></div>
        <?php endif; ?>

        <div class="ehba-course-card-copy"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18 ) ); ?></div>

        <div class="ehba-course-card-details">
            <?php $duration = get_post_meta( get_the_ID(), 'course_duration', true ); ?>
            <?php if ( $duration ) : ?>
                <span class="ehba-course-detail-item"><?php echo esc_html( $duration ); ?></span>
            <?php endif; ?>
            <?php $rating = ehba_get_tutor_course_rating(); ?>
            <?php if ( $rating ) : ?>
                <span class="ehba-course-detail-item ehba-course-rating"><?php echo esc_html( sprintf( '%s/5', $rating ) ); ?></span>
            <?php endif; ?>
        </div>

        <div class="ehba-course-card-footer">
            <?php if ( function_exists( 'tutor_course_price' ) ) : ?>
                <div class="ehba-course-price"><?php tutor_course_price( get_the_ID() ); ?></div>
            <?php endif; ?>
            <a class="ehba-button primary" href="<?php echo esc_url( ehba_get_tutor_course_enroll_url() ); ?>"><?php esc_html_e( 'Enroll Now', 'ehba-luxury-academy' ); ?></a>
        </div>
    </div>
</article>
<?php do_action( 'ehba_after_dynamic_card', get_post() ); ?>