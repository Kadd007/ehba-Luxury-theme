<?php
/**
 * Gallery card for EHBA dynamic content
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<?php do_action( 'ehba_before_dynamic_card', get_post() ); ?>
<article <?php post_class( 'ehba-card ehba-gallery-card' ); ?> id="post-<?php the_ID(); ?>">
    <?php $image_id = ehba_get_dynamic_featured_image_id( get_the_ID() ); ?>
    <?php if ( $image_id ) : ?>
        <div class="ehba-card-media">
            <?php echo wp_get_attachment_image( $image_id, 'ehba-gallery', false, array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
        </div>
    <?php endif; ?>
    <div class="ehba-card-body">
        <h3><?php the_title(); ?></h3>
        <?php $categories = get_the_terms( get_the_ID(), 'gallery_category' ); ?>
        <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
            <div class="ehba-card-meta">
                <span class="ehba-badge"><?php echo esc_html( $categories[0]->name ); ?></span>
            </div>
        <?php endif; ?>
        <?php $description = ehba_get_dynamic_meta_value( get_the_ID(), array( 'gallery_description', 'service_short_description' ), '' ); ?>
        <?php if ( $description ) : ?>
            <div class="ehba-card-copy"><?php echo wp_kses_post( wp_trim_words( wp_strip_all_tags( $description ), 18 ) ); ?></div>
        <?php else : ?>
            <div class="ehba-card-copy"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18 ) ); ?></div>
        <?php endif; ?>
    </div>
</article>
<?php do_action( 'ehba_after_dynamic_card', get_post() ); ?>
