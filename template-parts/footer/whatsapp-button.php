<?php
/**
 * Floating WhatsApp button for EHBA
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

$whatsapp_url = get_query_var( 'ehba_whatsapp_button_url', '' );
$whatsapp_message = get_query_var( 'ehba_whatsapp_button_message', '' );
$whatsapp_context = get_query_var( 'ehba_whatsapp_button_context', '' );

if ( empty( $whatsapp_url ) ) {
    return;
}
?>
<div class="ehba-whatsapp-float" data-ehba-whatsapp-context="<?php echo esc_attr( $whatsapp_context ); ?>" data-ehba-whatsapp-message="<?php echo esc_attr( $whatsapp_message ); ?>">
    <a class="ehba-whatsapp-float__link" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat with EHBA on WhatsApp', 'ehba-luxury-academy' ); ?>">
        <span class="ehba-whatsapp-float__icon" aria-hidden="true">💬</span>
        <span class="ehba-whatsapp-float__label"><?php esc_html_e( 'WhatsApp', 'ehba-luxury-academy' ); ?></span>
    </a>
</div>
