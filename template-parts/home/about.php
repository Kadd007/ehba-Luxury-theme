<?php
/**
 * Homepage about section — pulls from About page or customizer
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'about' ) ) {
    return;
}

$about_heading = ehba_get_theme_option( 'ehba_about_heading', ehba_get_business_content( 'brand', 'about_heading', esc_html__( 'About EHBA', 'ehba-luxury-academy' ) ) );
$about_text = ehba_get_theme_option( 'ehba_about_text', ehba_get_business_content( 'brand', 'about_intro', '' ) );
$about_story = ehba_get_business_content( 'brand', 'founder_story', '' );
$brand_items = array(
    array(
        'title' => esc_html__( 'Mission', 'ehba-luxury-academy' ),
        'description' => ehba_get_business_content( 'brand', 'mission', '' ),
    ),
    array(
        'title' => esc_html__( 'Vision', 'ehba-luxury-academy' ),
        'description' => ehba_get_business_content( 'brand', 'vision', '' ),
    ),
    array(
        'title' => esc_html__( 'Values', 'ehba-luxury-academy' ),
        'description' => ehba_get_business_content( 'brand', 'values', '' ),
    ),
);

// Attempt to load the page titled 'about' (slug)
$about_page = get_page_by_path( 'about' );
$has_about_image = ( $about_page && has_post_thumbnail( $about_page->ID ) ) || ( ! $about_page && has_post_thumbnail() );
$content_col_class = $has_about_image ? 'ehba-col-6' : 'ehba-col-12';
?>
<section class="ehba-section ehba-about-section" aria-label="About">
    <div class="ehba-container">
        <div class="ehba-grid">
            <?php if ( $has_about_image ) : ?>
                <div class="ehba-col-6">
                    <?php if ( $about_page && has_post_thumbnail( $about_page->ID ) ) : ?>
                        <?php echo wp_get_attachment_image( get_post_thumbnail_id( $about_page->ID ), 'ehba-service', false, array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title( $about_page->ID ) ) ) ); ?>
                    <?php elseif ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'ehba-service' ); ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="<?php echo esc_attr( $content_col_class ); ?>">
                <div class="ehba-section-header">
                    <?php if ( $about_heading ) : ?>
                        <span class="eyebrow"><?php echo esc_html( $about_heading ); ?></span>
                    <?php endif; ?>
                    <h2 class="title"><?php echo esc_html( $about_page ? get_the_title( $about_page->ID ) : get_bloginfo( 'name' ) ); ?></h2>
                    <div class="description">
                        <?php if ( $about_text ) : ?>
                            <p><?php echo wp_kses_post( $about_text ); ?></p>
                        <?php elseif ( $about_page ) : ?>
                            <?php echo wp_kses_post( apply_filters( 'the_content', $about_page->post_content ) ); ?>
                        <?php endif; ?>
                        <?php if ( $about_story ) : ?>
                            <p><?php echo wp_kses_post( $about_story ); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if ( $about_page ) : ?>
                        <?php echo ehba_button( array( 'url' => get_permalink( $about_page->ID ), 'text' => esc_html__( 'Learn more', 'ehba-luxury-academy' ) ) ); ?>
                    <?php endif; ?>
                </div>
                <?php get_template_part( 'template-parts/sections/brand-pillars', null, array( 'items' => $brand_items ) ); ?>
            </div>
        </div>
    </div>
</section>