<?php
/**
 * EHBA community experience helpers.
 *
 * Builds role-aware community sections for students, clients and instructors using
 * existing Tutor LMS, membership, WooCommerce and FluentCRM integrations.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve the primary EHBA community role for a user.
 *
 * @param int|null $user_id User ID.
 * @return string
 */
function ehba_get_community_user_context( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    if ( ! $user_id ) {
        return 'visitor';
    }

    if ( ehba_is_instructor( $user_id ) ) {
        return 'instructor';
    }

    if ( ehba_is_student( $user_id ) ) {
        return 'student';
    }

    if ( ehba_is_premium_member( $user_id ) ) {
        return 'client';
    }

    if ( user_can( $user_id, 'read' ) ) {
        return 'client';
    }

    return 'visitor';
}

/**
 * Return structured community sections for a user context.
 *
 * @param int|null $user_id User ID.
 * @return array<int, array<string, mixed>>
 */
function ehba_get_community_sections( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    $context = ehba_get_community_user_context( $user_id );

    switch ( $context ) {
        case 'student':
            return ehba_get_student_community_sections( $user_id );
        case 'client':
            return ehba_get_client_community_sections( $user_id );
        case 'instructor':
            return ehba_get_instructor_community_sections( $user_id );
        default:
            return ehba_get_visitor_community_sections();
    }
}

/**
 * Build student-focused community sections.
 *
 * @param int $user_id User ID.
 * @return array<int, array<string, mixed>>
 */
function ehba_get_student_community_sections( $user_id ) {
    $student_courses = ehba_get_student_enrolled_courses( $user_id );
    $course_titles = array();
    $course_count = 0;

    foreach ( $student_courses as $course ) {
        $course_id = is_object( $course ) && isset( $course->ID ) ? (int) $course->ID : ( is_numeric( $course ) ? (int) $course : 0 );
        if ( ! $course_id ) {
            continue;
        }
        $course_count++;
        $course_titles[] = get_the_title( $course_id ) ?: sprintf( __( 'Course #%d', 'ehba-luxury-academy' ), $course_id );
    }

    $crm_context = 'student_registration';
    $crm_labels = function_exists( 'ehba_get_fluentcrm_context_labels' ) ? ehba_get_fluentcrm_context_labels( $crm_context ) : array( 'tags' => array(), 'lists' => array() );

    return array(
        array(
            'id' => 'graduate-community',
            'title' => esc_html__( 'Graduate community', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Connect with fellow graduates, share progress and stay close to EHBA events and career opportunities.', 'ehba-luxury-academy' ),
            'bullet' => sprintf( _n( '%d enrolled course', '%d enrolled courses', $course_count, 'ehba-luxury-academy' ), $course_count ),
            'cta_label' => esc_html__( 'View academy hub', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/courses/' ),
            'meta' => array(
                esc_html__( 'Tutor LMS-powered learning path', 'ehba-luxury-academy' ),
                esc_html__( 'Student-first updates', 'ehba-luxury-academy' ),
            ),
        ),
        array(
            'id' => 'exclusive-resources',
            'title' => esc_html__( 'Exclusive resources', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Your learning contents become the basis for tailored alumni resources, masterclass recaps and next-step recommendations.', 'ehba-luxury-academy' ),
            'items' => $course_titles,
            'cta_label' => esc_html__( 'Continue learning', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/student-dashboard/' ),
        ),
        array(
            'id' => 'events',
            'title' => esc_html__( 'Community events', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Upcoming masterclasses, salon clinics and student workshops are surfaced here as your learning journey evolves.', 'ehba-luxury-academy' ),
            'meta' => array(
                esc_html__( 'FluentCRM: Student registration', 'ehba-luxury-academy' ),
                implode( ', ', array_slice( $crm_labels['tags'], 0, 3 ) ),
            ),
            'cta_label' => esc_html__( 'Stay informed', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/contact/' ),
        ),
    );
}

/**
 * Build client-focused community sections.
 *
 * @param int $user_id User ID.
 * @return array<int, array<string, mixed>>
 */
function ehba_get_client_community_sections( $user_id ) {
    $premium_member = ehba_is_premium_member( $user_id );
    $order_count = 0;
    $offer_items = array();

    if ( ehba_is_woocommerce_active() && class_exists( 'WC_Order_Query' ) ) {
        $order_query = new WC_Order_Query( array(
            'customer_id' => $user_id,
            'limit' => 10,
            'orderby' => 'date',
            'order' => 'DESC',
        ) );
        $orders = $order_query->get_orders();
        $order_count = ! empty( $orders ) ? count( $orders ) : 0;
    }

    if ( ehba_is_woocommerce_active() ) {
        $sale_query = new WP_Query( array(
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => 3,
            'meta_query' => array(
                array(
                    'key' => '_sale_price',
                    'value' => '',
                    'compare' => '!=',
                ),
            ),
        ) );
        if ( $sale_query->have_posts() ) {
            while ( $sale_query->have_posts() ) {
                $sale_query->the_post();
                $offer_items[] = get_the_title();
            }
            wp_reset_postdata();
        }
    }

    $crm_context = 'newsletter';
    $crm_labels = function_exists( 'ehba_get_fluentcrm_context_labels' ) ? ehba_get_fluentcrm_context_labels( $crm_context ) : array( 'tags' => array(), 'lists' => array() );

    return array(
        array(
            'id' => 'vip-membership',
            'title' => esc_html__( 'VIP membership', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Return to EHBA with premium access, priority booking and tailored salon and academy recommendations.', 'ehba-luxury-academy' ),
            'bullet' => $premium_member ? esc_html__( 'Active premium membership', 'ehba-luxury-academy' ) : esc_html__( 'Membership access available', 'ehba-luxury-academy' ),
            'cta_label' => esc_html__( 'Manage access', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/my-account/' ),
            'meta' => array(
                esc_html__( 'Membership-aware journey', 'ehba-luxury-academy' ),
                esc_html__( 'Priority service access', 'ehba-luxury-academy' ),
            ),
        ),
        array(
            'id' => 'offers',
            'title' => esc_html__( 'Exclusive offers', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Your loyalty profile unlocks curated salon offers, academy bundles and product recommendations.', 'ehba-luxury-academy' ),
            'items' => $offer_items,
            'cta_label' => esc_html__( 'Browse shop', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/shop/' ),
        ),
        array(
            'id' => 'loyalty',
            'title' => esc_html__( 'Loyalty & retention', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'We use your booking and purchase history to surface meaningful rewards and follow-up recommendations.', 'ehba-luxury-academy' ),
            'bullet' => sprintf( _n( '%d recent order', '%d recent orders', $order_count, 'ehba-luxury-academy' ), $order_count ),
            'meta' => array(
                esc_html__( 'FluentCRM: newsletter journey', 'ehba-luxury-academy' ),
                implode( ', ', $crm_labels['tags'] ),
            ),
            'cta_label' => esc_html__( 'Book again', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/appointments/' ),
        ),
    );
}

/**
 * Build instructor-focused community sections.
 *
 * @param int $user_id User ID.
 * @return array<int, array<string, mixed>>
 */
function ehba_get_instructor_community_sections( $user_id ) {
    $course_count = count( ehba_get_instructor_courses( $user_id ) );
    $student_count = ehba_get_instructor_student_count( $user_id );
    $earnings = ehba_get_instructor_earnings_summary( $user_id );
    $crm_context = 'academy';
    $crm_labels = function_exists( 'ehba_get_fluentcrm_context_labels' ) ? ehba_get_fluentcrm_context_labels( $crm_context ) : array( 'tags' => array(), 'lists' => array() );

    return array(
        array(
            'id' => 'instructor-profiles',
            'title' => esc_html__( 'Instructor profiles', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Your teaching profile becomes part of a professional instructor community with visibility and recognition.', 'ehba-luxury-academy' ),
            'bullet' => sprintf( _n( '%d course published', '%d courses published', $course_count, 'ehba-luxury-academy' ), $course_count ),
            'cta_label' => esc_html__( 'View instructor hub', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/instructors/' ),
            'meta' => array(
                esc_html__( 'Tutor LMS instructor space', 'ehba-luxury-academy' ),
                esc_html__( 'Career-ready visibility', 'ehba-luxury-academy' ),
            ),
        ),
        array(
            'id' => 'recognition',
            'title' => esc_html__( 'Recognition', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Recognition is powered by student count, course volume and premium teaching outcomes.', 'ehba-luxury-academy' ),
            'bullet' => sprintf( _n( '%d student learning with you', '%d students learning with you', $student_count, 'ehba-luxury-academy' ), $student_count ),
            'meta' => array(
                esc_html__( 'Earnings insight', 'ehba-luxury-academy' ),
                $earnings['available'] ? sprintf( __( '%s%0.2f', 'ehba-luxury-academy' ), $earnings['currency'], $earnings['total'] ) : esc_html__( 'Earnings unavailable', 'ehba-luxury-academy' ),
            ),
            'cta_label' => esc_html__( 'Open dashboard', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/instructor-dashboard/' ),
        ),
        array(
            'id' => 'crm-connection',
            'title' => esc_html__( 'FluentCRM connection', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Your instructor community journey stays connected to the EHBA CRM through academy tags and lists.', 'ehba-luxury-academy' ),
            'meta' => array(
                esc_html__( 'CRM tags & lists', 'ehba-luxury-academy' ),
                implode( ', ', array_slice( $crm_labels['tags'], 0, 3 ) ),
            ),
            'cta_label' => esc_html__( 'View academy content', 'ehba-luxury-academy' ),
            'cta_url' => home_url( '/courses/' ),
        ),
    );
}

/**
 * Build a generic visitor community welcome experience.
 *
 * @return array<int, array<string, mixed>>
 */
function ehba_get_visitor_community_sections() {
    return array(
        array(
            'id' => 'join-community',
            'title' => esc_html__( 'Join the EHBA community', 'ehba-luxury-academy' ),
            'description' => esc_html__( 'Create an account to unlock student, client and instructor community experiences.', 'ehba-luxury-academy' ),
            'cta_label' => esc_html__( 'Create account', 'ehba-luxury-academy' ),
            'cta_url' => wp_registration_url(),
        ),
    );
}

/**
 * Render a role-aware community experience block.
 *
 * @param int|null $user_id User ID.
 * @return string HTML output.
 */
function ehba_render_community_sections( $user_id = null ) {
    $user_id = $user_id ? (int) $user_id : get_current_user_id();
    $sections = ehba_get_community_sections( $user_id );
    if ( empty( $sections ) ) {
        return '';
    }

    $context = ehba_get_community_user_context( $user_id );
    $title = 'student' === $context ? esc_html__( 'Your community experience', 'ehba-luxury-academy' ) : ( 'instructor' === $context ? esc_html__( 'Instructor community experience', 'ehba-luxury-academy' ) : ( 'client' === $context ? esc_html__( 'VIP client community', 'ehba-luxury-academy' ) : esc_html__( 'EHBA community journey', 'ehba-luxury-academy' ) ) );
    $description = 'student' === $context ? esc_html__( 'A premium student network built around learning, graduate growth and future opportunities.', 'ehba-luxury-academy' ) : ( 'instructor' === $context ? esc_html__( 'A professional space for instructor recognition, visibility and student connection.', 'ehba-luxury-academy' ) : ( 'client' === $context ? esc_html__( 'A loyalty-first experience for returning clients with priority access and tailored offers.', 'ehba-luxury-academy' ) : esc_html__( 'Create an account to access the EHBA community journey.', 'ehba-luxury-academy' ) ) );

    ob_start();
    ?>
    <section class="ehba-dashboard-card ehba-community-card" aria-label="<?php echo esc_attr( $title ); ?>">
        <div class="ehba-community-header">
            <div>
                <span class="eyebrow"><?php echo esc_html__( 'EHBA Community', 'ehba-luxury-academy' ); ?></span>
                <h3><?php echo esc_html( $title ); ?></h3>
                <p class="ehba-community-intro"><?php echo esc_html( $description ); ?></p>
            </div>
        </div>
        <div class="ehba-community-grid">
            <?php foreach ( $sections as $section ) : ?>
                <article class="ehba-card ehba-community-card-item" id="<?php echo esc_attr( $section['id'] ); ?>">
                    <div class="ehba-community-card-head">
                        <h4><?php echo esc_html( $section['title'] ); ?></h4>
                        <?php if ( ! empty( $section['bullet'] ) ) : ?>
                            <span class="ehba-community-badge"><?php echo esc_html( $section['bullet'] ); ?></span>
                        <?php endif; ?>
                    </div>
                    <p><?php echo esc_html( $section['description'] ); ?></p>
                    <?php if ( ! empty( $section['items'] ) && is_array( $section['items'] ) ) : ?>
                        <ul class="ehba-community-list">
                            <?php foreach ( $section['items'] as $item ) : ?>
                                <li><?php echo esc_html( $item ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <?php if ( ! empty( $section['meta'] ) && is_array( $section['meta'] ) ) : ?>
                        <div class="ehba-community-meta">
                            <?php foreach ( $section['meta'] as $meta_item ) : ?>
                                <span><?php echo esc_html( $meta_item ); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <?php if ( ! empty( $section['cta_label'] ) ) : ?>
                        <a class="ehba-button secondary" href="<?php echo esc_url( $section['cta_url'] ?? home_url( '/' ) ); ?>">
                            <?php echo esc_html( $section['cta_label'] ); ?>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
