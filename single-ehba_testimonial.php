<?php
/**
 * Single template for EHBA Testimonial
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) : the_post();
    $client = esc_html( get_post_meta( get_the_ID(), 'client_name', true ) );
    $rating = esc_html( get_post_meta( get_the_ID(), 'rating', true ) );
    $related = esc_html( get_post_meta( get_the_ID(), 'service_or_course', true ) );
    $testimonial_text = get_post_meta( get_the_ID(), 'testimonial_text', true );
    $client_photo_id = (int) get_post_meta( get_the_ID(), 'client_photo', true );
    $image_id = $client_photo_id ? $client_photo_id : get_post_thumbnail_id( get_the_ID() );
    ?>
    <section class="ehba-section ehba-testimonial-single">
        <div class="ehba-container">
            <article class="testimonial-full">
                <?php if ( $image_id ) : ?>
                    <div class="testimonial-photo"><?php echo wp_get_attachment_image( $image_id, 'ehba-card', false, array( 'loading' => 'lazy', 'alt' => esc_attr( $client ?: get_the_title() ) ) ); ?></div>
                <?php endif; ?>
                <h1><?php echo $client ?: get_the_title(); ?></h1>
                <?php if ( $rating ) : ?><div class="testimonial-rating"><?php echo $rating; ?>/5</div><?php endif; ?>
                <div class="testimonial-text"><?php echo wp_kses_post( $testimonial_text ?: get_the_content() ); ?></div>
                <?php if ( $related ) : ?><div class="testimonial-related"><?php echo sprintf( esc_html__( 'Related: %s', 'ehba-luxury-academy' ), $related ); ?></div><?php endif; ?>
            </article>
        </div>
    </section>
<?php
endwhile;

get_footer();
?>