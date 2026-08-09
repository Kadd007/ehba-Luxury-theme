<?php
/**
 * Certificate card component
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

$certificate = isset( $certificate ) ? $certificate : null;
if ( ! $certificate ) {
    return;
}

$title = isset( $certificate->title ) ? $certificate->title : ( isset( $certificate['title'] ) ? $certificate['title'] : __( 'Certificate', 'ehba-luxury-academy' ) );
$link = isset( $certificate->link ) ? $certificate->link : ( isset( $certificate['link'] ) ? $certificate['link'] : '' );
$date = isset( $certificate->date ) ? $certificate->date : ( isset( $certificate['date'] ) ? $certificate['date'] : '' );
?>
<article class="ehba-card ehba-certificate-card">
    <div class="ehba-card-body">
        <h4 class="ehba-certificate-title"><?php echo esc_html( $title ); ?></h4>
        <?php if ( $date ) : ?>
            <p class="ehba-certificate-meta"><?php echo esc_html( $date ); ?></p>
        <?php endif; ?>
        <?php if ( $link ) : ?>
            <a class="ehba-button secondary" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'Download Certificate', 'ehba-luxury-academy' ); ?></a>
        <?php endif; ?>
    </div>
</article>
