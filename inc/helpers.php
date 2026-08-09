<?php
/**
 * Helper functions for EHBA theme
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get theme option (wrapper for get_theme_mod)
 *
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function ehba_get_theme_option( $key, $default = null ) {
    $val = get_theme_mod( $key );
    if ( null === $val || '' === $val ) {
        return $default;
    }
    return $val;
}

/**
 * Return the EHBA business content framework used for branded sections.
 *
 * @return array<string, array<string, mixed>>
 */
function ehba_get_business_content_framework() {
    $framework = array(
        'brand' => array(
            'about_heading' => __( 'About EHBA', 'ehba-luxury-academy' ),
            'about_intro'   => __( 'Elly\'s Hair & Beauty Academy combines luxury salon care, professional academy training and premium beauty retail in one refined experience.', 'ehba-luxury-academy' ),
            'founder_story' => __( 'Founded on the belief that beauty is both an art and a confidence practice, EHBA brings together expert specialists, high-performance products and thoughtful education for clients and students alike.', 'ehba-luxury-academy' ),
            'mission'       => __( 'To create elevated beauty experiences that balance artistry, expertise and lasting confidence.', 'ehba-luxury-academy' ),
            'vision'        => __( 'To become a trusted destination for beauty education, salon excellence and premium self-care.', 'ehba-luxury-academy' ),
            'values'        => __( 'Luxury, professionalism, education and care guide every interaction, treatment and learning experience.', 'ehba-luxury-academy' ),
        ),
        'salon' => array(
            'services_intro'      => __( 'Our salon services are designed to feel restorative, polished and tailored to your style.', 'ehba-luxury-academy' ),
            'treatments_intro'    => __( 'From precision cuts and colour to therapeutic beauty rituals, every service is guided by expert consultation and meticulous detail.', 'ehba-luxury-academy' ),
            'packages_intro'      => __( 'Discover beautifully curated packages that combine comfort, consultation and long-lasting results.', 'ehba-luxury-academy' ),
            'consultation_message'=> __( 'Begin with a consultation so we can recommend the right treatment, timing and beauty plan for your goals.', 'ehba-luxury-academy' ),
        ),
        'academy' => array(
            'courses_intro'       => __( 'Our academy experience is designed for ambitious learners who want professional skills, confidence and career-ready results.', 'ehba-luxury-academy' ),
            'learning_paths_intro'=> __( 'Choose a learning path that reflects your goals, from foundational beauty skills to premium specialist training.', 'ehba-luxury-academy' ),
            'student_benefits'    => __( 'Students gain practical experience, access to industry-led guidance and a community that supports growth beyond the classroom.', 'ehba-luxury-academy' ),
            'instructor_message'  => __( 'Learn from professionals who blend salon expertise, educational support and a luxury approach to beauty.', 'ehba-luxury-academy' ),
        ),
        'shop' => array(
            'categories_intro'    => __( 'The shop brings together premium products, styling essentials and salon favourites for everyday luxury care.', 'ehba-luxury-academy' ),
            'descriptions_intro'  => __( 'Each product is selected for performance, quality and the elevated experience that defines EHBA.', 'ehba-luxury-academy' ),
            'recommendations_intro'=> __( 'Pair your salon service or learning journey with the right beauty products and professional tools.', 'ehba-luxury-academy' ),
        ),
        'homepage' => array(
            'hero_title' => __( 'Luxury Salon, Academy & Beauty Retail', 'ehba-luxury-academy' ),
            'hero_description' => __( 'A premium beauty destination where salon care, academy learning and beauty retail come together with elegance and expert guidance.', 'ehba-luxury-academy' ),
            'hero_cta_primary' => __( 'Book a consultation', 'ehba-luxury-academy' ),
            'hero_cta_secondary' => __( 'Explore academy', 'ehba-luxury-academy' ),
            'hero_cta_tertiary' => __( 'Shop premium products', 'ehba-luxury-academy' ),
            'trust_items' => array(
                __( 'Luxury consultations', 'ehba-luxury-academy' ),
                __( 'Certified academy training', 'ehba-luxury-academy' ),
                __( 'Premium beauty products', 'ehba-luxury-academy' ),
            ),
            'gallery_description' => __( 'Beauty transformations captured through salon, styling and academy work.', 'ehba-luxury-academy' ),
            'stats' => array(
                array( 'value' => '12+', 'label' => __( 'years of expertise', 'ehba-luxury-academy' ) ),
                array( 'value' => '4.9/5', 'label' => __( 'client rating', 'ehba-luxury-academy' ) ),
                array( 'value' => '100%', 'label' => __( 'personalised care', 'ehba-luxury-academy' ) ),
            ),
            'faq_items' => array(
                array( 'question' => __( 'What makes EHBA different?', 'ehba-luxury-academy' ), 'answer' => __( 'EHBA brings luxury salon services, professional beauty education and premium products together under one premium experience.', 'ehba-luxury-academy' ) ),
                array( 'question' => __( 'Do you offer appointments and learning?', 'ehba-luxury-academy' ), 'answer' => __( 'Yes. Clients can book salon services while students and learners can explore academy courses and learning pathways.', 'ehba-luxury-academy' ) ),
            ),
        ),
    );

    return apply_filters( 'ehba_business_content_framework', $framework );
}

/**
 * Retrieve a branded EHBA content value from the framework.
 *
 * @param string $group Content group.
 * @param string $key Content key.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function ehba_get_business_content( $group, $key, $default = '' ) {
    $group = sanitize_key( $group );
    $key   = sanitize_key( $key );

    if ( '' === $group || '' === $key ) {
        return $default;
    }

    $framework = ehba_get_business_content_framework();
    if ( ! isset( $framework[ $group ][ $key ] ) ) {
        return $default;
    }

    $theme_setting = ehba_get_theme_option( 'ehba_' . $group . '_' . $key, null );
    if ( null !== $theme_setting && '' !== $theme_setting ) {
        return $theme_setting;
    }

    return $framework[ $group ][ $key ];
}

/**
 * Return the homepage trust items for the hero experience.
 *
 * @return array<int, string>
 */
function ehba_get_homepage_trust_items() {
    $items = ehba_get_business_content( 'homepage', 'trust_items', array() );
    return is_array( $items ) ? array_values( array_filter( array_map( 'sanitize_text_field', $items ) ) ) : array();
}

/**
 * Return the homepage statistics used in the hero experience.
 *
 * @return array<int, array<string, string>>
 */
function ehba_get_homepage_stats() {
    $stats = ehba_get_business_content( 'homepage', 'stats', array() );
    if ( ! is_array( $stats ) ) {
        return array();
    }

    $prepared = array();
    foreach ( $stats as $stat ) {
        if ( ! is_array( $stat ) ) {
            continue;
        }
        $prepared[] = array(
            'value' => sanitize_text_field( isset( $stat['value'] ) ? $stat['value'] : '' ),
            'label' => sanitize_text_field( isset( $stat['label'] ) ? $stat['label'] : '' ),
        );
    }

    return $prepared;
}

/**
 * Check if a homepage section should be visible
 * Looks up theme_mod 'ehba_section_{name}_visible' (bool)
 * Defaults to true.
 *
 * @param string $section
 * @return bool
 */
function ehba_get_section_visibility( $section ) {
    $key = sanitize_key( $section );
    if ( 'trustbar' === $key ) {
        $key = 'trust_bar';
    }
    $mod = get_theme_mod( 'ehba_section_' . $key . '_visible', true );
    if ( null === $mod || '' === $mod ) {
        return true;
    }
    return (bool) $mod;
}

/**
 * Return cleaned WhatsApp phone digits for use in wa.me links.
 *
 * @return string
 */
function ehba_get_whatsapp_phone_digits() {
    $phone = ehba_get_theme_option( 'ehba_contact_phone', get_option( 'phone', '' ) );
    if ( empty( $phone ) ) {
        return '';
    }

    $digits = preg_replace( '/[^0-9]/', '', $phone );
    return trim( $digits );
}

/**
 * Build a context-aware WhatsApp URL for EHBA.
 *
 * @param string $message
 * @return string
 */
function ehba_get_whatsapp_url( $message = '' ) {
    $digits = ehba_get_whatsapp_phone_digits();
    if ( empty( $digits ) ) {
        return '';
    }

    $url = 'https://wa.me/' . $digits;
    if ( ! empty( $message ) ) {
        $url .= '?text=' . rawurlencode( wp_strip_all_tags( $message ) );
    }
    return $url;
}

/**
 * Get a lightweight WhatsApp context identifier for the current page.
 *
 * @return string
 */
function ehba_get_whatsapp_context() {
    if ( is_singular( 'ehba_service' ) ) {
        return 'service_enquiry';
    }

    if ( is_singular( array( 'tutor_course', 'course' ) ) ) {
        return 'course_enquiry';
    }

    return 'general_enquiry';
}

/**
 * Get a page-aware WhatsApp message for the current EHBA page.
 *
 * @return string
 */
function ehba_get_whatsapp_message() {
    $page_title = get_the_title();
    if ( is_singular( 'ehba_service' ) && $page_title ) {
        return sprintf( "Hi Elly's Hair & Beauty Academy, I am interested in %s. Could you share availability and pricing?", $page_title );
    }

    if ( is_singular( array( 'tutor_course', 'course' ) ) && $page_title ) {
        return sprintf( "Hi Elly's Hair & Beauty Academy, I want information about %s and how to enrol.", $page_title );
    }

    return "Hi Elly's Hair & Beauty Academy, I would like to learn more about your services and courses.";
}

/**
 * Return the primary EHBA marketing funnel for the current page or context.
 *
 * @param string $context Optional context name.
 * @return string
 */
function ehba_get_marketing_funnel_context( $context = '' ) {
    $context = sanitize_key( $context );

    if ( in_array( $context, array( 'booking', 'service_enquiry', 'consultation' ), true ) ) {
        return 'salon';
    }

    if ( in_array( $context, array( 'academy', 'course_interest', 'student_registration', 'course_enquiry' ), true ) ) {
        return 'academy';
    }

    if ( in_array( $context, array( 'product_purchase', 'product_enquiry' ), true ) ) {
        return 'shop';
    }

    if ( in_array( $context, array( 'new_subscriber', 'website_enquiry' ), true ) ) {
        return 'leads';
    }

    if ( is_singular( 'ehba_service' ) ) {
        return 'salon';
    }

    if ( is_singular( array( 'tutor_course', 'course' ) ) ) {
        return 'academy';
    }

    if ( is_singular( 'product' ) ) {
        return 'shop';
    }

    return 'general';
}

/**
 * Return the likely EHBA marketing funnel stage for the current page or context.
 *
 * @param string $context Optional context name.
 * @return string
 */
function ehba_get_marketing_funnel_stage( $context = '' ) {
    $context = sanitize_key( $context );

    switch ( $context ) {
        case 'booking':
            return 'Amelia Booking';
        case 'course_interest':
            return 'Course Promotion';
        case 'student_registration':
            return 'Enrollment';
        case 'product_purchase':
            return 'Purchase';
        case 'newsletter':
            return 'Email Capture';
        case 'new_subscriber':
            return 'Welcome Sequence';
        case 'website_enquiry':
            return 'Lead Capture';
        case 'contact':
            return 'Visitor Inquiry';
    }

    if ( is_singular( 'ehba_service' ) ) {
        return 'Service Discovery';
    }

    if ( is_singular( array( 'tutor_course', 'course' ) ) ) {
        return 'Course Discovery';
    }

    if ( is_singular( 'product' ) ) {
        return 'Product Discovery';
    }

    return 'Visitor';
}

/**
 * Build EHBA marketing funnel labels for FluentCRM synchronization.
 *
 * @param string $context Optional context name.
 * @return array{
 *     funnel: string,
 *     stage: string,
 *     tags: array<string>,
 *     lists: array<string>,
 * }
 */
function ehba_get_marketing_funnel_labels( $context = '' ) {
    $funnel = ehba_get_marketing_funnel_context( $context );
    $stage = ehba_get_marketing_funnel_stage( $context );

    $tags = array();
    $lists = array();

    if ( 'salon' === $funnel ) {
        $tags[] = 'Salon Funnel';
        $lists[] = 'Appointment Enquiries';
    } elseif ( 'academy' === $funnel ) {
        $tags[] = 'Academy Funnel';
        $lists[] = 'Academy Enquiries';
    } elseif ( 'shop' === $funnel ) {
        $tags[] = 'Shop Funnel';
        $lists[] = 'Customers';
    } elseif ( 'leads' === $funnel ) {
        $tags[] = 'Lead Funnel';
        $lists[] = 'New Subscribers';
    } else {
        $lists[] = 'EHBA Contacts';
    }

    if ( $stage ) {
        $tags[] = $stage;
    }

    if ( 'Email Capture' === $stage ) {
        $lists[] = 'Newsletter Leads';
    }

    $tags = array_values( array_unique( array_map( 'sanitize_text_field', $tags ) ) );
    $lists = array_values( array_unique( array_map( 'sanitize_text_field', $lists ) ) );

    return array(
        'funnel' => $funnel,
        'stage'  => $stage,
        'tags'   => $tags,
        'lists'  => $lists,
    );
}

/**
 * Output an image tag using attachment ID or URL with lazy loading and responsive support
 * Returns safe markup string
 *
 * @param int|string $image Attachment ID or URL
 * @param string|array $size Image size or array
 * @param array $attr Additional attributes
 * @return string
 */
function ehba_get_image( $image, $size = 'full', $attr = array() ) {
    if ( is_numeric( $image ) ) {
        $image_id = (int) $image;
        $attr = wp_parse_args( $attr, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
        return wp_get_attachment_image( $image_id, $size, false, $attr );
    }

    // If URL provided, escape and output
    $src = esc_url( $image );
    $alt = isset( $attr['alt'] ) ? esc_attr( $attr['alt'] ) : '';
    $loading = isset( $attr['loading'] ) ? esc_attr( $attr['loading'] ) : 'lazy';
    $decoding = isset( $attr['decoding'] ) ? esc_attr( $attr['decoding'] ) : 'async';
    return '<img src="' . $src . '" alt="' . $alt . '" loading="' . $loading . '" decoding="' . $decoding . '"/>';
}

/**
 * Render a button (anchor or button) with consistent classes and escaping
 * Args: ['url','text','type'=>'link'|'button','class']
 *
 * @param array $args
 * @return string
 */
function ehba_button( $args = array() ) {
    $defaults = array(
        'url'   => '',
        'text'  => '',
        'type'  => 'link',
        'class' => '',
        'attrs' => array(),
    );
    $args = wp_parse_args( $args, $defaults );
    $text = esc_html( $args['text'] );
    $class = 'ehba-button ' . sanitize_html_class( $args['class'] );
    $attrs = '';
    foreach ( (array) $args['attrs'] as $k => $v ) {
        $attrs .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
    }

    if ( 'button' === $args['type'] ) {
        return '<button class="' . $class . '"' . $attrs . '>' . $text . '</button>';
    }

    $url = esc_url( $args['url'] );
    return '<a class="' . $class . '" href="' . $url . '"' . $attrs . '>' . $text . '</a>';
}

/* Plugin detection helpers */
function ehba_is_woocommerce_active() {
    return class_exists( 'WooCommerce' );
}
function ehba_is_tutor_active() {
    return function_exists( 'tutor' );
}
function ehba_is_amelia_active() {
    return defined( 'AMELIA_VERSION' )
        || function_exists( 'amelia' )
        || class_exists( 'Amelia' )
        || class_exists( 'AmeliaBooking' )
        || class_exists( 'AmeliaBooking\Plugin' );
}
function ehba_is_elementor_active() {
    return defined( 'ELEMENTOR_VERSION' ) || class_exists( 'Elementor\Plugin' );
}
function ehba_is_jetengine_active() {
    return class_exists( 'Jet_Engine' ) || class_exists( 'Jet_Engine\Plugin' );
}
function ehba_is_jetsmartfilters_active() {
    return class_exists( 'Jet_Smart_Filters' ) || class_exists( 'Jet_Smart_Filters\\Module\\Base' );
}

/**
 * Add resource hints for Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type Relation type being filtered.
 * @return array
 */
function ehba_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = 'https://fonts.gstatic.com';
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'ehba_resource_hints', 10, 2 );

/**
 * Determine whether the current or specified user is an EHBA student.
 * Uses Tutor LMS role and student enrollment as heuristics.
 *
 * @param int|null $user_id
 * @return bool
 */
function ehba_is_student( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return false;
    }

    if ( function_exists( 'tutor_utils' ) ) {
        $utils = tutor_utils();
        if ( method_exists( $utils, 'get_enrolled_courses' ) ) {
            $courses = $utils->get_enrolled_courses( $user_id );
            return ! empty( $courses );
        }
    }

    $user = get_userdata( $user_id );
    if ( $user && in_array( 'student', (array) $user->roles, true ) ) {
        return true;
    }

    return false;
}

/**
 * Determine whether the current or specified user is an EHBA instructor.
 * Supports Tutor LMS instructor capabilities and role checks.
 *
 * @param int|null $user_id
 * @return bool
 */
function ehba_is_instructor( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return false;
    }

    if ( current_user_can( 'manage_tutor_courses' ) || current_user_can( 'tutor_instructor' ) ) {
        return true;
    }

    $user = get_userdata( $user_id );
    if ( $user && in_array( 'instructor', (array) $user->roles, true ) ) {
        return true;
    }

    return false;
}

/**
 * Determine whether the current or specified user is an EHBA administrator.
 *
 * @param int|null $user_id
 * @return bool
 */
function ehba_is_admin( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return false;
    }
    return user_can( $user_id, 'manage_options' );
}

/**
 * Get the Tutor LMS course post type for the current installation.
 *
 * @return string
 */
function ehba_get_tutor_course_post_type() {
    if ( post_type_exists( 'courses' ) ) {
        return 'courses';
    }

    if ( post_type_exists( 'tutor_course' ) ) {
        return 'tutor_course';
    }

    return 'ehba_course';
}

/**
 * Detect the Tutor course category taxonomy.
 *
 * @return string|null
 */
function ehba_get_tutor_course_category_taxonomy() {
    $taxonomies = array( 'course_cat', 'course_category', 'courses_category', 'course_categories' );
    foreach ( $taxonomies as $taxonomy ) {
        if ( taxonomy_exists( $taxonomy ) ) {
            return $taxonomy;
        }
    }
    return null;
}

/**
 * Safely retrieve a Tutor course rating.
 *
 * @param int|null $course_id
 * @return string
 */
function ehba_get_tutor_course_rating( $course_id = null ) {
    $course_id = $course_id ? (int) $course_id : get_the_ID();
    if ( ! $course_id ) {
        return '';
    }

    if ( function_exists( 'tutor_utils' ) ) {
        $utils = tutor_utils();
        if ( method_exists( $utils, 'get_course_rate' ) ) {
            return $utils->get_course_rate( $course_id );
        }
        if ( method_exists( $utils, 'get_course_rating' ) ) {
            return $utils->get_course_rating( $course_id );
        }
    }

    return get_post_meta( $course_id, 'course_rating', true );
}

/**
 * Get a safe enrollment URL for a Tutor course.
 *
 * @param int|null $course_id
 * @return string
 */
function ehba_get_tutor_course_enroll_url( $course_id = null ) {
    $course_id = $course_id ? (int) $course_id : get_the_ID();
    if ( ! $course_id ) {
        return ''; 
    }

    if ( function_exists( 'tutor_utils' ) ) {
        $utils = tutor_utils();
        if ( method_exists( $utils, 'get_enroll_url' ) ) {
            return $utils->get_enroll_url( $course_id );
        }
        if ( method_exists( $utils, 'get_course_enroll_link' ) ) {
            return $utils->get_course_enroll_link( $course_id );
        }
    }

    return get_permalink( $course_id );
}

?>