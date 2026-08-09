<?php
/**
 * Academy homepage section
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

$heading = ehba_get_theme_option( 'academy_heading', __( 'Master Beauty. Build Your Future.', 'ehba-luxury-academy' ) );
$subheading = ehba_get_theme_option( 'academy_subheading', __( 'Launch your professional beauty career with premium training and certification.', 'ehba-luxury-academy' ) );
$cta_url = get_post_type_archive_link( ehba_get_tutor_course_post_type() );
if ( ! $cta_url ) {
    $cta_url = home_url( '/courses/' );
}

$featured_courses = ehba_get_featured_courses( array( 'posts_per_page' => 4 ) );
if ( ! $featured_courses->have_posts() ) {
    $featured_courses = ehba_get_courses( array( 'posts_per_page' => 4 ) );
}
$categories = ehba_get_tutor_course_categories( 5 );
$instructors = ehba_get_instructors( array( 'posts_per_page' => 4 ) );
$testimonials = ehba_get_testimonials( array( 'posts_per_page' => 3 ) );
?>
<section class="ehba-section ehba-academy-home" aria-label="Academy Home">
    <div class="ehba-container">
        <div class="ehba-section-header ehba-academy-hero">
            <span class="eyebrow"><?php esc_html_e( 'EHBA Academy', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php echo esc_html( $heading ); ?></h2>
            <div class="description"><?php echo esc_html( $subheading ); ?></div>
            <div class="ehba-hero-actions">
                <a class="ehba-button" href="<?php echo esc_url( $cta_url ); ?>"><?php esc_html_e( 'Browse Courses', 'ehba-luxury-academy' ); ?></a>
                <a class="ehba-button secondary" href="<?php echo esc_url( home_url( '/student-dashboard/' ) ); ?>"><?php esc_html_e( 'Student Portal', 'ehba-luxury-academy' ); ?></a>
            </div>
        </div>

        <div class="ehba-conversion-panel ehba-conversion-panel--compact">
            <div>
                <span class="eyebrow"><?php esc_html_e( 'Student success', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Learn with luxury guidance and professional outcomes', 'ehba-luxury-academy' ); ?></h3>
                <p><?php esc_html_e( 'From foundational beauty skills to premium professional training, our academy pathways keep students confident and career-ready.', 'ehba-luxury-academy' ); ?></p>
            </div>
            <div class="ehba-conversion-stats">
                <div class="ehba-stat-pill"><strong>500+</strong><span><?php esc_html_e( 'students trained', 'ehba-luxury-academy' ); ?></span></div>
                <div class="ehba-stat-pill"><strong>96%</strong><span><?php esc_html_e( 'satisfaction rate', 'ehba-luxury-academy' ); ?></span></div>
                <div class="ehba-stat-pill"><strong>1:1</strong><span><?php esc_html_e( 'support available', 'ehba-luxury-academy' ); ?></span></div>
            </div>
        </div>

        <div class="ehba-section-grid ehba-academy-grid">
            <div class="ehba-col-8">
                <div class="ehba-section-subheader">
                    <h3><?php esc_html_e( 'Featured Courses', 'ehba-luxury-academy' ); ?></h3>
                </div>
                <div class="ehba-filterable-courses" data-post-type="<?php echo esc_attr( ehba_get_tutor_course_post_type() ); ?>">
                    <?php if ( function_exists( 'ehba_render_tutor_course_filters' ) ) : ?>
                        <?php ehba_render_tutor_course_filters(); ?>
                    <?php endif; ?>
                    <div class="<?php echo esc_attr( ehba_get_tutor_course_listing_classes() ); ?>">
                        <?php if ( $featured_courses->have_posts() ) : while ( $featured_courses->have_posts() ) : $featured_courses->the_post(); ?>
                            <?php get_template_part( 'template-parts/academy/course-card' ); ?>
                        <?php endwhile; wp_reset_postdata(); else : ?>
                            <p><?php esc_html_e( 'No featured courses found yet.', 'ehba-luxury-academy' ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <aside class="ehba-col-4 ehba-academy-sidebar">
                <div class="ehba-dashboard-card ehba-academy-sidebar-card">
                    <h3><?php esc_html_e( 'Popular Categories', 'ehba-luxury-academy' ); ?></h3>
                    <?php if ( ! empty( $categories ) ) : ?>
                        <ul class="ehba-category-list">
                            <?php foreach ( $categories as $category ) : ?>
                                <li><a href="<?php echo esc_url( get_term_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p><?php esc_html_e( 'No categories available yet.', 'ehba-luxury-academy' ); ?></p>
                    <?php endif; ?>
                </div>
                <div class="ehba-dashboard-card ehba-academy-sidebar-card">
                    <h3><?php esc_html_e( 'Student Success Spotlight', 'ehba-luxury-academy' ); ?></h3>
                    <p><?php esc_html_e( 'Our students progress from first-time learners to confident professionals with premium guidance, practical training and salon-ready results.', 'ehba-luxury-academy' ); ?></p>
                    <a class="ehba-button secondary" href="<?php echo esc_url( home_url( '/student-dashboard/' ) ); ?>"><?php esc_html_e( 'View Student Portal', 'ehba-luxury-academy' ); ?></a>
                </div>
                <div class="ehba-dashboard-card ehba-academy-sidebar-card">
                    <h3><?php esc_html_e( 'Instructor Showcase', 'ehba-luxury-academy' ); ?></h3>
                    <?php if ( $instructors->have_posts() ) : ?>
                        <ul class="ehba-instructor-list">
                            <?php while ( $instructors->have_posts() ) : $instructors->the_post(); ?>
                                <li>
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    <div class="ehba-instructor-role"><?php echo esc_html( get_post_meta( get_the_ID(), 'instructor_position', true ) ); ?></div>
                                </li>
                            <?php endwhile; wp_reset_postdata(); ?>
                        </ul>
                    <?php else : ?>
                        <p><?php esc_html_e( 'No instructors available yet.', 'ehba-luxury-academy' ); ?></p>
                    <?php endif; ?>
                </div>
            </aside>
        </div>

        <section class="ehba-section ehba-academy-testimonials">
            <div class="ehba-section-header">
                <span class="eyebrow"><?php esc_html_e( 'Student Success', 'ehba-luxury-academy' ); ?></span>
                <h3 class="title"><?php esc_html_e( 'Testimonials from our students', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <div class="ehba-cards-grid ehba-testimonial-grid">
                <?php if ( $testimonials->have_posts() ) : while ( $testimonials->have_posts() ) : $testimonials->the_post(); ?>
                    <?php get_template_part( 'template-parts/cards/testimonial-card' ); ?>
                <?php endwhile; wp_reset_postdata(); else : ?>
                    <p><?php esc_html_e( 'No testimonials available yet.', 'ehba-luxury-academy' ); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <section class="ehba-section ehba-academy-certification-banner">
            <div class="ehba-academy-banner">
                <div>
                    <h3><?php esc_html_e( 'Achieve Professional Certification', 'ehba-luxury-academy' ); ?></h3>
                    <p><?php esc_html_e( 'Our accredited courses deliver beauty certificates that elevate your career.', 'ehba-luxury-academy' ); ?></p>
                </div>
                <a class="ehba-button" href="<?php echo esc_url( $cta_url ); ?>"><?php esc_html_e( 'Start Learning Today', 'ehba-luxury-academy' ); ?></a>
            </div>
        </section>
    </div>
</section>
