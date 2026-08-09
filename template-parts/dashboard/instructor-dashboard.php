<?php
/**
 * Instructor dashboard content section
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
$instructor_courses = ehba_get_instructor_courses( $current_user->ID );
$instructor_student_count = ehba_get_instructor_student_count( $current_user->ID );
$earnings_summary = ehba_get_instructor_earnings_summary( $current_user->ID );
$course_post_type = ehba_get_tutor_course_post_type();
$course_create_url = admin_url( 'post-new.php?post_type=' . rawurlencode( $course_post_type ) );
$profile_post = get_page_by_path( 'instructors', OBJECT, 'ehba_instructor' );
$profile_url = $profile_post ? get_permalink( $profile_post ) : home_url( '/instructors/' );
?>
<div class="ehba-dashboard-layout ehba-instructor-dashboard-layout">
    <aside class="ehba-dashboard-sidebar">
        <div class="ehba-dashboard-card ehba-dashboard-profile-card">
            <div class="ehba-dashboard-avatar"><?php echo get_avatar( $current_user->ID, 96 ); ?></div>
            <h2><?php echo esc_html( $current_user->display_name ); ?></h2>
            <p><?php echo esc_html( $current_user->user_email ); ?></p>
            <p class="ehba-dashboard-status"><?php esc_html_e( 'Instructor', 'ehba-luxury-academy' ); ?></p>
        </div>
        <div class="ehba-dashboard-card">
            <h3><?php esc_html_e( 'Quick Actions', 'ehba-luxury-academy' ); ?></h3>
            <div class="ehba-dashboard-actions">
                <a class="ehba-button primary" href="<?php echo esc_url( $course_create_url ); ?>"><?php esc_html_e( 'New Course', 'ehba-luxury-academy' ); ?></a>
                <a class="ehba-button secondary" href="<?php echo esc_url( $profile_url ); ?>"><?php esc_html_e( 'View Profile', 'ehba-luxury-academy' ); ?></a>
            </div>
        </div>
        <div class="ehba-dashboard-card">
            <h3><?php esc_html_e( 'Portfolio Summary', 'ehba-luxury-academy' ); ?></h3>
            <ul class="ehba-dashboard-summary-list">
                <li><span><?php esc_html_e( 'Courses', 'ehba-luxury-academy' ); ?></span><strong><?php echo esc_html( count( $instructor_courses ) ); ?></strong></li>
                <li><span><?php esc_html_e( 'Students', 'ehba-luxury-academy' ); ?></span><strong><?php echo esc_html( $instructor_student_count ); ?></strong></li>
                <li><span><?php esc_html_e( 'Earnings', 'ehba-luxury-academy' ); ?></span><strong><?php echo esc_html( $earnings_summary['available'] ? $earnings_summary['currency'] . number_format_i18n( $earnings_summary['total'], 2 ) : esc_html__( 'N/A', 'ehba-luxury-academy' ) ); ?></strong></li>
            </ul>
        </div>
    </aside>

    <main class="ehba-dashboard-main">
        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Instructor Overview', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <div class="ehba-dashboard-summary-grid ehba-instructor-summary-grid">
                <div class="ehba-dashboard-metric">
                    <span class="ehba-dashboard-metric-label"><?php esc_html_e( 'Courses', 'ehba-luxury-academy' ); ?></span>
                    <strong><?php echo esc_html( count( $instructor_courses ) ); ?></strong>
                </div>
                <div class="ehba-dashboard-metric">
                    <span class="ehba-dashboard-metric-label"><?php esc_html_e( 'Students', 'ehba-luxury-academy' ); ?></span>
                    <strong><?php echo esc_html( $instructor_student_count ); ?></strong>
                </div>
                <div class="ehba-dashboard-metric">
                    <span class="ehba-dashboard-metric-label"><?php esc_html_e( 'Earnings', 'ehba-luxury-academy' ); ?></span>
                    <strong><?php echo $earnings_summary['available'] ? esc_html( $earnings_summary['currency'] . number_format_i18n( $earnings_summary['total'], 2 ) ) : esc_html__( 'N/A', 'ehba-luxury-academy' ); ?></strong>
                </div>
            </div>
        </section>

        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Course Management', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <?php if ( ! empty( $instructor_courses ) ) : ?>
                <div class="ehba-cards-grid ehba-dashboard-courses-grid">
                    <?php
                    foreach ( $instructor_courses as $course ) :
                        $course_id = is_object( $course ) ? $course->ID : (int) $course;
                        if ( ! $course_id ) {
                            continue;
                        }
                        $course_post = get_post( $course_id );
                        if ( ! $course_post ) {
                            continue;
                        }
                        setup_postdata( $course_post );
                        ?>
                        <article class="ehba-card ehba-dashboard-course-card">
                            <?php if ( has_post_thumbnail( $course_id ) ) : ?>
                                <div class="ehba-dashboard-course-media"><?php echo get_the_post_thumbnail( $course_id, 'ehba-course' ); ?></div>
                            <?php endif; ?>
                            <div class="ehba-card-body">
                                <h4><a href="<?php echo esc_url( get_permalink( $course_id ) ); ?>"><?php echo esc_html( get_the_title( $course_id ) ); ?></a></h4>
                                <p><?php echo esc_html( wp_trim_words( get_post_field( 'post_excerpt', $course_id ), 20 ) ); ?></p>
                                <div class="ehba-dashboard-course-actions">
                                    <a class="ehba-button secondary" href="<?php echo esc_url( get_edit_post_link( $course_id ) ); ?>"><?php esc_html_e( 'Edit Course', 'ehba-luxury-academy' ); ?></a>
                                    <a class="ehba-button" href="<?php echo esc_url( get_permalink( $course_id ) ); ?>"><?php esc_html_e( 'View Page', 'ehba-luxury-academy' ); ?></a>
                                </div>
                            </div>
                        </article>
                        <?php wp_reset_postdata(); ?>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e( 'You have not published any instructor courses yet.', 'ehba-luxury-academy' ); ?></p>
                <p><a class="ehba-button primary" href="<?php echo esc_url( $course_create_url ); ?>"><?php esc_html_e( 'Create your first course', 'ehba-luxury-academy' ); ?></a></p>
            <?php endif; ?>
        </section>

        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Teaching Insights', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <ul class="ehba-dashboard-summary-list">
                <li><span><?php esc_html_e( 'Lesson Management', 'ehba-luxury-academy' ); ?></span><strong><?php esc_html_e( 'Tutor LMS', 'ehba-luxury-academy' ); ?></strong></li>
                <li><span><?php esc_html_e( 'Quiz Access', 'ehba-luxury-academy' ); ?></span><strong><?php esc_html_e( 'Tutor LMS', 'ehba-luxury-academy' ); ?></strong></li>
                <li><span><?php esc_html_e( 'Student Progress', 'ehba-luxury-academy' ); ?></span><strong><?php esc_html_e( 'Available in Tutor', 'ehba-luxury-academy' ); ?></strong></li>
            </ul>
        </section>

        <?php echo ehba_render_community_sections( $current_user->ID ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </main>
</div>
