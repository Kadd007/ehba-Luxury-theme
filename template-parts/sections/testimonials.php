<?php
defined( 'ABSPATH' ) || exit;

$post_type = ehba_get_dynamic_post_type( 'ehba_testimonial', array( 'testimonials' ) );
$testimonials = get_posts( array( 'post_type' => $post_type, 'posts_per_page' => 6, 'post_status' => 'publish' ) );
?>
<div class="ehba-section ehba-testimonials">
    <div class="ehba-container">
        <h2><?php esc_html_e( 'Testimonials', 'ehba-luxury-academy' ); ?></h2>
        <div class="ehba-cards-grid ehba-testimonials-grid">
            <?php
            if ( $testimonials ) {
                foreach ( $testimonials as $post ) {
                    setup_postdata( $post );
                    get_template_part( 'template-parts/cards/testimonial-card' );
                }
                wp_reset_postdata();
            } else {
                echo '<p>' . esc_html__( 'No testimonials yet.', 'ehba-luxury-academy' ) . '</p>';
            }
            ?>
        </div>
    </div>
</div>