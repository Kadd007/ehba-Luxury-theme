<?php
/**
 * Site footer partial
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<?php
$has_elementor_footer = function_exists( 'elementor_theme_do_location' ) && function_exists( 'elementor_location_exits' ) && elementor_location_exits( 'footer', true ) && elementor_theme_do_location( 'footer' );
if ( ! $has_elementor_footer ) {
	?>
	<footer class="ehba-site-footer">
		<div class="ehba-container">
			<?php get_template_part( 'template-parts/footer/footer-main' ); ?>
		</div>
	</footer>
	<?php get_template_part( 'template-parts/footer/footer-bottom' ); ?>
<?php } ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
