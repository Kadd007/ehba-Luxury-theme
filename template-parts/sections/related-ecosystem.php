<?php
/**
 * Related ecosystem content section.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

$args = get_query_var( 'ehba_related_section_args', array() );
if ( empty( $args['posts'] ) || ! is_array( $args['posts'] ) ) {
    return;
}

$title = isset( $args['title'] ) ? $args['title'] : '';
$description = isset( $args['description'] ) ? $args['description'] : '';
$class = isset( $args['class'] ) ? $args['class'] : '';

?>
<section class="ehba-section ehba-related-ecosystem <?php echo esc_attr( $class ); ?>">
    <div class="ehba-container">
        <div class="ehba-section-header">
            <?php if ( $title ) : ?>
                <h2 class="title"><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
            <?php if ( $description ) : ?>
                <p class="description"><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>
        </div>

        <div class="ehba-card-wrapper ehba-related-cards">
            <?php
            global $post;
            $current_post = $post;
            foreach ( $args['posts'] as $related_post_id ) :
                $related_post = get_post( $related_post_id );
                if ( ! $related_post || 'publish' !== $related_post->post_status ) {
                    continue;
                }
                setup_postdata( $related_post );
                $type = get_post_type( $related_post );

                if ( 'product' === $type ) {
                    get_template_part( 'template-parts/cards/product-card' );
                } elseif ( 'ehba_service' === $type ) {
                    get_template_part( 'template-parts/cards/service-card' );
                } elseif ( 'ehba_instructor' === $type ) {
                    get_template_part( 'template-parts/cards/team-card' );
                } elseif ( 'ehba_gallery' === $type ) {
                    get_template_part( 'template-parts/cards/gallery-card' );
                } elseif ( in_array( $type, array( 'courses', 'tutor_course' ), true ) ) {
                    get_template_part( 'template-parts/academy/course-card' );
                } elseif ( 'ehba_testimonial' === $type ) {
                    get_template_part( 'template-parts/cards/testimonial-card' );
                } else {
                    get_template_part( 'template-parts/cards/product-card' );
                }
            endforeach;
            wp_reset_postdata();
            $post = $current_post;
            ?>
        </div>
    </div>
</section>
