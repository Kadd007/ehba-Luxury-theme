<?php
/**
 * Single template for EHBA Service
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) : the_post();
    $price = esc_html( get_post_meta( get_the_ID(), 'service_price', true ) );
    $duration = esc_html( get_post_meta( get_the_ID(), 'service_duration', true ) );
    $booking = esc_url( get_post_meta( get_the_ID(), 'service_booking_link', true ) );
    $short = wp_kses_post( get_post_meta( get_the_ID(), 'service_short_description', true ) );
    $service_image = ehba_get_dynamic_featured_image_id( get_the_ID() );
    ?>
    <section class="ehba-section ehba-service-single">
        <div class="ehba-container">
            <?php get_template_part( 'template-parts/global/breadcrumbs' ); ?>
            <div class="ehba-grid">
                <div class="ehba-col-6">
                    <?php if ( $service_image ) : ?>
                        <div class="service-hero"><?php echo wp_get_attachment_image( $service_image, 'ehba-service', false, array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?></div>
                    <?php elseif ( has_post_thumbnail() ) : ?>
                        <div class="service-hero"><?php echo get_the_post_thumbnail( get_the_ID(), 'ehba-service', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?></div>
                    <?php endif; ?>
                </div>
                <div class="ehba-col-6">
                    <div class="service-content">
                        <h1><?php the_title(); ?></h1>
                        <div class="service-meta">
                            <?php the_terms( get_the_ID(), 'service_category', '<span class="service-cats">', ', ', '</span>' ); ?>
                            <?php if ( taxonomy_exists( 'service_audience' ) ) : ?>
                                <?php the_terms( get_the_ID(), 'service_audience', '<span class="service-cats">', ', ', '</span>' ); ?>
                            <?php endif; ?>
                        </div>
                        <div class="service-desc"><?php the_content(); ?></div>
                        <?php if ( $short ) : ?><div class="service-short"><?php echo $short; ?></div><?php endif; ?>
                        <?php $requirements = wp_kses_post( get_post_meta( get_the_ID(), 'service_requirements', true ) ); ?>
                        <?php if ( $requirements ) : ?>
                            <div class="service-requirements ehba-glass-card">
                                <strong><?php esc_html_e( 'Preparation & requirements', 'ehba-luxury-academy' ); ?></strong>
                                <p><?php echo $requirements; ?></p>
                            </div>
                        <?php endif; ?>
                        <div class="service-info">
                            <?php if ( $price ) : ?><div class="service-price"><?php echo $price; ?></div><?php endif; ?>
                            <?php if ( $duration ) : ?><div class="service-duration"><?php echo $duration; ?></div><?php endif; ?>
                        </div>
                        <div class="service-actions">
                            <?php echo ehba_booking_button( array(
                                'text'            => esc_html__( 'Book This Service', 'ehba-luxury-academy' ),
                                'ehba_service_id' => get_the_ID(),
                                'fallback_url'    => $booking ?: ehba_get_amelia_booking_page_url(),
                                'class'           => 'primary',
                            ) ); ?>
                            <a class="ehba-button secondary" href="<?php echo esc_url( get_post_type_archive_link( ehba_get_tutor_course_post_type() ) ?: site_url( '/courses' ) ); ?>"><?php esc_html_e( 'Explore Related Courses', 'ehba-luxury-academy' ); ?></a>
                        </div>
                        <div class="ehba-conversion-panel ehba-conversion-panel--inline">
                            <div>
                                <span class="eyebrow"><?php esc_html_e( 'Luxury salon journey', 'ehba-luxury-academy' ); ?></span>
                                <h3><?php esc_html_e( 'Pair your visit with premium education and care', 'ehba-luxury-academy' ); ?></h3>
                                <p><?php esc_html_e( 'Discover academy courses and beauty products designed to extend your service experience beyond the salon visit.', 'ehba-luxury-academy' ); ?></p>
                            </div>
                            <ul class="ehba-conversion-badges">
                                <li><?php esc_html_e( 'Professional recommendations', 'ehba-luxury-academy' ); ?></li>
                                <li><?php esc_html_e( 'Beauty education', 'ehba-luxury-academy' ); ?></li>
                                <li><?php esc_html_e( 'Premium products', 'ehba-luxury-academy' ); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    if ( function_exists( 'ehba_render_business_recommendations' ) ) {
        ehba_render_business_recommendations( get_the_ID(), 'service' );
    }
    ?>
<?php
endwhile;

get_footer();
?>