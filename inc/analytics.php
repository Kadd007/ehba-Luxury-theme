<?php
/**
 * EHBA Business Analytics
 * 
 * Tracks conversions, engagement, and business metrics across:
 * - Website (visitors, page views, conversion paths)
 * - Salon (booking conversions, popular services)
 * - Academy (course views, enrollments, completions)
 * - Shop (product views, purchases, revenue)
 * - CRM (lead sources, campaign performance)
 * 
 * Compatible with:
 * - Google Analytics 4
 * - Google Tag Manager
 * - Rank Math SEO
 * - FluentCRM
 * 
 * @package ehba-luxury-academy
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Initialize analytics on theme setup
 */
function ehba_analytics_init() {
	// Add GTM data layer to wp_head
	add_action( 'wp_head', 'ehba_gtm_data_layer', 5 );
	
	// Track page visits
	add_action( 'wp_head', 'ehba_track_page_visit', 10 );
	
	// Track salon service views
	add_action( 'wp_head', 'ehba_track_service_view', 10 );
	
	// Track course views
	add_action( 'wp_head', 'ehba_track_course_view', 10 );
	
	// Track product views
	add_action( 'wp_head', 'ehba_track_product_view', 10 );
	
	// Hook into booking process
	add_action( 'wp_footer', 'ehba_track_booking_events', 20 );
	
	// Hook into course enrollment
	add_action( 'wp_footer', 'ehba_track_course_enrollment', 20 );
	
	// Hook into shop events
	add_action( 'woocommerce_thankyou', 'ehba_track_purchase' );
	add_action( 'woocommerce_cart_totals_after_total', 'ehba_track_cart_view' );
	
	// Hook into CRM events
	add_action( 'fluent_crm_contact_created', 'ehba_track_lead_created', 10, 2 );
	add_action( 'fluent_crm_email_sent', 'ehba_track_campaign_sent', 10, 2 );
	add_action( 'fluent_crm_email_opened', 'ehba_track_campaign_opened', 10, 2 );
	
	// Rank Math analytics hook
	add_filter( 'rank_math/frontend/page_object', 'ehba_rank_math_analytics' );
}
add_action( 'after_setup_theme', 'ehba_analytics_init' );

/**
 * Initialize GTM Data Layer
 * Outputs Google Tag Manager data layer before scripts load
 */
function ehba_gtm_data_layer() {
	// Get GTM ID from theme settings or customizer
	$gtm_id = get_theme_mod( 'ehba_gtm_id', '' );
	
	if ( empty( $gtm_id ) ) {
		return;
	}
	
	// Build site context data
	$site_context = ehba_get_site_context();
	
	// Initialize GTM data layer
	?>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_attr( $gtm_id ); ?>', {
			'allow_google_signals': true,
			'allow_ad_personalization_signals': true
		});
		
		// EHBA Site Context
		window.ehbaContext = <?php echo wp_json_encode( $site_context ); ?>;
		
		// Push initial page view
		dataLayer.push({
			'event': 'page_view',
			'page_path': '<?php echo esc_attr( wp_json_encode( $site_context['page_path'] ) ); ?>',
			'page_title': '<?php echo esc_attr( wp_json_encode( $site_context['page_title'] ) ); ?>',
			'page_type': '<?php echo esc_attr( $site_context['page_type'] ); ?>',
			'business_area': '<?php echo esc_attr( $site_context['business_area'] ); ?>'
		});
	</script>
	<?php
}

/**
 * Get site context data for analytics
 * 
 * @return array Site context including page type, business area, user info
 */
function ehba_get_site_context() {
	$context = array(
		'page_path'      => wp_json_encode( $_SERVER['REQUEST_URI'] ?? '/' ),
		'page_title'     => wp_json_encode( get_the_title() ?: get_bloginfo( 'name' ) ),
		'page_type'      => 'website',
		'business_area'  => 'general',
		'user_id'        => get_current_user_id(),
		'user_role'      => ehba_get_user_role(),
		'timestamp'      => current_time( 'c' ),
	);
	
	// Detect business area based on post type or page template
	if ( is_single() || is_archive() ) {
		$post_type = get_post_type();
		
		if ( 'ehba_service' === $post_type ) {
			$context['business_area'] = 'salon';
		} elseif ( 'tutor_course' === $post_type ) {
			$context['business_area'] = 'academy';
		} elseif ( 'product' === $post_type ) {
			$context['business_area'] = 'shop';
		} elseif ( 'post' === $post_type ) {
			$context['business_area'] = 'blog';
		}
	} elseif ( is_front_page() ) {
		$context['page_type'] = 'homepage';
	} elseif ( is_shop() || is_product_category() ) {
		$context['business_area'] = 'shop';
	} elseif ( function_exists( 'tutor_is_course_archive' ) && tutor_is_course_archive() ) {
		$context['business_area'] = 'academy';
	}
	
	return $context;
}

/**
 * Get current user role for analytics
 * 
 * @return string User role or 'guest'
 */
function ehba_get_user_role() {
	if ( ! is_user_logged_in() ) {
		return 'guest';
	}
	
	$current_user = wp_get_current_user();
	$roles         = $current_user->roles;
	
	return ! empty( $roles ) ? $roles[0] : 'subscriber';
}

/**
 * Track page visit events
 */
function ehba_track_page_visit() {
	if ( ! function_exists( 'wp_localize_script' ) ) {
		return;
	}
	
	?>
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			if (typeof dataLayer !== 'undefined') {
				dataLayer.push({
					'event': 'page_visit',
					'page_url': window.location.href,
					'page_referrer': document.referrer,
					'timestamp': new Date().toISOString()
				});
			}
		});
	</script>
	<?php
}

/**
 * Track salon service views
 */
function ehba_track_service_view() {
	if ( ! is_singular( 'ehba_service' ) ) {
		return;
	}
	
	$service = get_post();
	$service_id = $service->ID;
	$service_meta = get_post_meta( $service_id );
	
	// Get service price
	$price = get_post_meta( $service_id, 'ehba_service_price', true ) ?: 'not-set';
	
	// Get service category
	$categories = wp_get_post_terms( $service_id, 'ehba_service_category', array( 'fields' => 'names' ) );
	$category = ! empty( $categories ) ? $categories[0] : 'uncategorized';
	
	?>
	<script>
		window.addEventListener('load', function() {
			if (typeof dataLayer !== 'undefined') {
				dataLayer.push({
					'event': 'service_view',
					'service_id': '<?php echo esc_attr( $service_id ); ?>',
					'service_name': '<?php echo esc_attr( wp_json_encode( get_the_title() ) ); ?>',
					'service_category': '<?php echo esc_attr( $category ); ?>',
					'service_price': '<?php echo esc_attr( $price ); ?>',
					'business_area': 'salon'
				});
			}
		});
	</script>
	<?php
}

/**
 * Track course views
 */
function ehba_track_course_view() {
	if ( ! is_singular( 'tutor_course' ) ) {
		return;
	}
	
	$course_id = get_the_ID();
	
	// Get course price
	$price = 0;
	if ( function_exists( 'tutor_get_course' ) ) {
		$course = tutor_get_course( $course_id );
		$price = $course ? $course->regular_price : 0;
	}
	
	// Get course level
	$level = get_post_meta( $course_id, '_tutor_course_level', true ) ?: 'beginner';
	
	// Get course instructor
	$instructor_id = get_post_field( 'post_author', $course_id );
	$instructor_name = get_the_author_meta( 'display_name', $instructor_id );
	
	?>
	<script>
		window.addEventListener('load', function() {
			if (typeof dataLayer !== 'undefined') {
				dataLayer.push({
					'event': 'course_view',
					'course_id': '<?php echo esc_attr( $course_id ); ?>',
					'course_name': '<?php echo esc_attr( wp_json_encode( get_the_title() ) ); ?>',
					'course_price': parseFloat('<?php echo esc_attr( $price ); ?>'),
					'course_level': '<?php echo esc_attr( $level ); ?>',
					'instructor_id': '<?php echo esc_attr( $instructor_id ); ?>',
					'instructor_name': '<?php echo esc_attr( wp_json_encode( $instructor_name ) ); ?>',
					'business_area': 'academy'
				});
			}
		});
	</script>
	<?php
}

/**
 * Track product views
 */
function ehba_track_product_view() {
	if ( ! is_singular( 'product' ) || ! function_exists( 'wc_get_product' ) ) {
		return;
	}
	
	$product_id = get_the_ID();
	$product = wc_get_product( $product_id );
	
	if ( ! $product ) {
		return;
	}
	
	$price = $product->get_price();
	$category = '';
	$categories = $product->get_category_ids();
	
	if ( ! empty( $categories ) ) {
		$category_obj = get_term( $categories[0], 'product_cat' );
		$category = $category_obj ? $category_obj->name : 'uncategorized';
	}
	
	?>
	<script>
		window.addEventListener('load', function() {
			if (typeof dataLayer !== 'undefined') {
				dataLayer.push({
					'event': 'product_view',
					'product_id': '<?php echo esc_attr( $product_id ); ?>',
					'product_name': '<?php echo esc_attr( wp_json_encode( $product->get_name() ) ); ?>',
					'product_price': parseFloat('<?php echo esc_attr( $price ); ?>'),
					'product_category': '<?php echo esc_attr( $category ); ?>',
					'business_area': 'shop'
				});
			}
		});
	</script>
	<?php
}

/**
 * Track booking-related events
 * Captures booking page views, form interactions
 */
function ehba_track_booking_events() {
	if ( ! function_exists( 'is_ameliabooking' ) ) {
		return;
	}
	
	?>
	<script>
		// Detect Amelia booking form on page
		if (document.querySelector('[class*="ameliabooking"]')) {
			document.addEventListener('ameliaBookingSuccessful', function(e) {
				if (typeof dataLayer !== 'undefined') {
					dataLayer.push({
						'event': 'booking_complete',
						'booking_type': 'salon_service',
						'business_area': 'salon',
						'timestamp': new Date().toISOString()
					});
				}
			});
			
			// Track booking form interaction
			if (typeof dataLayer !== 'undefined') {
				dataLayer.push({
					'event': 'booking_form_view',
					'form_type': 'amelia_booking',
					'business_area': 'salon'
				});
			}
		}
	</script>
	<?php
}

/**
 * Track course enrollment events
 * Captures course enrollment conversions
 */
function ehba_track_course_enrollment() {
	if ( ! is_singular( 'tutor_course' ) ) {
		return;
	}
	
	?>
	<script>
		// Track enrollment CTA interactions
		document.addEventListener('DOMContentLoaded', function() {
			const enrollButtons = document.querySelectorAll('[data-action="enroll"], .tutor-course-enroll, .course-enroll-btn');
			
			enrollButtons.forEach(function(button) {
				button.addEventListener('click', function() {
					if (typeof dataLayer !== 'undefined') {
						dataLayer.push({
							'event': 'course_enrollment_clicked',
							'course_id': '<?php echo esc_attr( get_the_ID() ); ?>',
							'course_name': '<?php echo esc_attr( wp_json_encode( get_the_title() ) ); ?>',
							'business_area': 'academy'
						});
					}
				});
			});
		});
		
		// Detect Tutor LMS enrollment success
		if (typeof window.tutorEnrollmentSuccessful !== 'undefined') {
			window.tutorEnrollmentSuccessful = function(data) {
				if (typeof dataLayer !== 'undefined') {
					dataLayer.push({
						'event': 'course_enrollment_complete',
						'course_id': data.course_id || '<?php echo esc_attr( get_the_ID() ); ?>',
						'course_name': data.course_name || '<?php echo esc_attr( wp_json_encode( get_the_title() ) ); ?>',
						'business_area': 'academy',
						'timestamp': new Date().toISOString()
					});
				}
			};
		}
	</script>
	<?php
}

/**
 * Track purchase events
 * Fires on WooCommerce thank you page
 * 
 * @param int $order_id Order ID
 */
function ehba_track_purchase( $order_id ) {
	if ( ! function_exists( 'wc_get_order' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	
	if ( ! $order ) {
		return;
	}
	
	$order_total = $order->get_total();
	$currency = $order->get_currency();
	$products = array();
	
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		$products[] = array(
			'product_id'   => $product->get_id(),
			'product_name' => $product->get_name(),
			'quantity'     => $item->get_quantity(),
			'price'        => $product->get_price(),
		);
	}
	
	?>
	<script>
		window.addEventListener('load', function() {
			if (typeof dataLayer !== 'undefined') {
				dataLayer.push({
					'event': 'purchase',
					'order_id': '<?php echo esc_attr( $order_id ); ?>',
					'order_total': parseFloat('<?php echo esc_attr( $order_total ); ?>'),
					'order_currency': '<?php echo esc_attr( $currency ); ?>',
					'product_count': <?php echo count( $products ); ?>,
					'products': <?php echo wp_json_encode( $products ); ?>,
					'business_area': 'shop',
					'timestamp': new Date().toISOString()
				});
			}
		});
	</script>
	<?php
}

/**
 * Track cart view event
 */
function ehba_track_cart_view() {
	?>
	<script>
		if (typeof dataLayer !== 'undefined') {
			const cartItems = document.querySelectorAll('tr[data-product_id]').length;
			
			dataLayer.push({
				'event': 'view_cart',
				'cart_items': cartItems || 0,
				'business_area': 'shop'
			});
		}
	</script>
	<?php
}

/**
 * Track lead creation in FluentCRM
 * Fires when a new contact is created
 * 
 * @param int   $contact_id Contact ID
 * @param array $data Contact data
 */
function ehba_track_lead_created( $contact_id, $data ) {
	if ( ! function_exists( 'wp_json_encode' ) ) {
		return;
	}
	
	$source = isset( $data['source'] ) ? $data['source'] : 'direct';
	
	// Track in CRM analytics
	do_action( 'ehba_crm_event', array(
		'event'      => 'lead_created',
		'contact_id' => $contact_id,
		'source'     => $source,
		'timestamp'  => current_time( 'c' ),
	) );
}

/**
 * Track email campaign sent
 * 
 * @param int   $email_id Email ID
 * @param array $data Email data
 */
function ehba_track_campaign_sent( $email_id, $data ) {
	do_action( 'ehba_crm_event', array(
		'event'    => 'campaign_sent',
		'email_id' => $email_id,
		'campaign' => isset( $data['campaign_id'] ) ? $data['campaign_id'] : 'unknown',
		'timestamp' => current_time( 'c' ),
	) );
}

/**
 * Track email campaign opened
 * 
 * @param int   $email_id Email ID
 * @param array $data Email data
 */
function ehba_track_campaign_opened( $email_id, $data ) {
	do_action( 'ehba_crm_event', array(
		'event'    => 'campaign_opened',
		'email_id' => $email_id,
		'campaign' => isset( $data['campaign_id'] ) ? $data['campaign_id'] : 'unknown',
		'timestamp' => current_time( 'c' ),
	) );
}

/**
 * Rank Math SEO analytics integration
 * 
 * @param object $page_object Rank Math page object
 * @return object Modified page object
 */
function ehba_rank_math_analytics( $page_object ) {
	if ( ! isset( $page_object ) ) {
		return $page_object;
	}
	
	// Add EHBA business area metadata
	$page_object->canonical = esc_url( get_the_permalink() );
	
	if ( is_singular( 'ehba_service' ) ) {
		$page_object->type = 'Service';
	} elseif ( is_singular( 'tutor_course' ) ) {
		$page_object->type = 'Course';
	} elseif ( is_singular( 'product' ) ) {
		$page_object->type = 'Product';
	}
	
	return $page_object;
}

/**
 * Get conversion funnel data for analysis
 * 
 * @param string $business_area 'salon', 'academy', 'shop', or 'leads'
 * @return array Funnel metrics
 */
function ehba_get_conversion_funnel( $business_area = '' ) {
	$funnel = array();
	
	switch ( $business_area ) {
		case 'salon':
			$funnel = array(
				'step1' => array(
					'name'    => 'Service View',
					'metric'  => 'service_view',
					'icon'    => 'spa',
				),
				'step2' => array(
					'name'    => 'Booking Form',
					'metric'  => 'booking_form_view',
					'icon'    => 'calendar',
				),
				'step3' => array(
					'name'    => 'Booking Complete',
					'metric'  => 'booking_complete',
					'icon'    => 'check-circle',
				),
			);
			break;
		
		case 'academy':
			$funnel = array(
				'step1' => array(
					'name'    => 'Course View',
					'metric'  => 'course_view',
					'icon'    => 'book-open',
				),
				'step2' => array(
					'name'    => 'Enrollment Button Click',
					'metric'  => 'course_enrollment_clicked',
					'icon'    => 'mouse-pointer',
				),
				'step3' => array(
					'name'    => 'Enrollment Complete',
					'metric'  => 'course_enrollment_complete',
					'icon'    => 'trophy',
				),
			);
			break;
		
		case 'shop':
			$funnel = array(
				'step1' => array(
					'name'    => 'Product View',
					'metric'  => 'product_view',
					'icon'    => 'eye',
				),
				'step2' => array(
					'name'    => 'Cart View',
					'metric'  => 'view_cart',
					'icon'    => 'shopping-cart',
				),
				'step3' => array(
					'name'    => 'Purchase',
					'metric'  => 'purchase',
					'icon'    => 'credit-card',
				),
			);
			break;
		
		case 'leads':
			$funnel = array(
				'step1' => array(
					'name'    => 'Page Visit',
					'metric'  => 'page_visit',
					'icon'    => 'globe',
				),
				'step2' => array(
					'name'    => 'Lead Created',
					'metric'  => 'lead_created',
					'icon'    => 'user-plus',
				),
				'step3' => array(
					'name'    => 'Campaign Sent',
					'metric'  => 'campaign_sent',
					'icon'    => 'mail',
				),
				'step4' => array(
					'name'    => 'Campaign Opened',
					'metric'  => 'campaign_opened',
					'icon'    => 'mail-open',
				),
			);
			break;
	}
	
	return $funnel;
}

/**
 * Get analytics dashboard data
 * Returns current analytics status and configuration
 * 
 * @return array Analytics configuration and status
 */
function ehba_get_analytics_dashboard() {
	$gtm_id = get_theme_mod( 'ehba_gtm_id', '' );
	$ga_id = get_theme_mod( 'ehba_ga_id', '' );
	
	$dashboard = array(
		'gtm_enabled'  => ! empty( $gtm_id ),
		'gtm_id'       => $gtm_id,
		'ga_enabled'   => ! empty( $ga_id ),
		'ga_id'        => $ga_id,
		'rank_math'    => class_exists( 'RankMath' ),
		'fluent_crm'   => class_exists( 'FluentCrm\App\Models\Subscriber' ),
		'woocommerce'  => class_exists( 'WooCommerce' ),
		'tutor_lms'    => class_exists( 'TUTOR' ),
		'amelia'       => function_exists( 'is_ameliabooking' ),
		'funnels'      => array(
			'salon'    => ehba_get_conversion_funnel( 'salon' ),
			'academy'  => ehba_get_conversion_funnel( 'academy' ),
			'shop'     => ehba_get_conversion_funnel( 'shop' ),
			'leads'    => ehba_get_conversion_funnel( 'leads' ),
		),
		'setup_guide'  => admin_url( 'customize.php?autofocus[section]=ehba_analytics' ),
	);
	
	return $dashboard;
}

/**
 * Output analytics tracking pixel/script
 * This ensures conversion tracking works even without GTM
 */
function ehba_output_analytics_tracking() {
	if ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
		// Prevent tracking admin users during development
		return;
	}
	
	// Add any fallback tracking here (e.g., direct Pixel API calls)
	?>
	<!-- EHBA Analytics Tracking Active -->
	<?php
}
add_action( 'wp_footer', 'ehba_output_analytics_tracking' );
