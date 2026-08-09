<?php
defined( 'ABSPATH' ) || exit;

$post_type = ehba_get_dynamic_post_type( 'ehba_gallery', array( 'gallery' ) );
$images = get_posts( array( 'post_type' => $post_type, 'posts_per_page' => 9, 'post_status' => 'publish' ) );
?>
<div class="ehba-section ehba-gallery">
    <div class="ehba-container">
        <h2><?php esc_html_e( 'Gallery', 'ehba-luxury-academy' ); ?></h2>
        <div class="ehba-grid ehba-gallery-grid">
            <?php
            if ( $images ) {
                foreach ( $images as $post ) {
                    setup_postdata( $post );
                    get_template_part( 'template-parts/cards/gallery-card' );
                }
                wp_reset_postdata();
            } else {
                echo '<p>' . esc_html__( 'No gallery items.', 'ehba-luxury-academy' ) . '</p>';
            }
            ?>
        </div>
    </div>
</div>