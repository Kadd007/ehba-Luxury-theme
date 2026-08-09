<?php
/**
 * Site header partial
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'ehba-luxury-academy' ); ?></a>
<div id="page">
	<?php
	$has_elementor_header = function_exists( 'elementor_theme_do_location' ) && function_exists( 'elementor_location_exits' ) && elementor_location_exits( 'header', true ) && elementor_theme_do_location( 'header' );
	if ( ! $has_elementor_header ) {
		get_template_part( 'template-parts/header/top-bar' );
		?>
		<header class="ehba-site-header" role="banner">
			<div class="ehba-container">
				<?php get_template_part( 'template-parts/header/site-header' ); ?>
			</div>
		</header>
		<?php get_template_part( 'template-parts/header/mobile-menu' ); ?>
	<?php } ?>

<main id="content" class="ehba-site-main" role="main">
