<?php
/**
 * Team/Instructor card
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<?php do_action( 'ehba_before_dynamic_card', get_post() ); ?>
<article <?php post_class( 'ehba-card team-card' ); ?> id="post-<?php the_ID(); ?>">
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="ehba-card-media"><?php the_post_thumbnail( 'ehba-card' ); ?></div>
    <?php endif; ?>
    <div class="ehba-card-body">
        <h3 class="team-name"><?php the_title(); ?></h3>
        <div class="team-role"><?php echo esc_html( get_post_meta( get_the_ID(), 'instructor_position', true ) ); ?></div>
        <?php $experience = get_post_meta( get_the_ID(), 'years_experience', true ); if ( $experience ) : ?>
            <div class="team-meta"><?php echo esc_html( sprintf( __( '%s years experience', 'ehba-luxury-academy' ), $experience ) ); ?></div>
        <?php endif; ?>
        <?php $certifications = get_post_meta( get_the_ID(), 'certifications', true ); if ( $certifications ) : ?>
            <div class="team-certifications"><?php echo esc_html( $certifications ); ?></div>
        <?php endif; ?>
        <div class="team-excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 18 ) ); ?></div>
        <?php $fb = get_post_meta( get_the_ID(), 'instagram_url', true ); if ( $fb ) : ?>
            <a class="ehba-social" href="<?php echo esc_url( $fb ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Instagram', 'ehba-luxury-academy' ); ?></a>
        <?php endif; ?>
    </div>
</article>
<?php do_action( 'ehba_after_dynamic_card', get_post() ); ?>