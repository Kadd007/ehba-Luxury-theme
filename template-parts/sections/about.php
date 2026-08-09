<?php
defined( 'ABSPATH' ) || exit;
?>
<section class="ehba-section ehba-about">
	<div class="ehba-container">
		<h2><?php esc_html_e( 'About Elly\'s Hair & Beauty Academy', 'ehba-luxury-academy' ); ?></h2>
		<p><?php echo wp_kses_post( wpautop( get_theme_mod( 'ehba_about_text', 'Premium hair & beauty training and salon services.' ) ) ); ?></p>
	</div>
</section>