<?php
/**
 * Email marketing utilities and template builders for EHBA.
 *
 * Provides email template generation, component rendering, and FluentCRM integration
 * for campaigns across salon, academy, shop, and newsletter channels.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the base email styling for EHBA branded emails.
 *
 * @return string CSS styles for email templates.
 */
function ehba_get_email_base_styles() {
	return <<<CSS
<style>
	body {
		font-family: 'Inter', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
		background-color: #FCFAF8;
		color: #222222;
		line-height: 1.6;
	}
	.ehba-email-wrapper {
		max-width: 600px;
		margin: 0 auto;
		background-color: #FFFFFF;
		border: 1px solid #E8DDD7;
	}
	.ehba-email-header {
		background: linear-gradient(135deg, #8C1D40 0%, #5C1028 100%);
		padding: 40px 30px;
		text-align: center;
		border-bottom: 4px solid #C79A6D;
	}
	.ehba-email-header h1 {
		color: #FCFAF8;
		font-size: 28px;
		font-weight: 700;
		margin: 0 0 10px 0;
		font-family: 'Playfair Display', serif;
	}
	.ehba-email-header p {
		color: #F6E8EC;
		font-size: 14px;
		margin: 0;
	}
	.ehba-email-body {
		padding: 40px 30px;
	}
	.ehba-email-footer {
		background-color: #F6E8EC;
		padding: 30px;
		text-align: center;
		border-top: 1px solid #E8DDD7;
		font-size: 12px;
		color: #5C1028;
	}
	.ehba-email-footer a {
		color: #8C1D40;
		text-decoration: none;
	}
	.ehba-email-button {
		display: inline-block;
		background-color: #8C1D40;
		color: #FCFAF8 !important;
		padding: 14px 32px;
		text-decoration: none;
		border-radius: 4px;
		font-weight: 600;
		font-size: 14px;
		margin: 20px 0;
	}
	.ehba-email-button:hover {
		background-color: #5C1028;
	}
	.ehba-email-section {
		margin-bottom: 30px;
		padding-bottom: 20px;
		border-bottom: 1px solid #E8DDD7;
	}
	.ehba-email-section:last-child {
		margin-bottom: 0;
		padding-bottom: 0;
		border-bottom: none;
	}
	.ehba-email-section h2 {
		color: #8C1D40;
		font-size: 20px;
		font-weight: 700;
		margin: 0 0 15px 0;
		font-family: 'Playfair Display', serif;
	}
	.ehba-email-section h3 {
		color: #222222;
		font-size: 16px;
		font-weight: 600;
		margin: 15px 0 8px 0;
	}
	.ehba-email-section p {
		margin: 0 0 12px 0;
		font-size: 14px;
		color: #222222;
	}
	.ehba-email-accent-box {
		background-color: #F6E8EC;
		border-left: 4px solid #C79A6D;
		padding: 15px 20px;
		margin: 20px 0;
		border-radius: 4px;
	}
	.ehba-email-accent-box p {
		margin: 0;
		color: #5C1028;
		font-size: 14px;
	}
	.ehba-email-grid {
		display: table;
		width: 100%;
		border-collapse: collapse;
	}
	.ehba-email-grid-col {
		display: table-cell;
		padding: 15px;
		vertical-align: top;
		border: 1px solid #E8DDD7;
	}
	.ehba-email-grid-col h4 {
		color: #8C1D40;
		font-weight: 600;
		margin: 0 0 10px 0;
		font-size: 13px;
	}
	.ehba-email-divider {
		border: none;
		border-top: 2px solid #C79A6D;
		margin: 25px 0;
	}
	@media (max-width: 600px) {
		.ehba-email-wrapper {
			width: 100% !important;
		}
		.ehba-email-header {
			padding: 30px 20px;
		}
		.ehba-email-header h1 {
			font-size: 22px;
		}
		.ehba-email-body {
			padding: 30px 20px;
		}
		.ehba-email-footer {
			padding: 20px;
			font-size: 11px;
		}
		.ehba-email-grid-col {
			display: block;
			padding: 12px;
		}
	}
</style>
CSS;
}

/**
 * Build EHBA email header component.
 *
 * @param string $title Header title.
 * @param string $subtitle Optional subtitle/tagline.
 * @return string HTML email header.
 */
function ehba_email_header( $title = 'EHBA', $subtitle = '' ) {
	$title = esc_html( $title );
	$subtitle = $subtitle ? '<p>' . esc_html( $subtitle ) . '</p>' : '';

	return <<<HTML
<div class="ehba-email-header">
	<h1>{$title}</h1>
	{$subtitle}
</div>
HTML;
}

/**
 * Build EHBA email footer component.
 *
 * @param array $args {
 *     Footer configuration.
 *     @type string $business_name Business name or tagline.
 *     @type string $phone Contact phone.
 *     @type string $email Contact email.
 *     @type string $website Website URL.
 *     @type string $address Physical address.
 *     @type array  $social_links Social media links (platform => url).
 * }
 * @return string HTML email footer.
 */
function ehba_email_footer( $args = array() ) {
	$defaults = array(
		'business_name' => get_bloginfo( 'name' ),
		'phone'         => ehba_get_theme_option( 'ehba_contact_phone', '' ),
		'email'         => get_option( 'admin_email' ),
		'website'       => esc_url( home_url() ),
		'address'       => ehba_get_theme_option( 'ehba_address', '' ),
		'social_links'  => array(),
	);
	$args = wp_parse_args( $args, $defaults );

	$contact_html = '';
	if ( $args['phone'] ) {
		$contact_html .= '<p><strong>Phone:</strong> ' . esc_html( $args['phone'] ) . '</p>';
	}
	if ( $args['email'] ) {
		$contact_html .= '<p><strong>Email:</strong> <a href="mailto:' . esc_attr( $args['email'] ) . '">' . esc_html( $args['email'] ) . '</a></p>';
	}
	if ( $args['address'] ) {
		$contact_html .= '<p><strong>Address:</strong> ' . esc_html( $args['address'] ) . '</p>';
	}

	$social_html = '';
	if ( ! empty( $args['social_links'] ) ) {
		$social_html = '<p style="margin-top: 15px;">';
		foreach ( $args['social_links'] as $platform => $url ) {
			$platform = esc_attr( $platform );
			$url = esc_url( $url );
			$platform_label = ucfirst( sanitize_text_field( $platform ) );
			$social_html .= '<a href="' . $url . '" style="margin-right: 15px; color: #8C1D40; text-decoration: none; font-weight: 600;">' . $platform_label . '</a>';
		}
		$social_html .= '</p>';
	}

	$unsubscribe_text = __(
		'<p style="margin-top: 20px; font-size: 11px; color: #999999;">This email was sent to you because you subscribed to EHBA. <a href="{unsubscribe_link}" style="color: #8C1D40;">Unsubscribe here</a>.</p>',
		'ehba-luxury-academy'
	);

	return <<<HTML
<div class="ehba-email-footer">
	<p style="font-weight: 600; margin-bottom: 15px;">{$args['business_name']}</p>
	{$contact_html}
	{$social_html}
	{$unsubscribe_text}
</div>
HTML;
}

/**
 * Build an EHBA email button.
 *
 * @param string $url Button URL.
 * @param string $text Button text.
 * @param string $style Optional style class.
 * @return string HTML button.
 */
function ehba_email_button( $url = '', $text = '', $style = '' ) {
	$url = esc_url( $url );
	$text = esc_html( $text );
	$style = sanitize_html_class( $style );

	return '<a href="' . $url . '" class="ehba-email-button ' . $style . '">' . $text . '</a>';
}

/**
 * Build an EHBA email accent box (highlighted message).
 *
 * @param string $message Message content.
 * @return string HTML accent box.
 */
function ehba_email_accent_box( $message = '' ) {
	$message = wp_kses_post( $message );
	return '<div class="ehba-email-accent-box"><p>' . $message . '</p></div>';
}

/**
 * Build EHBA newsletter template base.
 *
 * @param array $args {
 *     Newsletter configuration.
 *     @type string $title Newsletter title.
 *     @type string $subtitle Newsletter subtitle/tagline.
 *     @type string $intro Introductory message.
 *     @type array  $sections Newsletter sections (each with title, description, items).
 *     @type string $footer_text Footer contact/social info.
 *     @type array  $footer_args Footer args (see ehba_email_footer).
 * }
 * @return string Complete HTML email template.
 */
function ehba_email_newsletter_template( $args = array() ) {
	$defaults = array(
		'title'       => __( 'EHBA Newsletter', 'ehba-luxury-academy' ),
		'subtitle'    => __( 'Beauty, Expertise & Luxury', 'ehba-luxury-academy' ),
		'intro'       => '',
		'sections'    => array(),
		'footer_args' => array(),
	);
	$args = wp_parse_args( $args, $defaults );

	$header = ehba_email_header( $args['title'], $args['subtitle'] );

	$body_content = '';
	if ( ! empty( $args['intro'] ) ) {
		$body_content .= '<p>' . wp_kses_post( $args['intro'] ) . '</p>';
		$body_content .= '<hr class="ehba-email-divider" />';
	}

	if ( ! empty( $args['sections'] ) ) {
		foreach ( $args['sections'] as $section ) {
			$section_title = isset( $section['title'] ) ? esc_html( $section['title'] ) : '';
			$section_description = isset( $section['description'] ) ? wp_kses_post( $section['description'] ) : '';
			$section_items = isset( $section['items'] ) ? (array) $section['items'] : array();

			$body_content .= '<div class="ehba-email-section">';
			if ( $section_title ) {
				$body_content .= '<h2>' . $section_title . '</h2>';
			}
			if ( $section_description ) {
				$body_content .= '<p>' . $section_description . '</p>';
			}

			foreach ( $section_items as $item ) {
				if ( is_array( $item ) ) {
					$item_title = isset( $item['title'] ) ? esc_html( $item['title'] ) : '';
					$item_text = isset( $item['text'] ) ? wp_kses_post( $item['text'] ) : '';
					$item_url = isset( $item['url'] ) ? esc_url( $item['url'] ) : '';
					$item_cta = isset( $item['cta'] ) ? esc_html( $item['cta'] ) : __( 'Learn More', 'ehba-luxury-academy' );

					$body_content .= '<div style="margin-bottom: 20px;">';
					if ( $item_title ) {
						$body_content .= '<h3>' . $item_title . '</h3>';
					}
					if ( $item_text ) {
						$body_content .= '<p>' . $item_text . '</p>';
					}
					if ( $item_url ) {
						$body_content .= ehba_email_button( $item_url, $item_cta );
					}
					$body_content .= '</div>';
				}
			}

			$body_content .= '</div>';
		}
	}

	$footer = ehba_email_footer( $args['footer_args'] );

	return <<<HTML
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	{$GLOBALS['ehba_email_styles']}
</head>
<body>
	<div class="ehba-email-wrapper">
		{$header}
		<div class="ehba-email-body">
			{$body_content}
		</div>
		{$footer}
	</div>
</body>
</html>
HTML;
}

/**
 * Build EHBA salon campaign email template.
 *
 * Salon campaigns focus on treatments, offers, and booking CTAs.
 *
 * @param array $args {
 *     Salon campaign configuration.
 *     @type string $title Campaign title.
 *     @type string $subtitle Campaign tagline.
 *     @type string $hero_text Hero message.
 *     @type array  $treatments Featured treatments (each: title, description, duration, price, url, cta_text).
 *     @type string $offer Special offer message.
 *     @type string $offer_cta Offer CTA text.
 *     @type string $booking_url Amelia booking URL or page.
 *     @type array  $footer_args Footer args.
 * }
 * @return string Complete HTML email template.
 */
function ehba_email_salon_campaign_template( $args = array() ) {
	$defaults = array(
		'title'       => __( 'Salon Treatments', 'ehba-luxury-academy' ),
		'subtitle'    => __( 'Luxury Care & Expert Consultation', 'ehba-luxury-academy' ),
		'hero_text'   => __( 'Discover our signature treatments designed for your wellbeing and beauty.', 'ehba-luxury-academy' ),
		'treatments'  => array(),
		'offer'       => '',
		'offer_cta'   => __( 'Book Now', 'ehba-luxury-academy' ),
		'booking_url' => '',
		'footer_args' => array(),
	);
	$args = wp_parse_args( $args, $defaults );

	$header = ehba_email_header( $args['title'], $args['subtitle'] );

	$body_content = '<p><strong>' . wp_kses_post( $args['hero_text'] ) . '</strong></p>';
	$body_content .= '<hr class="ehba-email-divider" />';

	if ( ! empty( $args['treatments'] ) ) {
		$body_content .= '<div class="ehba-email-section"><h2>' . __( 'Featured Treatments', 'ehba-luxury-academy' ) . '</h2>';
		foreach ( $args['treatments'] as $treatment ) {
			$treatment_title = isset( $treatment['title'] ) ? esc_html( $treatment['title'] ) : '';
			$treatment_description = isset( $treatment['description'] ) ? wp_kses_post( $treatment['description'] ) : '';
			$treatment_duration = isset( $treatment['duration'] ) ? esc_html( $treatment['duration'] ) : '';
			$treatment_price = isset( $treatment['price'] ) ? esc_html( $treatment['price'] ) : '';
			$treatment_url = isset( $treatment['url'] ) ? esc_url( $treatment['url'] ) : '';
			$treatment_cta = isset( $treatment['cta'] ) ? esc_html( $treatment['cta'] ) : __( 'Learn More', 'ehba-luxury-academy' );

			$body_content .= '<div style="background-color: #F6E8EC; padding: 15px; margin-bottom: 15px; border-radius: 4px;">';
			$body_content .= '<h3>' . $treatment_title . '</h3>';
			if ( $treatment_description ) {
				$body_content .= '<p>' . $treatment_description . '</p>';
			}
			$meta = array();
			if ( $treatment_duration ) {
				$meta[] = '<strong>Duration:</strong> ' . $treatment_duration;
			}
			if ( $treatment_price ) {
				$meta[] = '<strong>Price:</strong> ' . $treatment_price;
			}
			if ( ! empty( $meta ) ) {
				$body_content .= '<p style="font-size: 12px; margin: 8px 0;">' . implode( ' | ', $meta ) . '</p>';
			}
			if ( $treatment_url ) {
				$body_content .= ehba_email_button( $treatment_url, $treatment_cta );
			}
			$body_content .= '</div>';
		}
		$body_content .= '</div>';
	}

	if ( ! empty( $args['offer'] ) ) {
		$body_content .= ehba_email_accent_box( $args['offer'] );
		if ( ! empty( $args['booking_url'] ) ) {
			$body_content .= ehba_email_button( $args['booking_url'], $args['offer_cta'] );
		}
	}

	$footer = ehba_email_footer( $args['footer_args'] );

	return <<<HTML
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	{$GLOBALS['ehba_email_styles']}
</head>
<body>
	<div class="ehba-email-wrapper">
		{$header}
		<div class="ehba-email-body">
			{$body_content}
		</div>
		{$footer}
	</div>
</body>
</html>
HTML;
}

/**
 * Build EHBA academy campaign email template.
 *
 * Academy campaigns focus on course launches, learning paths, and enrollments.
 *
 * @param array $args {
 *     Academy campaign configuration.
 *     @type string $title Campaign title.
 *     @type string $subtitle Campaign tagline.
 *     @type string $hero_text Hero message.
 *     @type array  $courses Featured courses (each: title, description, level, duration, instructor, url, enrollment_cta).
 *     @type string $success_story Student success story or testimonial.
 *     @type string $enrollment_url Academy page or course enrollment page.
 *     @type array  $footer_args Footer args.
 * }
 * @return string Complete HTML email template.
 */
function ehba_email_academy_campaign_template( $args = array() ) {
	$defaults = array(
		'title'           => __( 'Academy Courses', 'ehba-luxury-academy' ),
		'subtitle'        => __( 'Professional Beauty Education', 'ehba-luxury-academy' ),
		'hero_text'       => __( 'Enrol in courses that blend artistry, technique and professional confidence.', 'ehba-luxury-academy' ),
		'courses'         => array(),
		'success_story'   => '',
		'enrollment_url'  => '',
		'footer_args'     => array(),
	);
	$args = wp_parse_args( $args, $defaults );

	$header = ehba_email_header( $args['title'], $args['subtitle'] );

	$body_content = '<p><strong>' . wp_kses_post( $args['hero_text'] ) . '</strong></p>';
	$body_content .= '<hr class="ehba-email-divider" />';

	if ( ! empty( $args['courses'] ) ) {
		$body_content .= '<div class="ehba-email-section"><h2>' . __( 'Explore Our Courses', 'ehba-luxury-academy' ) . '</h2>';
		foreach ( $args['courses'] as $course ) {
			$course_title = isset( $course['title'] ) ? esc_html( $course['title'] ) : '';
			$course_description = isset( $course['description'] ) ? wp_kses_post( $course['description'] ) : '';
			$course_level = isset( $course['level'] ) ? esc_html( $course['level'] ) : '';
			$course_duration = isset( $course['duration'] ) ? esc_html( $course['duration'] ) : '';
			$course_instructor = isset( $course['instructor'] ) ? esc_html( $course['instructor'] ) : '';
			$course_url = isset( $course['url'] ) ? esc_url( $course['url'] ) : '';
			$course_cta = isset( $course['cta'] ) ? esc_html( $course['cta'] ) : __( 'Enroll Now', 'ehba-luxury-academy' );

			$body_content .= '<div style="background-color: #FCFAF8; padding: 15px; margin-bottom: 15px; border-left: 4px solid #C79A6D; border-radius: 4px;">';
			$body_content .= '<h3>' . $course_title . '</h3>';
			if ( $course_description ) {
				$body_content .= '<p>' . $course_description . '</p>';
			}
			$meta = array();
			if ( $course_level ) {
				$meta[] = '<strong>Level:</strong> ' . $course_level;
			}
			if ( $course_duration ) {
				$meta[] = '<strong>Duration:</strong> ' . $course_duration;
			}
			if ( $course_instructor ) {
				$meta[] = '<strong>Instructor:</strong> ' . $course_instructor;
			}
			if ( ! empty( $meta ) ) {
				$body_content .= '<p style="font-size: 12px; margin: 8px 0;">' . implode( ' | ', $meta ) . '</p>';
			}
			if ( $course_url ) {
				$body_content .= ehba_email_button( $course_url, $course_cta );
			}
			$body_content .= '</div>';
		}
		$body_content .= '</div>';
	}

	if ( ! empty( $args['success_story'] ) ) {
		$body_content .= '<div class="ehba-email-section">';
		$body_content .= '<h2>' . __( 'Student Success', 'ehba-luxury-academy' ) . '</h2>';
		$body_content .= ehba_email_accent_box( $args['success_story'] );
		$body_content .= '</div>';
	}

	if ( ! empty( $args['enrollment_url'] ) ) {
		$body_content .= ehba_email_button( $args['enrollment_url'], __( 'Explore All Courses', 'ehba-luxury-academy' ) );
	}

	$footer = ehba_email_footer( $args['footer_args'] );

	return <<<HTML
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	{$GLOBALS['ehba_email_styles']}
</head>
<body>
	<div class="ehba-email-wrapper">
		{$header}
		<div class="ehba-email-body">
			{$body_content}
		</div>
		{$footer}
	</div>
</body>
</html>
HTML;
}

/**
 * Build EHBA shop campaign email template.
 *
 * Shop campaigns focus on product launches, discounts, and cross-selling.
 *
 * @param array $args {
 *     Shop campaign configuration.
 *     @type string $title Campaign title.
 *     @type string $subtitle Campaign tagline.
 *     @type string $hero_text Hero message.
 *     @type array  $products Featured products (each: title, description, price, image_url, url, purchase_cta).
 *     @type string $promotion Promotion message or discount info.
 *     @type string $shop_url Shop or product page URL.
 *     @type array  $footer_args Footer args.
 * }
 * @return string Complete HTML email template.
 */
function ehba_email_shop_campaign_template( $args = array() ) {
	$defaults = array(
		'title'         => __( 'Beauty Shop', 'ehba-luxury-academy' ),
		'subtitle'      => __( 'Premium Products for Luxury Care', 'ehba-luxury-academy' ),
		'hero_text'     => __( 'Discover premium beauty products and salon essentials from EHBA.', 'ehba-luxury-academy' ),
		'products'      => array(),
		'promotion'     => '',
		'shop_url'      => '',
		'footer_args'   => array(),
	);
	$args = wp_parse_args( $args, $defaults );

	$header = ehba_email_header( $args['title'], $args['subtitle'] );

	$body_content = '<p><strong>' . wp_kses_post( $args['hero_text'] ) . '</strong></p>';
	$body_content .= '<hr class="ehba-email-divider" />';

	if ( ! empty( $args['products'] ) ) {
		$body_content .= '<div class="ehba-email-section"><h2>' . __( 'Featured Products', 'ehba-luxury-academy' ) . '</h2>';
		foreach ( $args['products'] as $product ) {
			$product_title = isset( $product['title'] ) ? esc_html( $product['title'] ) : '';
			$product_description = isset( $product['description'] ) ? wp_kses_post( $product['description'] ) : '';
			$product_price = isset( $product['price'] ) ? esc_html( $product['price'] ) : '';
			$product_image = isset( $product['image_url'] ) ? esc_url( $product['image_url'] ) : '';
			$product_url = isset( $product['url'] ) ? esc_url( $product['url'] ) : '';
			$product_cta = isset( $product['cta'] ) ? esc_html( $product['cta'] ) : __( 'Shop Now', 'ehba-luxury-academy' );

			$body_content .= '<div style="background-color: #FCFAF8; padding: 15px; margin-bottom: 15px; border-radius: 4px;">';
			if ( $product_image ) {
				$body_content .= '<img src="' . $product_image . '" alt="' . esc_attr( $product_title ) . '" style="width: 100%; height: auto; border-radius: 4px; margin-bottom: 10px;" />';
			}
			$body_content .= '<h3>' . $product_title . '</h3>';
			if ( $product_description ) {
				$body_content .= '<p>' . $product_description . '</p>';
			}
			if ( $product_price ) {
				$body_content .= '<p style="font-size: 14px; font-weight: 600; color: #8C1D40; margin: 8px 0;"><strong>Price:</strong> ' . $product_price . '</p>';
			}
			if ( $product_url ) {
				$body_content .= ehba_email_button( $product_url, $product_cta );
			}
			$body_content .= '</div>';
		}
		$body_content .= '</div>';
	}

	if ( ! empty( $args['promotion'] ) ) {
		$body_content .= ehba_email_accent_box( $args['promotion'] );
	}

	if ( ! empty( $args['shop_url'] ) ) {
		$body_content .= ehba_email_button( $args['shop_url'], __( 'Visit Shop', 'ehba-luxury-academy' ) );
	}

	$footer = ehba_email_footer( $args['footer_args'] );

	return <<<HTML
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	{$GLOBALS['ehba_email_styles']}
</head>
<body>
	<div class="ehba-email-wrapper">
		{$header}
		<div class="ehba-email-body">
			{$body_content}
		</div>
		{$footer}
	</div>
</body>
</html>
HTML;
}

/**
 * Initialize EHBA email styles globally for template rendering.
 *
 * @return void
 */
function ehba_init_email_styles() {
	$GLOBALS['ehba_email_styles'] = ehba_get_email_base_styles();
}
add_action( 'after_setup_theme', 'ehba_init_email_styles' );
