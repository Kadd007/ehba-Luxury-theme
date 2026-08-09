<?php
/**
 * Testimonial card
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<?php do_action( 'ehba_before_dynamic_card', get_post() ); ?>
<article <?php post_class( 'ehba-card testimonial-card' ); ?> id="post-<?php the_ID(); ?>">
    <?php $client_photo_id = (int) get_post_meta( get_the_ID(), 'client_photo', true ); ?>
    <?php $image_id = $client_photo_id ? $client_photo_id : get_post_thumbnail_id( get_the_ID() ); ?>
    <?php if ( $image_id ) : ?>
        <div class="ehba-card-media">
            <?php echo wp_get_attachment_image( $image_id, 'ehba-card', false, array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
        </div>
    <?php endif; ?>
    <div class="ehba-card-body">
        <?php $testimonial_text = get_post_meta( get_the_ID(), 'testimonial_text', true ); ?>
        <div class="testimonial-content"><?php echo wp_kses_post( wp_trim_words( $testimonial_text ?: get_the_content(), 28 ) ); ?></div>
        <div class="testimonial-meta">
            <strong class="name"><?php echo esc_html( get_post_meta( get_the_ID(), 'client_name', true ) ?: get_the_title() ); ?></strong>
            <?php $rating = get_post_meta( get_the_ID(), 'rating', true ); if ( $rating ) : ?>
                <span class="rating" aria-label="<?php echo esc_attr( sprintf( __( '%s out of 5', 'ehba-luxury-academy' ), $rating ) ); ?>"><?php echo esc_html( $rating ); ?>/5</span>
            <?php endif; ?>
        </div>
        <?php $related = get_post_meta( get_the_ID(), 'service_or_course', true ); ?>
        <?php if ( $related ) : ?>
            <div class="testimonial-related"><?php echo esc_html( $related ); ?></div>
        <?php endif; ?>
    </div>
</article>
<?php do_action( 'ehba_after_dynamic_card', get_post() ); ?>