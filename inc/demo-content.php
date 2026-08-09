<?php
/**
 * Import-ready EHBA demo content helpers.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the path to the EHBA demo content manifest.
 *
 * @return string
 */
function ehba_get_demo_content_manifest_path() {
	return EHBA_PATH . '/inc/demo-content/demo-content.json';
}

/**
 * Return the EHBA demo content manifest.
 *
 * @return array
 */
function ehba_get_demo_content_manifest() {
	$path = ehba_get_demo_content_manifest_path();
	if ( ! file_exists( $path ) ) {
		return array();
	}

	$contents = file_get_contents( $path );
	if ( empty( $contents ) ) {
		return array();
	}

	$decoded = json_decode( $contents, true );
	if ( ! is_array( $decoded ) ) {
		return array();
	}

	return $decoded;
}

/**
 * Return a lightweight summary of the available demo content set.
 *
 * @return array{items:int,posts:int,taxonomies:int}
 */
function ehba_get_demo_content_summary() {
	$manifest = ehba_get_demo_content_manifest();
	$summary = array(
		'items' => 0,
		'posts' => 0,
		'taxonomies' => 0,
	);

	if ( empty( $manifest ) ) {
		return $summary;
	}

	if ( isset( $manifest['posts'] ) && is_array( $manifest['posts'] ) ) {
		$summary['posts'] = count( $manifest['posts'] );
		$summary['items'] = $summary['posts'];
	}

	if ( isset( $manifest['taxonomies'] ) && is_array( $manifest['taxonomies'] ) ) {
		$summary['taxonomies'] = count( $manifest['taxonomies'] );
	}

	return $summary;
}

/**
 * Return a full asset URL for a demo content asset path.
 *
 * @param string $asset_path Relative or absolute path.
 * @return string
 */
function ehba_get_demo_content_asset_url( $asset_path ) {
	$asset_path = (string) $asset_path;
	if ( '' === $asset_path ) {
		return '';
	}

	if ( 0 === strpos( $asset_path, 'http://' ) || 0 === strpos( $asset_path, 'https://' ) ) {
		return $asset_path;
	}

	if ( 0 === strpos( $asset_path, '/' ) ) {
		return home_url( $asset_path );
	}

	return get_stylesheet_directory_uri() . '/' . ltrim( $asset_path, '/' );
}
