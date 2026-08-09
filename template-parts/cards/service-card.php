<?php
defined( 'ABSPATH' ) || exit;
?>
<?php do_action( 'ehba_before_dynamic_card', get_post() ); ?>
<article <?php post_class( 'ehba-card service-card' ); ?> id="post-<?php the_ID(); ?>">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="service-image"><?php the_post_thumbnail( 'ehba-service' ); ?></div>
	<?php endif; ?>
	<div class="ehba-card-body">
		<h3 class="service-title"><?php the_title(); ?></h3>
		<div class="service-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_content(), 20 ) ); ?></div>
		<?php $price = esc_html( get_post_meta( get_the_ID(), 'service_price', true ) ); if ( $price ) : ?>
			<div class="service-price"><?php echo $price; ?></div>
		<?php endif; ?>
		<?php echo ehba_booking_button( array(
			'text'            => esc_html__( 'Book This Service', 'ehba-luxury-academy' ),
			'ehba_service_id' => get_the_ID(),
			'fallback_url'    => get_post_meta( get_the_ID(), 'service_booking_link', true ) ?: ehba_get_amelia_booking_page_url(),
			'class'           => 'primary',
		) ); ?>
	</div>
</article>
<?php do_action( 'ehba_after_dynamic_card', get_post() ); ?>