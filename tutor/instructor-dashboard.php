<?php
/**
 * Tutor LMS instructor dashboard override
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="ehba-section ehba-instructor-dashboard" aria-label="Instructor Dashboard">
    <div class="ehba-container">
        <header class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Instructor Portal', 'ehba-luxury-academy' ); ?></span>
            <h1 class="title"><?php esc_html_e( 'My Instructor Dashboard', 'ehba-luxury-academy' ); ?></h1>
        </header>
        <?php get_template_part( 'template-parts/dashboard/instructor-dashboard' ); ?>
    </div>
</section>
<?php get_footer(); ?>