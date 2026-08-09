<?php
defined( 'ABSPATH' ) || exit;

$post_type = ehba_get_dynamic_post_type( 'ehba_service', array( 'services' ) );
$services = get_posts( array( 'post_type' => $post_type, 'posts_per_page' => 6, 'post_status' => 'publish' ) );
?>
<div class="ehba-section ehba-services">
    <div class="ehba-container">
        <h2><?php esc_html_e( 'Our Salon Services', 'ehba-luxury-academy' ); ?></h2>
        <div class="ehba-grid">
            <?php
            if ( $services ) {
                foreach ( $services as $service ) {
                    setup_postdata( $service );
                    get_template_part( 'template-parts/cards/service-card' );
                }
                wp_reset_postdata();
            } else {
                echo '<p>' . esc_html__( 'No services found.', 'ehba-luxury-academy' ) . '</p>';
            }
            ?>
        </div>
    </div>
</div>