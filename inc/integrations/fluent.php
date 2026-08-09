<?php
/**
 * Fluent Forms and FluentCRM integration helpers.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether Fluent Forms is active.
 *
 * @return bool
 */
function ehba_is_fluent_forms_active() {
	if ( class_exists( 'FluentForm\\App\\Modules\\Form' ) || class_exists( 'FluentForm' ) ) {
		return true;
	}

	if ( function_exists( 'wpfluentform' ) ) {
		return true;
	}

	if ( shortcode_exists( 'fluentform' ) ) {
		return true;
	}

	return false;
}

/**
 * Determine whether FluentCRM is active.
 *
 * @return bool
 */
function ehba_is_fluentcrm_active() {
	if ( class_exists( 'FluentCrm\\App\\Models\\Subscriber' ) || class_exists( 'FluentCrm\\App\\Services\\Mailer' ) || class_exists( 'FluentCrm' ) ) {
		return true;
	}

	if ( function_exists( 'fluentcrm' ) || defined( 'FLUENTCRM' ) ) {
		return true;
	}

	return false;
}

/**
 * Retrieve the configured Fluent Forms ID for a context.
 *
 * @param string $context Form context.
 * @return int
 */
function ehba_get_fluent_form_id( $context = 'contact' ) {
	$context = sanitize_key( $context );
	$theme_mod_key = 'ehba_fluent_form_' . $context . '_id';
	$value = get_theme_mod( $theme_mod_key, 0 );

	if ( $value ) {
		return absint( $value );
	}

	return absint( apply_filters( 'ehba_fluent_form_id', 0, $context ) );
}

/**
 * Retrieve CRM list IDs for a context.
 *
 * @param string $context Form context.
 * @return array<int>
 */
function ehba_get_fluentcrm_list_ids( $context = 'contact' ) {
	$context = sanitize_key( $context );
	$theme_mod_key = 'ehba_fluentcrm_' . $context . '_list_ids';
	$value = get_theme_mod( $theme_mod_key, '' );

	if ( is_array( $value ) ) {
		return array_map( 'absint', array_filter( $value ) );
	}

	if ( is_string( $value ) ) {
		$parts = array_filter( array_map( 'trim', explode( ',', $value ) ) );
		return array_map( 'absint', $parts );
	}

	return array();
}

/**
 * Retrieve CRM tag IDs for a context.
 *
 * @param string $context Form context.
 * @return array<int>
 */
function ehba_get_fluentcrm_tag_ids( $context = 'contact' ) {
	$context = sanitize_key( $context );
	$theme_mod_key = 'ehba_fluentcrm_' . $context . '_tag_ids';
	$value = get_theme_mod( $theme_mod_key, '' );

	if ( is_array( $value ) ) {
		return array_map( 'absint', array_filter( $value ) );
	}

	if ( is_string( $value ) ) {
		$parts = array_filter( array_map( 'trim', explode( ',', $value ) ) );
		return array_map( 'absint', $parts );
	}

	return array();
}

/**
 * Map EHBA journeys to FluentCRM tags and lists.
 *
 * @param string $context Form context.
 * @param array  $data Submission data.
 * @return array{tags: array<string>, lists: array<string>}
 */
function ehba_get_fluentcrm_context_labels( $context = 'contact', $data = array() ) {
	$context = sanitize_key( $context );
	$tags = array();
	$lists = array();

	$context_map = array(
		'contact'            => array( 'tags' => array( 'Lead', 'Customer' ), 'lists' => array( 'EHBA Leads' ) ),
		'website_enquiry'    => array( 'tags' => array( 'Lead', 'Customer' ), 'lists' => array( 'EHBA Leads' ) ),
		'new_subscriber'     => array( 'tags' => array( 'New Subscriber', 'Lead' ), 'lists' => array( 'New Subscribers' ) ),
		'academy'            => array( 'tags' => array( 'Academy Prospect' ), 'lists' => array( 'Academy Enquiries' ) ),
		'course_interest'    => array( 'tags' => array( 'Course Interest', 'Academy Prospect' ), 'lists' => array( 'Course Interest' ) ),
		'booking'            => array( 'tags' => array( 'Salon Booking', 'Salon Client' ), 'lists' => array( 'Appointment Enquiries', 'Salon Clients' ) ),
		'newsletter'         => array( 'tags' => array( 'VIP Member' ), 'lists' => array( 'VIP Newsletter' ) ),
		'product_purchase'   => array( 'tags' => array( 'Shop Customer', 'Customer' ), 'lists' => array( 'Shop Customers' ) ),
		'student_registration' => array( 'tags' => array( 'Academy Student', 'Student' ), 'lists' => array( 'Academy Students' ) ),
	);

	if ( isset( $context_map[ $context ] ) ) {
		$tags = $context_map[ $context ]['tags'];
		$lists = $context_map[ $context ]['lists'];
	}

	if ( isset( $data['context'] ) && 'student_registration' === sanitize_key( $data['context'] ) ) {
		$tags[] = 'Student';
	}

	if ( isset( $data['whatsapp_context'] ) ) {
		switch ( sanitize_key( $data['whatsapp_context'] ) ) {
			case 'service_enquiry':
			    $tags[] = 'Salon Client';
			    $lists[] = 'Appointment Enquiries';
			    break;
			case 'course_enquiry':
			    $tags[] = 'Course Interest';
			    $lists[] = 'Course Interest';
			    break;
			default:
			    break;
		}
	}

	if ( isset( $data['roles'] ) && is_array( $data['roles'] ) ) {
		if ( in_array( 'student', $data['roles'], true ) ) {
			$tags[] = 'Student';
		}
		if ( in_array( 'instructor', $data['roles'], true ) ) {
			$tags[] = 'Academy Prospect';
		}
	}

	$marketing_labels = ehba_get_marketing_funnel_labels( isset( $data['marketing_funnel'] ) ? $data['marketing_funnel'] : $context );
	if ( ! empty( $marketing_labels['tags'] ) ) {
		$tags = array_merge( $tags, $marketing_labels['tags'] );
	}
	if ( ! empty( $marketing_labels['lists'] ) ) {
		$lists = array_merge( $lists, $marketing_labels['lists'] );
	}

	$tags = array_values( array_unique( array_filter( array_map( 'sanitize_text_field', $tags ) ) ) );
	$lists = array_values( array_unique( array_filter( array_map( 'sanitize_text_field', $lists ) ) ) );

	return array( 'tags' => $tags, 'lists' => $lists );
}

/**
 * Retrieve EHBA FluentCRM automation definitions for tags, lists and recommended segments.
 *
 * @return array<string, array>
 */
function ehba_get_fluentcrm_automation_definitions() {
	return array(
		'tags' => array(
			'New Subscriber',
			'Lead',
			'Service Recommendation',
			'Course Recommendation',
			'Salon Booking',
			'Booking Confirmation',
			'Booking Reminder',
			'Review Follow-up',
			'Academy Student',
			'Student Welcome',
			'Course Guidance',
			'Progress Encouragement',
			'Shop Customer',
			'Order Confirmation',
			'Product Education',
			'Cross-sell Prospect',
		),
		'lists' => array(
			'New Subscribers',
			'EHBA Leads',
			'Appointment Enquiries',
			'Salon Clients',
			'Academy Enquiries',
			'Academy Students',
			'Shop Customers',
			'Recent Purchases',
		),
		'segments' => array(
			array(
				'name' => 'Leads: New Subscribers',
				'slug' => 'ehba-leads-new-subscribers',
				'description' => __( 'Subscribers who have joined EHBA and are ready for welcome emails and brand introduction.', 'ehba-luxury-academy' ),
				'conditions' => array(
					array(
						'type' => 'has_tag',
						'tag'  => 'New Subscriber',
					),
				),
			),
			array(
				'name' => 'Salon: Recent Bookings',
				'slug' => 'ehba-salon-recent-bookings',
				'description' => __( 'Clients with recent salon booking activity for confirmation and follow-up workflows.', 'ehba-luxury-academy' ),
				'conditions' => array(
					array(
						'type' => 'has_tag',
						'tag'  => 'Salon Booking',
					),
				),
			),
			array(
				'name' => 'Academy: Active Students',
				'slug' => 'ehba-academy-active-students',
				'description' => __( 'Students enrolled in EHBA academy courses for student welcome and progress encouragement automation.', 'ehba-luxury-academy' ),
				'conditions' => array(
					array(
						'type' => 'has_tag',
						'tag'  => 'Academy Student',
					),
				),
			),
			array(
				'name' => 'Shop: Recent Customers',
				'slug' => 'ehba-shop-recent-customers',
				'description' => __( 'Customers who have made recent purchases for order education and cross-sell campaigns.', 'ehba-luxury-academy' ),
				'conditions' => array(
					array(
						'type' => 'has_tag',
						'tag'  => 'Shop Customer',
					),
				),
			),
		),
	);
}

/**
 * Retrieve the FluentCRM model class used for lists.
 *
 * @return string|false
 */
function ehba_get_fluentcrm_list_class() {
	$possible = array(
		'FluentCrm\\App\\Models\\Lists',
		'FluentCrm\\App\\Models\\List',
		'FluentCrm\\App\\Models\\SubscriberList',
	);
	foreach ( $possible as $class ) {
		if ( class_exists( $class ) ) {
			return $class;
		}
	}
	return false;
}

/**
 * Retrieve the FluentCRM model class used for segments.
 *
 * @return string|false
 */
function ehba_get_fluentcrm_segment_class() {
	$possible = array(
		'FluentCrm\\App\\Models\\Segment',
		'FluentCrm\\App\\Models\\Segments',
	);
	foreach ( $possible as $class ) {
		if ( class_exists( $class ) ) {
			return $class;
		}
	}
	return false;
}

/**
 * Create a FluentCRM tag if it does not already exist.
 *
 * @param string $name Tag name.
 * @return void
 */
function ehba_create_fluentcrm_tag( $name ) {
	if ( ! ehba_is_fluentcrm_active() || empty( $name ) ) {
		return;
	}

	$tag_class = 'FluentCrm\\App\\Models\\Tag';
	if ( ! class_exists( $tag_class ) || ! method_exists( $tag_class, 'firstOrCreate' ) ) {
		return;
	}

	$slug = sanitize_title( $name );
	$tag_class::firstOrCreate( array( 'slug' => $slug ), array( 'name' => $name, 'slug' => $slug ) );
}

/**
 * Create a FluentCRM list if it does not already exist.
 *
 * @param string $name List name.
 * @return void
 */
function ehba_create_fluentcrm_list( $name ) {
	if ( ! ehba_is_fluentcrm_active() || empty( $name ) ) {
		return;
	}

	$list_class = ehba_get_fluentcrm_list_class();
	if ( ! $list_class || ! method_exists( $list_class, 'firstOrCreate' ) ) {
		return;
	}

	$slug = sanitize_title( $name );
	$list_class::firstOrCreate( array( 'slug' => $slug ), array( 'name' => $name, 'slug' => $slug ) );
}

/**
 * Create a FluentCRM segment if the model exists.
 *
 * @param array $definition Segment definition.
 * @return void
 */
function ehba_create_fluentcrm_segment( $definition = array() ) {
	if ( ! ehba_is_fluentcrm_active() || empty( $definition['name'] ) ) {
		return;
	}

	$segment_class = ehba_get_fluentcrm_segment_class();
	if ( ! $segment_class || ! method_exists( $segment_class, 'firstOrCreate' ) ) {
		return;
	}

	$slug = sanitize_title( $definition['slug'] ?? $definition['name'] );
	$args = array(
		'name' => $definition['name'],
		'slug' => $slug,
		'description' => isset( $definition['description'] ) ? wp_kses_post( $definition['description'] ) : '',
	);

	if ( isset( $definition['conditions'] ) ) {
		$args['conditions'] = wp_json_encode( $definition['conditions'] );
		$args['condition'] = wp_json_encode( $definition['conditions'] );
	}

	try {
		$segment_class::firstOrCreate( array( 'slug' => $slug ), $args );
	} catch ( Exception $exception ) {
		// Segment may not support creation from theme. Ignore if it fails.
	}
}

/**
 * Initialize EHBA FluentCRM automation support on theme activation and admin load.
 *
 * @return void
 */
function ehba_setup_fluentcrm_automation_items() {
	if ( ! ehba_is_fluentcrm_active() ) {
		return;
	}

	if ( get_option( 'ehba_fluentcrm_automation_initialized', false ) ) {
		return;
	}

	$definitions = ehba_get_fluentcrm_automation_definitions();
	foreach ( $definitions['tags'] as $tag ) {
		ehba_create_fluentcrm_tag( $tag );
	}
	foreach ( $definitions['lists'] as $list ) {
		ehba_create_fluentcrm_list( $list );
	}
	foreach ( $definitions['segments'] as $segment ) {
		ehba_create_fluentcrm_segment( $segment );
	}

	update_option( 'ehba_fluentcrm_automation_initialized', time() );
}

add_action( 'after_switch_theme', 'ehba_setup_fluentcrm_automation_items', 20 );
add_action( 'admin_init', 'ehba_setup_fluentcrm_automation_items' );

/**
 * Attach FluentCRM tags/lists by name when possible.
 *
 * @param object $subscriber FluentCRM subscriber object.
 * @param string $context Form context.
 * @param array  $data Submission data.
 * @return void
 */
function ehba_attach_fluentcrm_context_labels( $subscriber, $context = 'contact', $data = array() ) {
	if ( ! is_object( $subscriber ) ) {
		return;
	}

	$context_labels = ehba_get_fluentcrm_context_labels( $context, $data );
	$tag_names = $context_labels['tags'];
	$list_names = $context_labels['lists'];

	if ( empty( $tag_names ) && empty( $list_names ) ) {
		return;
	}

	$subscriber_id = null;
	if ( method_exists( $subscriber, 'getKey' ) ) {
		$subscriber_id = $subscriber->getKey();
	} elseif ( isset( $subscriber->id ) ) {
		$subscriber_id = $subscriber->id;
	}

	if ( ! $subscriber_id ) {
		return;
	}

	if ( ! empty( $tag_names ) ) {
		$tag_class = 'FluentCrm\\App\\Models\\Tag';
		if ( class_exists( $tag_class ) ) {
			foreach ( $tag_names as $tag_name ) {
				$slug = sanitize_title( $tag_name );
				$tag_model = null;
				if ( method_exists( $tag_class, 'where' ) ) {
					$tag_model = $tag_class::where( 'slug', $slug )->first();
				}
				if ( ! $tag_model && method_exists( $tag_class, 'firstOrCreate' ) ) {
					$tag_model = $tag_class::firstOrCreate( array( 'slug' => $slug ), array( 'name' => $tag_name, 'slug' => $slug ) );
				}
				if ( $tag_model ) {
					$tag_id = null;
					if ( method_exists( $tag_model, 'getKey' ) ) {
						$tag_id = $tag_model->getKey();
					} elseif ( isset( $tag_model->id ) ) {
						$tag_id = $tag_model->id;
					}
					if ( $tag_id ) {
						if ( method_exists( $subscriber, 'attachTags' ) ) {
							$subscriber->attachTags( array( $tag_id ) );
						} elseif ( method_exists( $subscriber, 'attachTag' ) ) {
							$subscriber->attachTag( $tag_id );
						}
					}
				}
			}
		}
	}

	if ( ! empty( $list_names ) ) {
		$possible_list_classes = array( 'FluentCrm\\App\\Models\\Lists', 'FluentCrm\\App\\Models\\List', 'FluentCrm\\App\\Models\\SubscriberList' );
		foreach ( $possible_list_classes as $list_class ) {
			if ( ! class_exists( $list_class ) ) {
				continue;
			}
			foreach ( $list_names as $list_name ) {
				$slug = sanitize_title( $list_name );
				$list_model = null;
				if ( method_exists( $list_class, 'where' ) ) {
					$list_model = $list_class::where( 'slug', $slug )->first();
				}
				if ( ! $list_model && method_exists( $list_class, 'firstOrCreate' ) ) {
					$list_model = $list_class::firstOrCreate( array( 'slug' => $slug ), array( 'name' => $list_name, 'slug' => $slug ) );
				}
				if ( $list_model ) {
					$list_id = null;
					if ( method_exists( $list_model, 'getKey' ) ) {
						$list_id = $list_model->getKey();
					} elseif ( isset( $list_model->id ) ) {
						$list_id = $list_model->id;
					}
					if ( $list_id ) {
						if ( method_exists( $subscriber, 'attachLists' ) ) {
							$subscriber->attachLists( array( $list_id ) );
						} elseif ( method_exists( $subscriber, 'attachList' ) ) {
							$subscriber->attachList( $list_id );
						}
					}
				}
			}
			break;
		}
	}
}

/**
 * Render a form for the requested context.
 *
 * @param string $context Form context.
 * @param array  $args Additional arguments.
 * @return string
 */
function ehba_render_form_by_context( $context = 'contact', $args = array() ) {
	$context = sanitize_key( $context );
	$form_id = ehba_get_fluent_form_id( $context );

	if ( ehba_is_fluent_forms_active() && $form_id ) {
		ob_start();
		echo '<div class="ehba-fluent-form ehba-form-shell ehba-form-shell--' . esc_attr( $context ) . '">';
		echo do_shortcode( sprintf( '[fluentform id="%d"]', absint( $form_id ) ) );
		echo '</div>';
		return ob_get_clean();
	}

	return ehba_render_native_form( $context, $args );
}

/**
 * Render a simple native fallback form.
 *
 * @param string $context Form context.
 * @param array  $args Additional arguments.
 * @return string
 */
function ehba_render_native_form( $context = 'contact', $args = array() ) {
	$context = sanitize_key( $context );
	$context_label = ucfirst( str_replace( array( '-', '_' ), ' ', $context ) );
	$context_options = array(
		'contact' => array( esc_html__( 'General enquiry', 'ehba-luxury-academy' ), esc_html__( 'Salon enquiry', 'ehba-luxury-academy' ), esc_html__( 'Academy enquiry', 'ehba-luxury-academy' ), esc_html__( 'Membership enquiry', 'ehba-luxury-academy' ) ),
		'academy' => array( esc_html__( 'Course enquiry', 'ehba-luxury-academy' ), esc_html__( 'Admissions', 'ehba-luxury-academy' ), esc_html__( 'Workshop enquiry', 'ehba-luxury-academy' ) ),
		'booking' => array( esc_html__( 'Appointment enquiry', 'ehba-luxury-academy' ), esc_html__( 'Salon visit', 'ehba-luxury-academy' ), esc_html__( 'Course booking', 'ehba-luxury-academy' ) ),
		'newsletter' => array( esc_html__( 'VIP updates', 'ehba-luxury-academy' ), esc_html__( 'Offers', 'ehba-luxury-academy' ), esc_html__( 'Events', 'ehba-luxury-academy' ) ),
	);

	$choices = isset( $context_options[ $context ] ) ? $context_options[ $context ] : $context_options['contact'];

	ob_start();
	echo '<form class="ehba-form ehba-form--' . esc_attr( $context ) . '" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" novalidate>';
	wp_nonce_field( 'ehba_contact', 'ehba_contact_nonce' );
	echo '<input type="hidden" name="action" value="ehba_contact_submit" />';
	echo '<input type="hidden" name="ehba_form_context" value="' . esc_attr( $context ) . '" />';
	echo '<input type="hidden" name="ehba_marketing_funnel" value="' . esc_attr( ehba_get_marketing_funnel_context() ) . '" />';
	echo '<input type="hidden" name="ehba_marketing_stage" value="' . esc_attr( ehba_get_marketing_funnel_stage() ) . '" />';
	echo '<input type="hidden" name="ehba_whatsapp_context" value="' . esc_attr( ehba_get_whatsapp_context() ) . '" />';
	echo '<input type="hidden" name="ehba_whatsapp_message" value="' . esc_attr( ehba_get_whatsapp_message() ) . '" />';
	echo '<div class="ehba-form-grid">';
	echo '<div class="ehba-form-field">';
	echo '<label for="ehba_name_' . esc_attr( $context ) . '">' . esc_html__( 'Name', 'ehba-luxury-academy' ) . '</label>';
	echo '<input id="ehba_name_' . esc_attr( $context ) . '" name="ehba_name" type="text" autocomplete="name" required />';
	echo '</div>';
	echo '<div class="ehba-form-field">';
	echo '<label for="ehba_email_' . esc_attr( $context ) . '">' . esc_html__( 'Email', 'ehba-luxury-academy' ) . '</label>';
	echo '<input id="ehba_email_' . esc_attr( $context ) . '" name="ehba_email" type="email" autocomplete="email" required />';
	echo '</div>';
	echo '</div>';
	echo '<div class="ehba-form-grid">';
	echo '<div class="ehba-form-field">';
	echo '<label for="ehba_phone_' . esc_attr( $context ) . '">' . esc_html__( 'Phone', 'ehba-luxury-academy' ) . '</label>';
	echo '<input id="ehba_phone_' . esc_attr( $context ) . '" name="ehba_phone" type="tel" autocomplete="tel" />';
	echo '</div>';
	echo '<div class="ehba-form-field">';
	echo '<label for="ehba_interest_' . esc_attr( $context ) . '">' . esc_html__( 'Interest', 'ehba-luxury-academy' ) . '</label>';
	echo '<input id="ehba_interest_' . esc_attr( $context ) . '" name="ehba_interest" type="text" />';
	echo '</div>';
	echo '</div>';
	echo '<div class="ehba-form-field">';
	echo '<label for="ehba_enquiry_type_' . esc_attr( $context ) . '">' . esc_html__( 'Enquiry Type', 'ehba-luxury-academy' ) . '</label>';
	echo '<select id="ehba_enquiry_type_' . esc_attr( $context ) . '" name="ehba_enquiry_type">';
	foreach ( $choices as $choice ) {
		echo '<option value="' . esc_attr( $choice ) . '">' . esc_html( $choice ) . '</option>';
	}
	echo '</select>';
	echo '</div>';
	echo '<div class="ehba-form-field">';
	echo '<label for="ehba_message_' . esc_attr( $context ) . '">' . esc_html__( 'Message', 'ehba-luxury-academy' ) . '</label>';
	echo '<textarea id="ehba_message_' . esc_attr( $context ) . '" name="ehba_message" rows="6" required></textarea>';
	echo '</div>';
	echo '<div class="ehba-form-actions">';
	echo '<button type="submit" class="ehba-button primary">' . esc_html( sprintf( __( 'Send %s', 'ehba-luxury-academy' ), $context_label ) ) . '</button>';
	echo '</div>';
	echo '</form>';

	return ob_get_clean();
}

/**
 * Sync a submitted lead with FluentCRM when possible.
 *
 * @param string $context Form context.
 * @param array  $data Submission data.
 * @return bool
 */
function ehba_sync_fluentcrm_contact( $context = 'contact', $data = array() ) {
	if ( ! ehba_is_fluentcrm_active() ) {
		return false;
	}

	$email = isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '';
	if ( ! is_email( $email ) ) {
		return false;
	}

	$subscriber_class = 'FluentCrm\\App\\Models\\Subscriber';
	if ( ! class_exists( $subscriber_class ) ) {
		return false;
	}

	$payload = array(
		'email'            => $email,
		'first_name'       => isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : '',
		'phone'            => isset( $data['phone'] ) ? sanitize_text_field( $data['phone'] ) : '',
		'context'          => sanitize_key( $context ),
		'interest'         => isset( $data['interest'] ) ? sanitize_text_field( $data['interest'] ) : '',
		'enquiry'          => isset( $data['enquiry_type'] ) ? sanitize_text_field( $data['enquiry_type'] ) : '',
		'message'          => isset( $data['message'] ) ? wp_kses_post( $data['message'] ) : '',
		'marketing_funnel' => isset( $data['marketing_funnel'] ) ? sanitize_key( $data['marketing_funnel'] ) : ehba_get_marketing_funnel_context( $context ),
		'marketing_stage'  => isset( $data['marketing_stage'] ) ? sanitize_text_field( $data['marketing_stage'] ) : ehba_get_marketing_funnel_stage( $context ),
		'source'           => 'ehba-theme',
	);

	$subscriber = null;
	if ( method_exists( $subscriber_class, 'firstOrCreate' ) ) {
		$subscriber = $subscriber_class::firstOrCreate( array( 'email' => $email ), $payload );
	} elseif ( method_exists( $subscriber_class, 'updateOrCreate' ) ) {
		$subscriber = $subscriber_class::updateOrCreate( array( 'email' => $email ), $payload );
	} elseif ( method_exists( $subscriber_class, 'create' ) ) {
		$subscriber = $subscriber_class::create( $payload );
	}

	if ( ! $subscriber ) {
		return false;
	}

	ehba_attach_fluentcrm_context_labels( $subscriber, $context, $data );

	$list_ids = ehba_get_fluentcrm_list_ids( $context );
	if ( ! empty( $list_ids ) ) {
		if ( method_exists( $subscriber, 'attachLists' ) ) {
			$subscriber->attachLists( $list_ids );
		} elseif ( method_exists( $subscriber, 'attachList' ) ) {
			foreach ( $list_ids as $list_id ) {
				$subscriber->attachList( absint( $list_id ) );
			}
		}
	}

	$tag_ids = ehba_get_fluentcrm_tag_ids( $context );
	if ( ! empty( $tag_ids ) ) {
		if ( method_exists( $subscriber, 'attachTags' ) ) {
			$subscriber->attachTags( $tag_ids );
		} elseif ( method_exists( $subscriber, 'attachTag' ) ) {
			foreach ( $tag_ids as $tag_id ) {
				$subscriber->attachTag( absint( $tag_id ) );
			}
		}
	}

	return true;
}

/**
 * Retrieve or create a FluentCRM subscriber.
 *
 * @param string $email Subscriber email.
 * @param array  $payload Subscriber payload.
 * @return object|false
 */
function ehba_get_fluentcrm_subscriber( $email, $payload = array() ) {
	if ( ! ehba_is_fluentcrm_active() || ! is_email( $email ) ) {
		return false;
	}

	$subscriber_class = 'FluentCrm\\App\\Models\\Subscriber';
	if ( ! class_exists( $subscriber_class ) ) {
		return false;
	}

	$payload = wp_parse_args( $payload, array( 'email' => $email ) );
	$subscriber = false;

	if ( method_exists( $subscriber_class, 'updateOrCreate' ) ) {
		$subscriber = $subscriber_class::updateOrCreate( array( 'email' => $email ), $payload );
	} elseif ( method_exists( $subscriber_class, 'firstOrCreate' ) ) {
		$subscriber = $subscriber_class::firstOrCreate( array( 'email' => $email ), $payload );
	} elseif ( method_exists( $subscriber_class, 'create' ) ) {
		$subscriber = $subscriber_class::create( $payload );
	}

	return $subscriber;
}

/**
 * Sync a WordPress user record to FluentCRM.
 *
 * @param int    $user_id User ID.
 * @param string $context Sync context.
 * @param array  $extra Additional data.
 * @return bool
 */
function ehba_sync_fluentcrm_user( $user_id, $context = 'contact', $extra = array() ) {
	$user_id = absint( $user_id );
	if ( ! $user_id ) {
		return false;
	}

	$user = get_userdata( $user_id );
	if ( ! $user || ! is_email( $user->user_email ) ) {
		return false;
	}

	$data = wp_parse_args( $extra, array(
		'name'       => trim( $user->display_name ),
		'email'      => sanitize_email( $user->user_email ),
		'phone'      => sanitize_text_field( get_user_meta( $user_id, 'billing_phone', true ) ),
		'first_name' => sanitize_text_field( $user->first_name ),
		'last_name'  => sanitize_text_field( $user->last_name ),
		'roles'      => (array) $user->roles,
		'context'    => sanitize_key( $context ),
		'source'     => 'ehba-registration',
	) );

	$subscriber = ehba_get_fluentcrm_subscriber( $data['email'], array(
		'email'      => $data['email'],
		'first_name' => $data['first_name'],
		'last_name'  => $data['last_name'],
		'phone'      => $data['phone'],
		'full_name'  => $data['name'],
		'source'     => $data['source'],
		'context'    => $data['context'],
	) );

	if ( ! $subscriber ) {
		return false;
	}

	ehba_attach_fluentcrm_context_labels( $subscriber, $context, $data );

	$list_ids = ehba_get_fluentcrm_list_ids( $context );
	if ( ! empty( $list_ids ) ) {
		if ( method_exists( $subscriber, 'attachLists' ) ) {
			$subscriber->attachLists( $list_ids );
		} elseif ( method_exists( $subscriber, 'attachList' ) ) {
			foreach ( $list_ids as $list_id ) {
				$subscriber->attachList( absint( $list_id ) );
			}
		}
	}

	$tag_ids = ehba_get_fluentcrm_tag_ids( $context );
	if ( ! empty( $tag_ids ) ) {
		if ( method_exists( $subscriber, 'attachTags' ) ) {
			$subscriber->attachTags( $tag_ids );
		} elseif ( method_exists( $subscriber, 'attachTag' ) ) {
			foreach ( $tag_ids as $tag_id ) {
				$subscriber->attachTag( absint( $tag_id ) );
			}
		}
	}

	return true;
}

/**
 * Sync a WooCommerce order to FluentCRM.
 *
 * @param int    $order_id Order ID.
 * @param string $context Sync context.
 * @return bool
 */
function ehba_sync_fluentcrm_order( $order_id, $context = 'product_purchase' ) {
	if ( ! ehba_is_fluentcrm_active() || ! class_exists( 'WooCommerce' ) ) {
		return false;
	}

	$order = wc_get_order( absint( $order_id ) );
	if ( ! $order ) {
		return false;
	}

	$email = method_exists( $order, 'get_billing_email' ) ? $order->get_billing_email() : get_post_meta( $order_id, '_billing_email', true );
	if ( ! is_email( $email ) ) {
		return false;
	}

	$first_name = method_exists( $order, 'get_billing_first_name' ) ? $order->get_billing_first_name() : get_post_meta( $order_id, '_billing_first_name', true );
	$last_name = method_exists( $order, 'get_billing_last_name' ) ? $order->get_billing_last_name() : get_post_meta( $order_id, '_billing_last_name', true );
	$phone = method_exists( $order, 'get_billing_phone' ) ? $order->get_billing_phone() : get_post_meta( $order_id, '_billing_phone', true );

	$items = array();
	foreach ( $order->get_items() as $item ) {
		$product_name = is_callable( array( $item, 'get_name' ) ) ? $item->get_name() : ( isset( $item['name'] ) ? $item['name'] : '' );
		if ( $product_name ) {
			$items[] = sanitize_text_field( $product_name );
		}
	}

	$stage = 'Purchase';
	if ( $order && method_exists( $order, 'get_customer_id' ) && $order->get_customer_id() ) {
		$customer_orders = wc_get_orders( array(
			'customer_id' => $order->get_customer_id(),
			'limit'       => 2,
			'status'      => array( 'completed', 'processing', 'on-hold', 'pending' ),
		) );
		if ( is_array( $customer_orders ) && count( $customer_orders ) > 1 ) {
			$stage = 'Repeat Purchase';
		}
	}

	$data = array(
		'name'        => trim( $first_name . ' ' . $last_name ),
		'email'       => sanitize_email( $email ),
		'phone'       => sanitize_text_field( $phone ),
		'context'     => sanitize_key( $context ),
		'source'      => 'ehba-woocommerce',
		'order_id'    => absint( $order_id ),
		'order_total' => method_exists( $order, 'get_total' ) ? $order->get_total() : get_post_meta( $order_id, '_order_total', true ),
		'items'       => implode( ', ', $items ),
		'marketing_funnel' => 'shop',
		'marketing_stage'  => $stage,
		'roles'       => array(),
	);

	$subscriber = ehba_get_fluentcrm_subscriber( $data['email'], $data );
	if ( ! $subscriber ) {
		return false;
	}

	ehba_attach_fluentcrm_context_labels( $subscriber, $context, $data );

	$list_ids = ehba_get_fluentcrm_list_ids( $context );
	if ( ! empty( $list_ids ) ) {
		if ( method_exists( $subscriber, 'attachLists' ) ) {
			$subscriber->attachLists( $list_ids );
		} elseif ( method_exists( $subscriber, 'attachList' ) ) {
			foreach ( $list_ids as $list_id ) {
				$subscriber->attachList( absint( $list_id ) );
			}
		}
	}

	$tag_ids = ehba_get_fluentcrm_tag_ids( $context );
	if ( ! empty( $tag_ids ) ) {
		if ( method_exists( $subscriber, 'attachTags' ) ) {
			$subscriber->attachTags( $tag_ids );
		} elseif ( method_exists( $subscriber, 'attachTag' ) ) {
			foreach ( $tag_ids as $tag_id ) {
				$subscriber->attachTag( absint( $tag_id ) );
			}
		}
	}

	return true;
}

/**
 * Sync an Amelia booking lead to FluentCRM.
 *
 * @param mixed  $booking Booking object or data array.
 * @param string $context Sync context.
 * @return bool
 */
function ehba_sync_fluentcrm_booking( $booking = array(), $context = 'booking' ) {
	$data = array();

	if ( is_object( $booking ) ) {
		if ( property_exists( $booking, 'customerEmail' ) ) {
			$data['email'] = sanitize_email( $booking->customerEmail );
		}
		if ( property_exists( $booking, 'customerName' ) ) {
			$data['name'] = sanitize_text_field( $booking->customerName );
		}
		if ( property_exists( $booking, 'phone' ) ) {
			$data['phone'] = sanitize_text_field( $booking->phone );
		}
		if ( property_exists( $booking, 'source' ) ) {
			$data['source'] = sanitize_text_field( $booking->source );
		}
	} elseif ( is_array( $booking ) ) {
		$data['email'] = isset( $booking['email'] ) ? sanitize_email( $booking['email'] ) : '';
		$data['name'] = isset( $booking['name'] ) ? sanitize_text_field( $booking['name'] ) : '';
		$data['phone'] = isset( $booking['phone'] ) ? sanitize_text_field( $booking['phone'] ) : '';
		$data['source'] = isset( $booking['source'] ) ? sanitize_text_field( $booking['source'] ) : 'ehba-amelia';
	}

	if ( empty( $data['email'] ) || ! is_email( $data['email'] ) ) {
		return false;
	}

	return ehba_sync_fluentcrm_contact( $context, $data );
}

/**
 * Determine the EHBA marketing stage for an Amelia booking action.
 *
 * @return string
 */
function ehba_get_amelia_booking_stage() {
	$action = current_action();
	if ( 'amelia_booking_approved' === $action ) {
		return 'Consultation Request';
	}
	if ( 'amelia_booking_confirmed' === $action ) {
		return 'Booking Confirmed';
	}
	if ( 'amelia_booking_complete' === $action ) {
		return 'Service Completion';
	}
	return 'Amelia Booking';
}

/**
 * Handle FluentCRM sync when a new WordPress user is registered.
 *
 * @param int $user_id User ID.
 * @return void
 */
function ehba_handle_user_registration_crm_sync( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user || ! is_email( $user->user_email ) ) {
		return;
	}

	$context = 'contact';
	if ( in_array( 'student', (array) $user->roles, true ) ) {
		$context = 'student_registration';
	} elseif ( in_array( 'instructor', (array) $user->roles, true ) || user_can( $user_id, 'tutor_instructor' ) ) {
		$context = 'academy';
	}

	ehba_sync_fluentcrm_user( $user_id, $context, array( 'roles' => (array) $user->roles ) );
}
add_action( 'user_register', 'ehba_handle_user_registration_crm_sync', 20 );

/**
 * Handle FluentCRM sync when a WooCommerce order is processed.
 *
 * @param int $order_id Order ID.
 * @return void
 */
function ehba_handle_woocommerce_order_crm_sync( $order_id ) {
	ehba_sync_fluentcrm_order( $order_id, 'product_purchase' );
}
add_action( 'woocommerce_checkout_order_processed', 'ehba_handle_woocommerce_order_crm_sync', 20, 1 );
add_action( 'woocommerce_payment_complete', 'ehba_handle_woocommerce_order_crm_sync', 20, 1 );
add_action( 'woocommerce_order_status_completed', 'ehba_handle_woocommerce_order_crm_sync', 20, 1 );

/**
 * Handle FluentCRM sync when a Tutor LMS enrollment is completed.
 *
 * @param int      $course_id Course ID.
 * @param int|null $user_id User ID.
 * @return void
 */
function ehba_handle_tutor_enrollment_crm_sync( $course_id, $user_id = null ) {
	$user_id = $user_id ? absint( $user_id ) : get_current_user_id();
	if ( ! $user_id || ! $course_id ) {
		return;
	}

	$user = get_userdata( $user_id );
	if ( ! $user || ! is_email( $user->user_email ) ) {
		return;
	}

	ehba_sync_fluentcrm_user( $user_id, 'course_interest', array(
		'course_id' => absint( $course_id ),
		'roles'     => (array) $user->roles,
	) );
}
add_action( 'tutor_course_enrolled', 'ehba_handle_tutor_enrollment_crm_sync', 20, 2 );
add_action( 'tutor_enrolled_course', 'ehba_handle_tutor_enrollment_crm_sync', 20, 2 );
add_action( 'tutor_after_enroll_in_course', 'ehba_handle_tutor_enrollment_crm_sync', 20, 2 );

/**
 * Handle FluentCRM sync when an Amelia booking is created.
 *
 * @param mixed $booking Booking data.
 * @return void
 */
function ehba_handle_amelia_booking_crm_sync( $booking = null ) {
	$booking_data = array(
		'marketing_funnel' => 'salon',
		'marketing_stage'  => ehba_get_amelia_booking_stage(),
	);

	if ( is_array( $booking ) ) {
		$booking_data = array_merge( $booking_data, $booking );
	} elseif ( is_object( $booking ) ) {
		if ( property_exists( $booking, 'customerEmail' ) ) {
			$booking_data['email'] = sanitize_email( $booking->customerEmail );
		}
		if ( property_exists( $booking, 'customerName' ) ) {
			$booking_data['name'] = sanitize_text_field( $booking->customerName );
		}
		if ( property_exists( $booking, 'phone' ) ) {
			$booking_data['phone'] = sanitize_text_field( $booking->phone );
		}
		if ( property_exists( $booking, 'source' ) ) {
			$booking_data['source'] = sanitize_text_field( $booking->source );
		}
	}

	ehba_sync_fluentcrm_booking( $booking_data, 'booking' );
}
add_action( 'amelia_booking_approved', 'ehba_handle_amelia_booking_crm_sync', 20, 1 );
add_action( 'amelia_booking_confirmed', 'ehba_handle_amelia_booking_crm_sync', 20, 1 );
add_action( 'amelia_booking_complete', 'ehba_handle_amelia_booking_crm_sync', 20, 1 );

/**
 * Handle FluentCRM sync for Fluent Forms submissions.
 *
 * @param array|object $insertData Inserted form data.
 * @param array        $formData Form submission data.
 * @param int          $formId Form ID.
 * @return void
 */
function ehba_handle_fluentform_submission_crm_sync( $insertData = array(), $formData = array(), $formId = 0 ) {
	if ( ! ehba_is_fluentcrm_active() ) {
		return;
	}

	$form_data = is_object( $formData ) ? (array) $formData : (array) $formData;
	$insert_data = is_object( $insertData ) ? (array) $insertData : (array) $insertData;

	$context = 'contact';
	if ( isset( $form_data['context'] ) ) {
		$context = sanitize_key( $form_data['context'] );
	} elseif ( isset( $form_data['ehba_form_context'] ) ) {
		$context = sanitize_key( $form_data['ehba_form_context'] );
	} elseif ( isset( $insert_data['context'] ) ) {
		$context = sanitize_key( $insert_data['context'] );
	}

	$email = '';
	foreach ( array( 'email', 'your_email', 'email_address', 'user_email', 'email_address' ) as $field ) {
		if ( isset( $form_data[ $field ] ) && is_email( $form_data[ $field ] ) ) {
			$email = sanitize_email( $form_data[ $field ] );
			break;
		}
		if ( isset( $insert_data[ $field ] ) && is_email( $insert_data[ $field ] ) ) {
			$email = sanitize_email( $insert_data[ $field ] );
			break;
		}
	}

	if ( ! is_email( $email ) ) {
		return;
	}

	$name = '';
	foreach ( array( 'name', 'your_name', 'full_name', 'first_name' ) as $field ) {
		if ( ! empty( $form_data[ $field ] ) ) {
			$name = sanitize_text_field( $form_data[ $field ] );
			break;
		}
		if ( ! empty( $insert_data[ $field ] ) ) {
			$name = sanitize_text_field( $insert_data[ $field ] );
			break;
		}
	}

	$phone = '';
	foreach ( array( 'phone', 'telephone', 'mobile' ) as $field ) {
		if ( ! empty( $form_data[ $field ] ) ) {
			$phone = sanitize_text_field( $form_data[ $field ] );
			break;
		}
		if ( ! empty( $insert_data[ $field ] ) ) {
			$phone = sanitize_text_field( $insert_data[ $field ] );
			break;
		}
	}

	$interest = '';
	if ( ! empty( $form_data['interest'] ) ) {
		$interest = sanitize_text_field( $form_data['interest'] );
	} elseif ( ! empty( $insert_data['interest'] ) ) {
		$interest = sanitize_text_field( $insert_data['interest'] );
	}

	$enquiry_type = '';
	if ( ! empty( $form_data['enquiry_type'] ) ) {
		$enquiry_type = sanitize_text_field( $form_data['enquiry_type'] );
	} elseif ( ! empty( $insert_data['enquiry_type'] ) ) {
		$enquiry_type = sanitize_text_field( $insert_data['enquiry_type'] );
	}

	$marketing_funnel = '';
	if ( ! empty( $form_data['ehba_marketing_funnel'] ) ) {
		$marketing_funnel = sanitize_key( $form_data['ehba_marketing_funnel'] );
	} elseif ( ! empty( $insert_data['ehba_marketing_funnel'] ) ) {
		$marketing_funnel = sanitize_key( $insert_data['ehba_marketing_funnel'] );
	}

	$marketing_stage = '';
	if ( ! empty( $form_data['ehba_marketing_stage'] ) ) {
		$marketing_stage = sanitize_text_field( $form_data['ehba_marketing_stage'] );
	} elseif ( ! empty( $insert_data['ehba_marketing_stage'] ) ) {
		$marketing_stage = sanitize_text_field( $insert_data['ehba_marketing_stage'] );
	}

	if ( empty( $marketing_funnel ) ) {
		$marketing_funnel = ehba_get_marketing_funnel_context( $context );
	}
	if ( empty( $marketing_stage ) ) {
		$marketing_stage = ehba_get_marketing_funnel_stage( $context );
	}

	$data = array(
		'name'              => $name,
		'email'             => $email,
		'phone'             => $phone,
		'interest'          => $interest,
		'enquiry_type'      => $enquiry_type,
		'marketing_funnel'  => $marketing_funnel,
		'marketing_stage'   => $marketing_stage,
		'form_id'           => absint( $formId ),
		'source'            => 'fluentform',
	);

	ehba_sync_fluentcrm_contact( $context, $data );
}

add_action( 'fluentform_before_insert_submission', 'ehba_handle_fluentform_submission_crm_sync', 20, 2 );
add_action( 'fluentform_submission_inserted', 'ehba_handle_fluentform_submission_crm_sync', 20, 3 );

/**
 * Register a shortcode for EHBA forms.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function ehba_fluent_form_shortcode( $atts = array() ) {
	$atts = shortcode_atts( array( 'context' => 'contact' ), $atts, 'ehba_fluent_form' );
	return ehba_render_form_by_context( $atts['context'] );
}

add_shortcode( 'ehba_fluent_form', 'ehba_fluent_form_shortcode' );
add_shortcode( 'ehba_form', 'ehba_fluent_form_shortcode' );
