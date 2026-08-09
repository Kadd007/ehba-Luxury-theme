<?php
/**
 * Customizer bootstrap for EHBA
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( file_exists( __DIR__ . '/customizer/global.php' ) ) {
    require_once __DIR__ . '/customizer/global.php';
}

if ( file_exists( __DIR__ . '/customizer/homepage.php' ) ) {
    require_once __DIR__ . '/customizer/homepage.php';
}

if ( file_exists( __DIR__ . '/customizer/analytics.php' ) ) {
    require_once __DIR__ . '/customizer/analytics.php';
}

if ( file_exists( __DIR__ . '/customizer/social.php' ) ) {
    require_once __DIR__ . '/customizer/social.php';
}

?>