<?php
/**
 * Reusable brand pillars section for EHBA content.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $items ) || ! is_array( $items ) ) {
    return;
}
?>
<div class="ehba-brand-pillars">
    <div class="ehba-grid ehba-brand-pillars__grid">
        <?php foreach ( $items as $item ) : ?>
            <?php if ( empty( $item['title'] ) && empty( $item['description'] ) ) continue; ?>
            <article class="ehba-card ehba-brand-pillar">
                <?php if ( ! empty( $item['title'] ) ) : ?>
                    <h3><?php echo esc_html( $item['title'] ); ?></h3>
                <?php endif; ?>
                <?php if ( ! empty( $item['description'] ) ) : ?>
                    <p><?php echo wp_kses_post( $item['description'] ); ?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</div>
