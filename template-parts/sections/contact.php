<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="ehba-section ehba-contact">
	<div class="ehba-container">
		<h2><?php esc_html_e( 'Contact', 'ehba-luxury-academy' ); ?></h2>
		<p><?php echo wp_kses_post( wpautop( get_theme_mod( 'ehba_contact_text', 'Contact us to book courses or salon appointments.' ) ) ); ?></p>
		<?php echo ehba_render_form_by_context( 'contact' ); ?>
	</div>
</div>