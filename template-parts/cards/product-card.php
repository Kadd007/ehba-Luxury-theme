<?php
/**
 * Product/post card used on homepage
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<?php do_action( 'ehba_before_dynamic_card', get_post() ); ?>
<article <?php post_class( 'ehba-card product-card' ); ?> id="post-<?php the_ID(); ?>">
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="ehba-card-media"><?php the_post_thumbnail( 'ehba-card' ); ?></div>
    <?php endif; ?>
    <div class="ehba-card-body">
        <h3><?php the_title(); ?></h3>
        <?php if ( 'product' === get_post_type() && function_exists( 'wc_get_product' ) ) : ?>
            <?php $product = wc_get_product( get_the_ID() ); if ( $product ) : ?>
                <div class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
                <?php echo do_shortcode( '[add_to_cart id="' . esc_attr( get_the_ID() ) . '"]' ); ?>
            <?php endif; ?>
        <?php else : ?>
            <div class="excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18 ) ); ?></div>
            <a href="<?php the_permalink(); ?>" class="ehba-button"><?php esc_html_e( 'Read more', 'ehba-luxury-academy' ); ?></a>
        <?php endif; ?>
    </div>
</article>
<?php do_action( 'ehba_after_dynamic_card', get_post() ); ?>