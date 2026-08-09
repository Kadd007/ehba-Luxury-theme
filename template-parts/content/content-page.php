<?php
/**
 * Page content template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="page-<?php the_ID(); ?>" <?php post_class( 'ehba-page-content ehba-card' ); ?>>
	<header class="ehba-page-header">
		<h1><?php the_title(); ?></h1>
	</header>

	<div class="ehba-page-body">
		<?php the_content(); ?>
	</div>
</article>
