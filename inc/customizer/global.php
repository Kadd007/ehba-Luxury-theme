<?php
/**
 * EHBA Global Theme Settings Customizer.
 *
 * Centralized WordPress-native settings for branding, business details,
 * contact/social links, booking funnels, and footer content.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the EHBA Global Settings panel and its sections.
 *
 * @param WP_Customize_Manager $wp_customize WordPress customizer object.
 * @return void
 */
function ehba_global_settings_customize_register( $wp_customize ) {
	if ( ! class_exists( 'WP_Customize_Manager' ) ) {
		return;
	}

	$wp_customize->add_panel(
		'ehba_global_settings_panel',
		array(
			'priority'       => 225,
			'capability'     => 'edit_theme_options',
			'theme_supports' => '',
			'title'          => esc_html__( 'EHBA Global Settings', 'ehba-luxury-academy' ),
			'description'    => esc_html__( 'Central business and brand configuration for the EHBA Luxury Academy theme.', 'ehba-luxury-academy' ),
		)
	);

	$wp_customize->add_section(
		'ehba_branding_settings',
		array(
			'title'       => esc_html__( 'Branding', 'ehba-luxury-academy' ),
			'priority'    => 10,
			'panel'       => 'ehba_global_settings_panel',
			'description' => esc_html__( 'Brand identity settings used across the EHBA theme.', 'ehba-luxury-academy' ),
		)
	);

	$wp_customize->add_section(
		'ehba_business_settings',
		array(
			'title'       => esc_html__( 'Business Details', 'ehba-luxury-academy' ),
			'priority'    => 20,
			'panel'       => 'ehba_global_settings_panel',
			'description' => esc_html__( 'Primary public contact information and business hours.', 'ehba-luxury-academy' ),
		)
	);

	$wp_customize->add_section(
		'ehba_social_settings',
		array(
			'title'       => esc_html__( 'Social Channels', 'ehba-luxury-academy' ),
			'priority'    => 30,
			'panel'       => 'ehba_global_settings_panel',
			'description' => esc_html__( 'Social profile and WhatsApp settings used for contact and sharing.', 'ehba-luxury-academy' ),
		)
	);

	$wp_customize->add_section(
		'ehba_booking_settings',
		array(
			'title'       => esc_html__( 'Booking', 'ehba-luxury-academy' ),
			'priority'    => 40,
			'panel'       => 'ehba_global_settings_panel',
			'description' => esc_html__( 'Booking connection points for salon and client appointment journeys.', 'ehba-luxury-academy' ),
		)
	);

	$wp_customize->add_section(
		'ehba_footer_settings',
		array(
			'title'       => esc_html__( 'Footer', 'ehba-luxury-academy' ),
			'priority'    => 50,
			'panel'       => 'ehba_global_settings_panel',
			'description' => esc_html__( 'Footer brand, policy, copyright, and legal-link configuration.', 'ehba-luxury-academy' ),
		)
	);

	$brand_settings = array(
		'ehba_brand_primary_color' => array(
			'label'    => __( 'Primary Color', 'ehba-luxury-academy' ),
			'default'  => '#8C1D40',
			'sanitize' => 'sanitize_hex_color',
			'control'  => 'color',
			'priority' => 10,
		),
		'ehba_brand_deep_wine' => array(
			'label'    => __( 'Deep Wine Color', 'ehba-luxury-academy' ),
			'default'  => '#5C1028',
			'sanitize' => 'sanitize_hex_color',
			'control'  => 'color',
			'priority' => 20,
		),
		'ehba_brand_rose_gold' => array(
			'label'    => __( 'Rose Gold Color', 'ehba-luxury-academy' ),
			'default'  => '#C79A6D',
			'sanitize' => 'sanitize_hex_color',
			'control'  => 'color',
			'priority' => 30,
		),
		'ehba_brand_onboarding_heading_font' => array(
			'label'    => __( 'Heading Typeface', 'ehba-luxury-academy' ),
			'default'  => 'Playfair Display',
			'sanitize' => 'sanitize_text_field',
			'control'  => 'text',
			'priority' => 40,
		),
		'ehba_brand_body_font' => array(
			'label'    => __( 'Body Typeface', 'ehba-luxury-academy' ),
			'default'  => 'Inter',
			'sanitize' => 'sanitize_text_field',
			'control'  => 'text',
			'priority' => 50,
		),
	);

	foreach ( $brand_settings as $key => $setting ) {
		$wp_customize->add_setting(
			$key,
			array(
				'type'              => 'theme_mod',
				'default'           => $setting['default'],
				'sanitize_callback' => $setting['sanitize'],
			)
		);

		$control_args = array(
			'label'    => $setting['label'],
			'section'  => 'ehba_branding_settings',
			'priority' => $setting['priority'],
		);

		if ( 'color' === $setting['control'] ) {
			$control_args['type'] = 'color';
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, $control_args ) );
		} else {
			$control_args['type'] = 'text';
			$wp_customize->add_control( $key, $control_args );
		}
	}

	$business_settings = array(
		'ehba_business_phone' => array(
			'label' => __( 'Phone Number', 'ehba-luxury-academy' ),
			'sanitize' => 'sanitize_text_field',
			'default' => '',
			'control' => 'text',
			'priority' => 10,
		),
		'ehba_business_email' => array(
			'label' => __( 'Business Email', 'ehba-luxury-academy' ),
			'sanitize' => 'sanitize_email',
			'default' => '',
			'control' => 'email',
			'priority' => 20,
		),
		'ehba_business_address' => array(
			'label' => __( 'Address', 'ehba-luxury-academy' ),
			'sanitize' => 'sanitize_text_field',
			'default' => '',
			'control' => 'text',
			'priority' => 30,
		),
		'ehba_business_hours' => array(
			'label' => __( 'Opening Hours', 'ehba-luxury-academy' ),
			'sanitize' => 'sanitize_textarea_field',
			'default' => '',
			'control' => 'textarea',
			'priority' => 40,
		),
	);

	foreach ( $business_settings as $key => $setting ) {
		$wp_customize->add_setting(
			$key,
			array(
				'type'              => 'theme_mod',
				'default'           => $setting['default'],
				'sanitize_callback' => $setting['sanitize'],
			)
		);

		$control_args = array(
			'label'    => $setting['label'],
			'section'  => 'ehba_business_settings',
			'priority' => $setting['priority'],
		);

		if ( 'textarea' === $setting['control'] ) {
			$control_args['type'] = 'textarea';
		} elseif ( 'email' === $setting['control'] ) {
			$control_args['type'] = 'email';
		} else {
			$control_args['type'] = 'text';
		}

		$wp_customize->add_control( $key, $control_args );
	}

	$wp_customize->add_setting(
		'ehba_social_whatsapp',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ehba_social_whatsapp',
		array(
			'label'    => __( 'WhatsApp Number', 'ehba-luxury-academy' ),
			'section'  => 'ehba_social_settings',
			'type'     => 'text',
			'priority' => 10,
		)
	);

	$wp_customize->add_setting(
		'ehba_booking_amelia_url',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'ehba_booking_amelia_url',
		array(
			'label'    => __( 'Amelia Booking URL', 'ehba-luxury-academy' ),
			'section'  => 'ehba_booking_settings',
			'type'     => 'url',
			'priority' => 10,
		)
	);

	$wp_customize->add_setting(
		'ehba_footer_copyright',
		array(
			'type'              => 'theme_mod',
			'default'           => sprintf( __( 'Copyright © %s EHBA Luxury Academy. All rights reserved.', 'ehba-luxury-academy' ), date_i18n( 'Y' ) ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ehba_footer_copyright',
		array(
			'label'    => __( 'Copyright Text', 'ehba-luxury-academy' ),
			'section'  => 'ehba_footer_settings',
			'type'     => 'text',
			'priority' => 10,
		)
	);

	$footer_links = array(
		'ehba_footer_privacy_url' => __( 'Privacy Policy URL', 'ehba-luxury-academy' ),
		'ehba_footer_terms_url' => __( 'Terms URL', 'ehba-luxury-academy' ),
		'ehba_footer_policy_url' => __( 'Policies URL', 'ehba-luxury-academy' ),
	);

	foreach ( $footer_links as $key => $label ) {
		$wp_customize->add_setting(
			$key,
			array(
				'type'              => 'theme_mod',
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'    => $label,
				'section'  => 'ehba_footer_settings',
				'type'     => 'url',
				'priority' => 20,
			)
		);
	}
}
add_action( 'customize_register', 'ehba_global_settings_customize_register' );

/**
 * Centralized accessor for EHBA global settings.
 *
 * @param string $key Theme mod key.
 * @param mixed  $default Default fallback.
 * @return mixed
 */
function ehba_global_setting( $key, $default = '' ) {
	$key = sanitize_key( $key );
	$value = get_theme_mod( $key, $default );
	if ( null === $value || '' === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Return a brand-safe settings array for templates and integrations.
 *
 * @return array<string, mixed>
 */
function ehba_get_global_settings() {
	return array(
		'brand' => array(
			'primary_color' => get_theme_mod( 'ehba_brand_primary_color', '#8C1D40' ),
			'deep_wine' => get_theme_mod( 'ehba_brand_deep_wine', '#5C1028' ),
			'rose_gold' => get_theme_mod( 'ehba_brand_rose_gold', '#C79A6D' ),
			'heading_font' => get_theme_mod( 'ehba_brand_onboarding_heading_font', 'Playfair Display' ),
			'body_font' => get_theme_mod( 'ehba_brand_body_font', 'Inter' ),
		),
		'business' => array(
			'phone' => get_theme_mod( 'ehba_business_phone', '' ),
			'email' => get_theme_mod( 'ehba_business_email', '' ),
			'address' => get_theme_mod( 'ehba_business_address', '' ),
			'hours' => get_theme_mod( 'ehba_business_hours', '' ),
		),
		'social' => array(
			'facebook' => get_theme_mod( 'ehba_facebook_url', '' ),
			'instagram' => get_theme_mod( 'ehba_instagram_url', '' ),
			'tiktok' => get_theme_mod( 'ehba_tiktok_url', '' ),
			'whatsapp' => get_theme_mod( 'ehba_social_whatsapp', '' ),
		),
		'booking' => array(
			'amelia_url' => get_theme_mod( 'ehba_booking_amelia_url', '' ),
		),
		'footer' => array(
			'copyright' => get_theme_mod( 'ehba_footer_copyright', sprintf( __( 'Copyright © %s EHBA Luxury Academy. All rights reserved.', 'ehba-luxury-academy' ), date_i18n( 'Y' ) ) ),
			'privacy_url' => get_theme_mod( 'ehba_footer_privacy_url', '' ),
			'terms_url' => get_theme_mod( 'ehba_footer_terms_url', '' ),
			'policy_url' => get_theme_mod( 'ehba_footer_policy_url', '' ),
		),
	);
}
