<?php
defined( 'ABSPATH' ) || exit;
$footer_copyright = ehba_global_setting( 'ehba_footer_copyright', sprintf( __( 'Copyright © %s EHBA Luxury Academy. All rights reserved.', 'ehba-luxury-academy' ), date_i18n( 'Y' ) ) );
$privacy_url = ehba_global_setting( 'ehba_footer_privacy_url', '' );
$terms_url = ehba_global_setting( 'ehba_footer_terms_url', '' );
$policy_url = ehba_global_setting( 'ehba_footer_policy_url', '' );
?>
<div class="ehba-footer-bottom">
	<div class="ehba-container">
		<p><?php echo esc_html( $footer_copyright ); ?></p>
		<?php if ( $privacy_url || $terms_url || $policy_url ) : ?>
			<nav class="ehba-footer-policy-links" aria-label="EHBA policy links">
				<ul>
					<?php if ( $privacy_url ) : ?><li><a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy', 'ehba-luxury-academy' ); ?></a></li><?php endif; ?>
					<?php if ( $terms_url ) : ?><li><a href="<?php echo esc_url( $terms_url ); ?>"><?php esc_html_e( 'Terms', 'ehba-luxury-academy' ); ?></a></li><?php endif; ?>
					<?php if ( $policy_url ) : ?><li><a href="<?php echo esc_url( $policy_url ); ?>"><?php esc_html_e( 'Policies', 'ehba-luxury-academy' ); ?></a></li><?php endif; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</div>