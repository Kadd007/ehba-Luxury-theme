<?php
/**
 * Homepage journey section — connects Salon, Academy and Shop
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'journeys' ) ) {
    return;
}

$service_post_type = ehba_get_dynamic_post_type( 'ehba_service', array( 'services' ) );
$service_archive = post_type_exists( $service_post_type ) ? get_post_type_archive_link( $service_post_type ) : '';
$service_archive = $service_archive ? $service_archive : esc_url( site_url( '/services' ) );

$course_post_type = ehba_get_tutor_course_post_type();
$course_archive = post_type_exists( $course_post_type ) ? get_post_type_archive_link( $course_post_type ) : '';
$course_archive = $course_archive ? $course_archive : esc_url( site_url( '/courses' ) );

$shop_link = ehba_is_woocommerce_active() ? wc_get_page_permalink( 'shop' ) : esc_url( site_url( '/shop' ) );
?>

<section class="ehba-section ehba-journeys" aria-label="EHBA experience journeys">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Your EHBA journey', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Luxury Salon, Academy and Shop', 'ehba-luxury-academy' ); ?></h2>
            <p class="description"><?php esc_html_e( 'From appointment booking to professional learning and premium products, EHBA brings every beauty journey together in one elegant experience.', 'ehba-luxury-academy' ); ?></p>
        </div>

        <div class="ehba-card-wrapper">
            <article class="ehba-card ehba-journey-card">
                <span class="eyebrow"><?php esc_html_e( 'Salon Experience', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Book your luxury appointment', 'ehba-luxury-academy' ); ?></h3>
                <p><?php esc_html_e( 'Discover premium salon services, expert stylists and tailored beauty treatments designed for an elevated self-care experience.', 'ehba-luxury-academy' ); ?></p>
                <?php echo ehba_booking_button( array(
                    'text' => esc_html__( 'Book Appointment', 'ehba-luxury-academy' ),
                    'fallback_url' => $service_archive,
                    'class' => 'primary',
                ) ); ?>
            </article>

            <article class="ehba-card ehba-journey-card">
                <span class="eyebrow"><?php esc_html_e( 'Academy Path', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Explore professional courses', 'ehba-luxury-academy' ); ?></h3>
                <p><?php esc_html_e( 'Choose from accredited beauty and hair courses, learn from industry experts and build the skills for a confident career.', 'ehba-luxury-academy' ); ?></p>
                <?php echo ehba_button( array(
                    'url' => $course_archive,
                    'text' => esc_html__( 'Browse Courses', 'ehba-luxury-academy' ),
                    'class' => 'secondary',
                ) ); ?>
            </article>

            <article class="ehba-card ehba-journey-card">
                <span class="eyebrow"><?php esc_html_e( 'Beauty Shop', 'ehba-luxury-academy' ); ?></span>
                <h3><?php esc_html_e( 'Shop premium products', 'ehba-luxury-academy' ); ?></h3>
                <p><?php esc_html_e( 'Select luxury beauty essentials, tools and self-care must-haves curated to enhance salon results and training outcomes.', 'ehba-luxury-academy' ); ?></p>
                <?php echo ehba_button( array(
                    'url' => $shop_link,
                    'text' => esc_html__( 'Visit Shop', 'ehba-luxury-academy' ),
                    'class' => 'secondary',
                ) ); ?>
            </article>
        </div>
    </div>
</section>
