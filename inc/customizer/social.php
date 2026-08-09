<?php
/**
 * EHBA Social Media Customizer Settings
 * 
 * Provides theme customizer controls for social media configuration,
 * social sharing settings, and social proof components.
 * 
 * @package ehba-luxury-academy
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add social media sections and settings to customizer
 * 
 * @param WP_Customize_Manager $wp_customize Customizer manager instance
 */
function ehba_social_customize_register( $wp_customize ) {
	// Social Media Section
	$wp_customize->add_section(
		'ehba_social_media',
		array(
			'title'       => esc_html__( 'EHBA Social Media', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Configure social media accounts and sharing options.', 'ehba-luxury-academy' ),
			'priority'    => 210,
		)
	);
	
	// Instagram URL
	$wp_customize->add_setting(
		'ehba_instagram_url',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	
	$wp_customize->add_control(
		'ehba_instagram_url',
		array(
			'label'       => esc_html__( 'Instagram URL', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'e.g., https://instagram.com/ellyshairdiary', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_media',
			'type'        => 'url',
			'priority'    => 10,
		)
	);
	
	// Facebook URL
	$wp_customize->add_setting(
		'ehba_facebook_url',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	
	$wp_customize->add_control(
		'ehba_facebook_url',
		array(
			'label'       => esc_html__( 'Facebook URL', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_media',
			'type'        => 'url',
			'priority'    => 20,
		)
	);
	
	// TikTok URL
	$wp_customize->add_setting(
		'ehba_tiktok_url',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	
	$wp_customize->add_control(
		'ehba_tiktok_url',
		array(
			'label'       => esc_html__( 'TikTok URL', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_media',
			'type'        => 'url',
			'priority'    => 30,
		)
	);
	
	// Pinterest URL
	$wp_customize->add_setting(
		'ehba_pinterest_url',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	
	$wp_customize->add_control(
		'ehba_pinterest_url',
		array(
			'label'       => esc_html__( 'Pinterest URL', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_media',
			'type'        => 'url',
			'priority'    => 40,
		)
	);
	
	// YouTube URL
	$wp_customize->add_setting(
		'ehba_youtube_url',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	
	$wp_customize->add_control(
		'ehba_youtube_url',
		array(
			'label'       => esc_html__( 'YouTube URL', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_media',
			'type'        => 'url',
			'priority'    => 50,
		)
	);
	
	// Twitter Handle
	$wp_customize->add_setting(
		'ehba_twitter_handle',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	
	$wp_customize->add_control(
		'ehba_twitter_handle',
		array(
			'label'       => esc_html__( 'Twitter Handle', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Without the @ symbol', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_media',
			'type'        => 'text',
			'priority'    => 60,
		)
	);
	
	// Social Share Image
	$wp_customize->add_setting(
		'ehba_social_image',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'ehba_social_image',
			array(
				'label'       => esc_html__( 'Default Social Share Image', 'ehba-luxury-academy' ),
				'description' => esc_html__( 'Used for Open Graph when post has no featured image (1200x630px recommended)', 'ehba-luxury-academy' ),
				'section'     => 'ehba_social_media',
				'priority'    => 70,
			)
		)
	);
	
	// Social Sharing Section
	$wp_customize->add_section(
		'ehba_social_sharing',
		array(
			'title'       => esc_html__( 'Social Sharing Options', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Configure where social share buttons appear.', 'ehba-luxury-academy' ),
			'priority'    => 211,
		)
	);
	
	// Share buttons on posts
	$wp_customize->add_setting(
		'ehba_share_buttons_post',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_share_buttons_post',
		array(
			'label'       => esc_html__( 'Show on Blog Posts', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_sharing',
			'type'        => 'checkbox',
			'priority'    => 10,
		)
	);
	
	// Share buttons on services
	$wp_customize->add_setting(
		'ehba_share_buttons_ehba_service',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_share_buttons_ehba_service',
		array(
			'label'       => esc_html__( 'Show on Salon Services', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_sharing',
			'type'        => 'checkbox',
			'priority'    => 20,
		)
	);
	
	// Share buttons on courses
	$wp_customize->add_setting(
		'ehba_share_buttons_tutor_course',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_share_buttons_tutor_course',
		array(
			'label'       => esc_html__( 'Show on Academy Courses', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_sharing',
			'type'        => 'checkbox',
			'priority'    => 30,
		)
	);
	
	// Share buttons on products
	$wp_customize->add_setting(
		'ehba_share_buttons_product',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_share_buttons_product',
		array(
			'label'       => esc_html__( 'Show on Shop Products', 'ehba-luxury-academy' ),
			'section'     => 'ehba_social_sharing',
			'type'        => 'checkbox',
			'priority'    => 40,
		)
	);
	
	// Instagram Sections
	$wp_customize->add_section(
		'ehba_instagram_sections',
		array(
			'title'       => esc_html__( 'Instagram-Focused Sections', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Enable content sections optimized for Instagram discovery and sharing.', 'ehba-luxury-academy' ),
			'priority'    => 212,
		)
	);
	
	// Transformations section
	$wp_customize->add_setting(
		'ehba_show_transformations',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_show_transformations',
		array(
			'label'       => esc_html__( 'Show Transformations Section', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Before & after salon results gallery', 'ehba-luxury-academy' ),
			'section'     => 'ehba_instagram_sections',
			'type'        => 'checkbox',
			'priority'    => 10,
		)
	);
	
	// Student work section
	$wp_customize->add_setting(
		'ehba_show_student_work',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_show_student_work',
		array(
			'label'       => esc_html__( 'Show Student Work Section', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Showcase of student achievements and portfolio', 'ehba-luxury-academy' ),
			'section'     => 'ehba_instagram_sections',
			'type'        => 'checkbox',
			'priority'    => 20,
		)
	);
	
	// Salon results section
	$wp_customize->add_setting(
		'ehba_show_salon_results',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_show_salon_results',
		array(
			'label'       => esc_html__( 'Show Salon Results Section', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Gallery of best salon work and client satisfaction', 'ehba-luxury-academy' ),
			'section'     => 'ehba_instagram_sections',
			'type'        => 'checkbox',
			'priority'    => 30,
		)
	);
}
add_action( 'customize_register', 'ehba_social_customize_register' );
