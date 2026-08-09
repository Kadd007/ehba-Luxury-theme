<?php
/**
 * Homepage Customizer settings for EHBA
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

function ehba_customize_register_homepage( $wp_customize ) {
    // Section: Hero
    $wp_customize->add_section( 'ehba_home_hero', array(
        'title' => __( 'Homepage - Hero', 'ehba-luxury-academy' ),
        'priority' => 10,
    ) );

    $wp_customize->add_setting( 'hero_title', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'hero_title', array( 'label' => __( 'Hero Title', 'ehba-luxury-academy' ), 'section' => 'ehba_home_hero' ) );

    $wp_customize->add_setting( 'hero_description', array( 'sanitize_callback' => 'wp_kses_post' ) );
    $wp_customize->add_control( 'hero_description', array( 'label' => __( 'Hero Description', 'ehba-luxury-academy' ), 'section' => 'ehba_home_hero', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'hero_image', array( 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'hero_image', array( 'label' => __( 'Hero Image', 'ehba-luxury-academy' ), 'section' => 'ehba_home_hero' ) ) );

    $wp_customize->add_setting( 'hero_button_text', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'hero_button_text', array( 'label' => __( 'Hero Button Text', 'ehba-luxury-academy' ), 'section' => 'ehba_home_hero' ) );

    $wp_customize->add_setting( 'academy_heading', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'academy_heading', array( 'label' => __( 'Academy Heading', 'ehba-luxury-academy' ), 'section' => 'ehba_home_hero' ) );

    $wp_customize->add_setting( 'academy_subheading', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'academy_subheading', array( 'label' => __( 'Academy Subheading', 'ehba-luxury-academy' ), 'section' => 'ehba_home_hero', 'type' => 'textarea' ) );

    // Section visibility toggles
    $sections = array( 'hero', 'trust_bar', 'about', 'services', 'academy', 'instructors', 'trust_system', 'testimonials', 'gallery', 'shop', 'booking_cta', 'blog', 'contact' );
    foreach ( $sections as $s ) {
        $key = 'ehba_section_' . $s . '_visible';
        $wp_customize->add_setting( $key, array( 'sanitize_callback' => 'absint', 'default' => 1 ) );
        $wp_customize->add_control( $key, array( 'label' => sprintf( __( 'Show %s section', 'ehba-luxury-academy' ), ucwords( str_replace( '_', ' ', $s ) ) ), 'section' => 'ehba_home_hero', 'type' => 'checkbox' ) );
    }

    // About quick fields
    $wp_customize->add_section( 'ehba_home_about', array( 'title' => __( 'Homepage - About', 'ehba-luxury-academy' ), 'priority' => 20 ) );
    $wp_customize->add_setting( 'about_page', array( 'sanitize_callback' => 'absint' ) );
    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'about_page', array( 'label' => __( 'About Page (choose a page to source content)', 'ehba-luxury-academy' ), 'section' => 'ehba_home_about', 'type' => 'dropdown-pages' ) ) );

    // Contact quick fields
    $wp_customize->add_section( 'ehba_home_contact', array( 'title' => __( 'Homepage - Contact', 'ehba-luxury-academy' ), 'priority' => 50 ) );
    $wp_customize->add_setting( 'ehba_contact_phone', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'ehba_contact_phone', array( 'label' => __( 'Phone', 'ehba-luxury-academy' ), 'section' => 'ehba_home_contact' ) );
    $wp_customize->add_setting( 'ehba_contact_email', array( 'sanitize_callback' => 'sanitize_email' ) );
    $wp_customize->add_control( 'ehba_contact_email', array( 'label' => __( 'Email', 'ehba-luxury-academy' ), 'section' => 'ehba_home_contact' ) );
    $wp_customize->add_setting( 'ehba_contact_address', array( 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'ehba_contact_address', array( 'label' => __( 'Address', 'ehba-luxury-academy' ), 'section' => 'ehba_home_contact' ) );

    // Social
    $wp_customize->add_section( 'ehba_social', array( 'title' => __( 'Social links', 'ehba-luxury-academy' ), 'priority' => 60 ) );
    $socials = array( 'facebook','instagram','tiktok','youtube' );
    foreach ( $socials as $s ) {
        $key = 'ehba_social_' . $s;
        $wp_customize->add_setting( $key, array( 'sanitize_callback' => 'esc_url_raw' ) );
        $wp_customize->add_control( $key, array( 'label' => ucfirst( $s ), 'section' => 'ehba_social' ) );
    }
}
add_action( 'customize_register', 'ehba_customize_register_homepage' );

?>