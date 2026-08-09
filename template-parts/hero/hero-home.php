<?php
defined( 'ABSPATH' ) || exit;
?>
<section class="ehba-section ehba-hero ehba-hero-home" aria-label="Hero">
	<div class="ehba-container">
		<div class="ehba-grid">
			<div class="ehba-col-6">
				<h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
				<p class="ehba-lead"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
				<a class="ehba-button" href="<?php echo esc_url( site_url( '/courses' ) ); ?>"><?php esc_html_e( 'Explore Courses', 'ehba-luxury-academy' ); ?></a>
			</div>
			<div class="ehba-col-6">
				<?php echo ehba_get_image( EHBA_URI . '/assets/images/hero-home.jpg', 'full', array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
			</div>
		</div>
	</div>
</section>