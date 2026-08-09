<?php
/**
 * Product content within loops
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}
?>
<li <?php wc_product_class( 'ehba-card product-card ehba-product-card', $product ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a class="ehba-product-card-media" href="<?php echo esc_url( get_permalink() ); ?>">
            <?php echo wp_kses_post( $product->get_image( 'ehba-card' ) ); ?>
        </a>
    <?php endif; ?>

    <div class="ehba-product-card-body">
        <?php
        $category_list = wc_get_product_category_list( $product->get_id(), ', ', '<div class="ehba-product-card-cats">', '</div>' );
        if ( $category_list ) {
            echo wp_kses_post( $category_list );
        }
        ?>

        <h2 class="ehba-product-card-title">
            <a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo wp_kses_post( get_the_title() ); ?></a>
        </h2>

        <?php if ( $product->get_average_rating() ) : ?>
            <div class="ehba-product-rating">
                <?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
            </div>
        <?php endif; ?>

        <div class="ehba-product-card-copy">
            <?php echo wp_kses_post( wp_trim_words( $product->get_short_description() ? $product->get_short_description() : get_the_excerpt(), 18, '...' ) ); ?>
        </div>

        <div class="ehba-product-card-meta">
            <span class="ehba-product-card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
            <?php woocommerce_template_loop_add_to_cart(); ?>
        </div>
    </div>
</li>
