<?php
/**
 * Tutor LMS course single override
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="ehba-section ehba-course-single" aria-label="Course Details">
    <div class="ehba-container">
        <?php get_template_part( 'template-parts/global/breadcrumbs' ); ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article class="ehba-card ehba-course-detail-card">
                <div class="ehba-course-detail-grid">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="ehba-course-detail-media"><?php the_post_thumbnail( 'large' ); ?></div>
                    <?php endif; ?>
                    <div class="ehba-course-detail-content">
                        <span class="eyebrow"><?php esc_html_e( 'Course', 'ehba-luxury-academy' ); ?></span>
                        <h1><?php the_title(); ?></h1>
                        <?php if ( function_exists( 'tutor_course_loop_instructor' ) ) : ?>
                            <div class="ehba-course-instructor"><?php tutor_course_loop_instructor(); ?></div>
                        <?php endif; ?>
                        <div class="ehba-course-meta">
                            <?php $course_categories = ehba_get_course_category_names( get_the_ID() ); ?>
                            <?php if ( ! empty( $course_categories ) ) : ?>
                                <span class="ehba-course-category-list"><?php echo esc_html( implode( ', ', array_slice( $course_categories, 0, 2 ) ) ); ?></span>
                            <?php endif; ?>
                            <?php $level = get_post_meta( get_the_ID(), 'course_level', true ); ?>
                            <?php if ( $level ) : ?>
                                <span class="ehba-badge"><?php echo esc_html( $level ); ?></span>
                            <?php endif; ?>
                            <?php $duration = get_post_meta( get_the_ID(), 'course_duration', true ); ?>
                            <?php if ( $duration ) : ?>
                                <span class="ehba-course-detail-item"><?php echo esc_html( $duration ); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ( get_the_excerpt() ) : ?>
                            <div class="ehba-course-summary">
                                <p><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
                            </div>
                        <?php endif; ?>
                        <?php $rating = ehba_get_tutor_course_rating(); ?>
                        <?php if ( $rating ) : ?>
                            <div class="ehba-course-review-summary">
                                <span class="ehba-course-rating-score"><?php echo esc_html( $rating ); ?>/5</span>
                                <p><?php esc_html_e( 'Based on student reviews and success stories.', 'ehba-luxury-academy' ); ?></p>
                            </div>
                        <?php endif; ?>
                        <div class="ehba-course-actions">
                            <?php if ( function_exists( 'tutor_course_price' ) ) : ?>
                                <div class="ehba-course-price"><?php tutor_course_price( get_the_ID() ); ?></div>
                            <?php endif; ?>
                            <a class="ehba-button primary" href="<?php echo esc_url( ehba_get_tutor_course_enroll_url() ); ?>"><?php esc_html_e( 'Enroll Now', 'ehba-luxury-academy' ); ?></a>
                            <a class="ehba-button secondary" href="<?php echo esc_url( site_url( '/services' ) ); ?>"><?php esc_html_e( 'Explore Salon Services', 'ehba-luxury-academy' ); ?></a>
                        </div>
                        <div class="ehba-conversion-panel ehba-conversion-panel--inline">
                            <div>
                                <span class="eyebrow"><?php esc_html_e( 'Learn and elevate', 'ehba-luxury-academy' ); ?></span>
                                <h3><?php esc_html_e( 'Turn training into a professional beauty career', 'ehba-luxury-academy' ); ?></h3>
                                <p><?php esc_html_e( 'Your course journey can connect with salon services, premium products and expert support along the way.', 'ehba-luxury-academy' ); ?></p>
                            </div>
                            <ul class="ehba-conversion-badges">
                                <li><?php esc_html_e( 'Career-ready training', 'ehba-luxury-academy' ); ?></li>
                                <li><?php esc_html_e( 'Expert salon links', 'ehba-luxury-academy' ); ?></li>
                                <li><?php esc_html_e( 'Premium resources', 'ehba-luxury-academy' ); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="ehba-course-detail-body">
                    <?php the_content(); ?>
                </div>
                <div class="ehba-course-detail-panels">
                    <?php
                    $learning_outcomes = ehba_parse_string_list( get_post_meta( get_the_ID(), 'course_learning_outcomes', true ) );
                    $requirements = ehba_parse_string_list( get_post_meta( get_the_ID(), 'course_requirements', true ) );
                    $certificate = get_post_meta( get_the_ID(), 'course_certificate_name', true );
                    ?>
                    <?php if ( ! empty( $learning_outcomes ) || ! empty( $requirements ) || $certificate ) : ?>
                        <div class="ehba-course-detail-grid ehba-course-detail-panels-grid">
                            <?php if ( ! empty( $learning_outcomes ) ) : ?>
                                <section class="ehba-dashboard-card ehba-course-panel">
                                    <h2><?php esc_html_e( 'What You Will Learn', 'ehba-luxury-academy' ); ?></h2>
                                    <ul class="ehba-list ehba-list-check">
                                        <?php foreach ( $learning_outcomes as $outcome ) : ?>
                                            <li><?php echo esc_html( $outcome ); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </section>
                            <?php endif; ?>
                            <?php if ( ! empty( $requirements ) ) : ?>
                                <section class="ehba-dashboard-card ehba-course-panel">
                                    <h2><?php esc_html_e( 'Course Requirements', 'ehba-luxury-academy' ); ?></h2>
                                    <ul class="ehba-list ehba-list-simple">
                                        <?php foreach ( $requirements as $requirement ) : ?>
                                            <li><?php echo esc_html( $requirement ); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </section>
                            <?php endif; ?>
                            <?php if ( $certificate ) : ?>
                                <section class="ehba-dashboard-card ehba-course-panel ehba-course-certificate-panel">
                                    <h2><?php esc_html_e( 'Certificate Included', 'ehba-luxury-academy' ); ?></h2>
                                    <p><?php echo esc_html( $certificate ); ?></p>
                                </section>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>

            <?php
            if ( function_exists( 'ehba_render_business_recommendations' ) ) {
                ehba_render_business_recommendations( get_the_ID(), 'course' );
            }
            ?>
        <?php endwhile; ?>
    </div>
</section>
<?php get_footer(); ?>