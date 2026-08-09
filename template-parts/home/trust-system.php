<?php
/**
 * Trust system section for EHBA homepage.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'trust_system' ) ) {
    return;
}

$testimonial_type = ehba_get_dynamic_post_type( 'ehba_testimonial', array( 'testimonials' ) );
$testimonial_query = new WP_Query( array(
    'post_type'      => $testimonial_type,
    'posts_per_page' => 6,
    'post_status'    => 'publish',
) );
$testimonial_posts = $testimonial_query->posts;
$highlight_testimonial = isset( $testimonial_posts[0] ) ? $testimonial_posts[0] : null;
$review_posts = array_slice( $testimonial_posts, 1, 3 );

$instructor_type = ehba_get_dynamic_post_type( 'ehba_instructor', array( 'instructors' ) );
$instructor_query = new WP_Query( array(
    'post_type'      => $instructor_type,
    'posts_per_page' => 4,
    'post_status'    => 'publish',
) );

$gallery_type = ehba_get_dynamic_post_type( 'ehba_gallery', array( 'gallery' ) );

$find_gallery_category_term = function( $candidates ) {
    foreach ( (array) $candidates as $candidate ) {
        $candidate = sanitize_text_field( $candidate );
        if ( empty( $candidate ) ) {
            continue;
        }

        $term = get_term_by( 'slug', sanitize_title( $candidate ), 'gallery_category' );
        if ( $term && ! is_wp_error( $term ) ) {
            return $term;
        }

        $term = get_term_by( 'name', $candidate, 'gallery_category' );
        if ( $term && ! is_wp_error( $term ) ) {
            return $term;
        }
    }
    return false;
};

$graduate_term = $find_gallery_category_term( array( 'graduate-showcase', 'graduates', 'graduate', 'student showcase', 'student success' ) );
$before_after_term = $find_gallery_category_term( array( 'before-after', 'transformations', 'before and after', 'before & after' ) );

$graduate_gallery_args = array(
    'post_type'      => $gallery_type,
    'posts_per_page' => 3,
    'post_status'    => 'publish',
);
if ( $graduate_term ) {
    $graduate_gallery_args['tax_query'] = array(
        array(
            'taxonomy' => 'gallery_category',
            'field'    => 'term_id',
            'terms'    => array( absint( $graduate_term->term_id ) ),
        ),
    );
}
$graduate_gallery = new WP_Query( $graduate_gallery_args );

$before_after_gallery_args = array(
    'post_type'      => $gallery_type,
    'posts_per_page' => 4,
    'post_status'    => 'publish',
);
if ( $before_after_term ) {
    $before_after_gallery_args['tax_query'] = array(
        array(
            'taxonomy' => 'gallery_category',
            'field'    => 'term_id',
            'terms'    => array( absint( $before_after_term->term_id ) ),
        ),
    );
}
$before_after_gallery = new WP_Query( $before_after_gallery_args );

$stats = ehba_get_homepage_stats();
?>

<section class="ehba-section ehba-trust-system" aria-label="Trust and success stories">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Trust & Results', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Luxury beauty outcomes you can trust', 'ehba-luxury-academy' ); ?></h2>
            <div class="description"><?php esc_html_e( 'Real graduate achievements, certified instructors, and transformation stories that prove EHBA delivers premium beauty education and salon excellence.', 'ehba-luxury-academy' ); ?></div>
        </div>

        <div class="ehba-trust-system-top">
            <div class="ehba-trust-stat-grid">
                <?php if ( ! empty( $stats ) ) : ?>
                    <?php foreach ( $stats as $stat ) : ?>
                        <div class="ehba-stat-pill">
                            <strong><?php echo esc_html( $stat['value'] ); ?></strong>
                            <span><?php echo esc_html( $stat['label'] ); ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="ehba-stat-pill">
                        <strong>20+</strong>
                        <span><?php esc_html_e( 'Certified stylists', 'ehba-luxury-academy' ); ?></span>
                    </div>
                    <div class="ehba-stat-pill">
                        <strong>150+</strong>
                        <span><?php esc_html_e( 'Successful graduates', 'ehba-luxury-academy' ); ?></span>
                    </div>
                    <div class="ehba-stat-pill">
                        <strong>4.9/5</strong>
                        <span><?php esc_html_e( 'Client satisfaction', 'ehba-luxury-academy' ); ?></span>
                    </div>
                    <div class="ehba-stat-pill">
                        <strong>12+</strong>
                        <span><?php esc_html_e( 'Years of experience', 'ehba-luxury-academy' ); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="ehba-trust-highlight ehba-glass-panel">
                <span class="eyebrow"><?php esc_html_e( 'Student Success', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Graduate success stories from the EHBA community', 'ehba-luxury-academy' ); ?></h3>
                <?php if ( $highlight_testimonial ) : ?>
                    <?php setup_postdata( $highlight_testimonial ); ?>
                    <blockquote class="ehba-trust-quote">
                        <?php echo wp_kses_post( wp_trim_words( get_post_meta( $highlight_testimonial->ID, 'testimonial_text', true ) ?: get_the_content(), 40, '...' ) ); ?>
                    </blockquote>
                    <div class="ehba-trust-quote-meta">
                        <strong><?php echo esc_html( get_post_meta( $highlight_testimonial->ID, 'client_name', true ) ?: get_the_title( $highlight_testimonial ) ); ?></strong>
                        <?php $related = get_post_meta( $highlight_testimonial->ID, 'service_or_course', true ); ?>
                        <?php if ( $related ) : ?>
                            <span><?php echo esc_html( $related ); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p><?php esc_html_e( 'EHBA students and clients trust our expertise, graduating with confidence and real career-ready skills.', 'ehba-luxury-academy' ); ?></p>
                <?php endif; ?>
                <ul class="ehba-trust-highlights">
                    <li><?php esc_html_e( 'Certified educators and industry-leading mentors', 'ehba-luxury-academy' ); ?></li>
                    <li><?php esc_html_e( 'Graduate showcases that demonstrate real transformation', 'ehba-luxury-academy' ); ?></li>
                    <li><?php esc_html_e( 'Honest reviews from students and salon clients', 'ehba-luxury-academy' ); ?></li>
                </ul>
            </div>
        </div>

        <div class="ehba-trust-showcase-grid">
            <div class="ehba-glass-panel ehba-trust-showcase-panel">
                <span class="eyebrow"><?php esc_html_e( 'Instructor credibility', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Certified educators with salon expertise', 'ehba-luxury-academy' ); ?></h3>
                <div class="ehba-team-cred-grid">
                    <?php if ( $instructor_query->have_posts() ) : while ( $instructor_query->have_posts() ) : $instructor_query->the_post(); ?>
                        <article class="ehba-team-cred-card">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="ehba-team-cred-avatar"><?php the_post_thumbnail( 'thumbnail' ); ?></div>
                            <?php endif; ?>
                            <div class="ehba-team-cred-copy">
                                <h3><?php the_title(); ?></h3>
                                <div class="team-role"><?php echo esc_html( get_post_meta( get_the_ID(), 'instructor_position', true ) ); ?></div>
                                <?php $experience = get_post_meta( get_the_ID(), 'years_experience', true ); ?>
                                <?php if ( $experience ) : ?>
                                    <div class="team-meta"><?php echo esc_html( sprintf( __( '%s years experience', 'ehba-luxury-academy' ), $experience ) ); ?></div>
                                <?php endif; ?>
                                <?php $certifications = get_post_meta( get_the_ID(), 'certifications', true ); ?>
                                <?php if ( $certifications ) : ?>
                                    <div class="team-certifications"><?php echo esc_html( $certifications ); ?></div>
                                <?php endif; ?>
                                <div class="team-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18 ) ); ?></div>
                            </div>
                        </article>
                    <?php endwhile; wp_reset_postdata(); else : ?>
                        <p><?php esc_html_e( 'Our expert instructors set the highest standard for beauty education.', 'ehba-luxury-academy' ); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="ehba-glass-panel ehba-trust-showcase-panel">
                <span class="eyebrow"><?php esc_html_e( 'Graduate showcase', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Student outcomes and transformation stories', 'ehba-luxury-academy' ); ?></h3>
                <div class="ehba-gallery-card-grid">
                    <?php if ( $graduate_gallery->have_posts() ) : while ( $graduate_gallery->have_posts() ) : $graduate_gallery->the_post(); ?>
                        <?php get_template_part( 'template-parts/cards/gallery-card' ); ?>
                    <?php endwhile; wp_reset_postdata(); else : ?>
                        <p><?php esc_html_e( 'Discover the beauty stories our students create in salon and academy settings.', 'ehba-luxury-academy' ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if ( $before_after_gallery->have_posts() ) : ?>
            <div class="ehba-section-header ehba-trust-before-after-header">
                <span class="eyebrow"><?php esc_html_e( 'Transformations', 'ehba-luxury-academy' ); ?></span>
                <h2 class="title"><?php esc_html_e( 'Before and after gallery', 'ehba-luxury-academy' ); ?></h2>
                <div class="description"><?php esc_html_e( 'Showcasing the powerful beauty outcomes from EHBA salon services and student work.', 'ehba-luxury-academy' ); ?></div>
            </div>
            <div class="ehba-cards-grid ehba-gallery-grid ehba-trust-before-after-grid">
                <?php while ( $before_after_gallery->have_posts() ) : $before_after_gallery->the_post(); ?>
                    <?php get_template_part( 'template-parts/cards/gallery-card' ); ?>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        <?php endif; ?>

        <?php if ( ! empty( $review_posts ) ) : ?>
            <div class="ehba-section-header ehba-trust-review-header">
                <span class="eyebrow"><?php esc_html_e( 'Reviews', 'ehba-luxury-academy' ); ?></span>
                <h2 class="title"><?php esc_html_e( 'Client and student reviews', 'ehba-luxury-academy' ); ?></h2>
            </div>
            <div class="ehba-cards-grid ehba-testimonials-grid">
                <?php foreach ( $review_posts as $post ) : setup_postdata( $post ); ?>
                    <?php get_template_part( 'template-parts/cards/testimonial-card' ); ?>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
