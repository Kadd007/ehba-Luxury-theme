<?php
/**
 * Search form template
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
?>
<form role="search" method="get" class="ehba-form ehba-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="ehba-search-field"><?php esc_html_e( 'Search EHBA', 'ehba-luxury-academy' ); ?></label>
	<div class="ehba-form-grid">
		<input id="ehba-search-field" class="ehba-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search beauty tips, courses, products, and more...', 'ehba-luxury-academy' ); ?>" />
		<button type="submit" class="ehba-button primary"><?php esc_html_e( 'Search', 'ehba-luxury-academy' ); ?></button>
	</div>
</form>
