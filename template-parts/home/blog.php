<?php
/**
 * Homepage Blog section — latest posts
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'ehba_get_section_visibility' ) || ! ehba_get_section_visibility( 'blog' ) ) {
    return;
}

$post_type = ehba_get_dynamic_post_type( 'post', array( 'news', 'articles', 'blog' ) );
$args = array( 'post_type' => $post_type, 'posts_per_page' => 3, 'post_status' => 'publish' );
$q = new WP_Query( $args );
?>
<section class="ehba-section ehba-blog" aria-label="Blog">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'From the Blog', 'ehba-luxury-academy' ); ?></span>
            <h2 class="title"><?php esc_html_e( 'Latest Editorial', 'ehba-luxury-academy' ); ?></h2>
            <div class="description"><?php esc_html_e( 'Beauty tips, academy news and product education for the modern client and learner.', 'ehba-luxury-academy' ); ?></div>
        </div>
        <div class="ehba-cards-grid">
            <?php if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>
                <?php get_template_part( 'template-parts/content/content', 'post' ); ?>
            <?php endwhile; wp_reset_postdata(); else: ?>
                <p class="ehba-no-results"><?php esc_html_e( 'No recent posts.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </div>

        <?php
        if ( post_type_exists( $post_type ) && 'post' !== $post_type ) {
            $blog_archive_link = get_post_type_archive_link( $post_type );
        } else {
            $blog_archive_link = get_permalink( get_option( 'page_for_posts', 0 ) );
        }

        if ( ! $blog_archive_link ) {
            $blog_archive_link = esc_url( site_url( '/blog' ) );
        }
        ?>
        <div class="ehba-section-footer ehba-section-footer--centered">
            <?php echo ehba_button( array(
                'url'   => $blog_archive_link,
                'text'  => esc_html__( 'Browse all insights', 'ehba-luxury-academy' ),
                'class' => 'secondary',
            ) ); ?>
        </div>
    </div>
</section>