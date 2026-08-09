<?php
/**
 * Single template for EHBA Instructor
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) : the_post();
    $position = esc_html( get_post_meta( get_the_ID(), 'instructor_position', true ) );
    $years = esc_html( get_post_meta( get_the_ID(), 'years_experience', true ) );
    $certs = wp_kses_post( get_post_meta( get_the_ID(), 'certifications', true ) );
    $instagram = esc_url( get_post_meta( get_the_ID(), 'instagram_url', true ) );
    $facebook = esc_url( get_post_meta( get_the_ID(), 'facebook_url', true ) );
    $linkedin = esc_url( get_post_meta( get_the_ID(), 'linkedin_url', true ) );
    ?>
    <section class="ehba-section ehba-instructor-single">
        <div class="ehba-container">
            <div class="ehba-grid">
                <div class="ehba-col-4">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="instructor-photo"><?php the_post_thumbnail( 'ehba-card' ); ?></div>
                    <?php endif; ?>
                </div>
                <div class="ehba-col-8">
                    <div class="instructor-content">
                        <h1><?php the_title(); ?></h1>
                        <?php if ( $position ) : ?><div class="instructor-position"><?php echo $position; ?></div><?php endif; ?>
                        <?php if ( $years ) : ?><div class="instructor-years"><?php echo esc_html( $years ); ?> <?php esc_html_e( 'years experience', 'ehba-luxury-academy' ); ?></div><?php endif; ?>
                        <div class="instructor-bio"><?php the_content(); ?></div>
                        <?php if ( $certs ) : ?><div class="instructor-certs"><?php echo $certs; ?></div><?php endif; ?>
                        <div class="instructor-socials">
                            <?php if ( $instagram ) : ?><a href="<?php echo $instagram; ?>" target="_blank" rel="noopener noreferrer">Instagram</a><?php endif; ?>
                            <?php if ( $facebook ) : ?><a href="<?php echo $facebook; ?>" target="_blank" rel="noopener noreferrer">Facebook</a><?php endif; ?>
                            <?php if ( $linkedin ) : ?><a href="<?php echo $linkedin; ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
endwhile;

get_footer();
?>