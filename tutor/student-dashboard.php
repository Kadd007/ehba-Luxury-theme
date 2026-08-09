<?php
/**
 * Tutor LMS student dashboard override
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="ehba-section ehba-student-dashboard" aria-label="Student Dashboard">
    <div class="ehba-container">
        <header class="ehba-section-header">
            <span class="eyebrow"><?php esc_html_e( 'Student Portal', 'ehba-luxury-academy' ); ?></span>
            <h1 class="title"><?php esc_html_e( 'My Courses', 'ehba-luxury-academy' ); ?></h1>
        </header>
        <?php get_template_part( 'template-parts/dashboard/student-dashboard' ); ?>
    </div>
</section>
<?php get_footer(); ?>