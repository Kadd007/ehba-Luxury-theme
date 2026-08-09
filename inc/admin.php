<?php
/**
 * Admin helper: organize EHBA menu and quick links
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the primary admin URL for a given EHBA admin area.
 *
 * @param string $key
 * @return string
 */
function ehba_get_admin_section_url( $key ) {
    $urls = array(
        'services' => admin_url( 'edit.php?post_type=ehba_service' ),
        'courses' => admin_url( post_type_exists( 'courses' ) ? 'edit.php?post_type=courses' : ( post_type_exists( 'tutor_course' ) ? 'edit.php?post_type=tutor_course' : 'edit.php' ) ),
        'students' => admin_url( 'users.php' ),
        'instructors' => admin_url( 'edit.php?post_type=ehba_instructor' ),
        'gallery' => admin_url( 'edit.php?post_type=ehba_gallery' ),
        'testimonials' => admin_url( 'edit.php?post_type=ehba_testimonial' ),
        'announcements' => admin_url( 'edit.php' ),
        'settings' => admin_url( 'customize.php' ),
        'enrollments' => admin_url( post_type_exists( 'courses' ) ? 'edit.php?post_type=courses' : ( post_type_exists( 'tutor_course' ) ? 'edit.php?post_type=tutor_course' : 'users.php' ) ),
        'reports' => admin_url( class_exists( 'WooCommerce' ) ? 'admin.php?page=wc-reports' : 'index.php' ),
    );

    return isset( $urls[ $key ] ) ? $urls[ $key ] : admin_url( 'index.php' );
}

function ehba_enqueue_admin_assets( $hook_suffix ) {
    $allowed_hooks = array(
        'toplevel_page_ehba-luxury-academy',
        'ehba-luxury-academy',
    );

    if ( ! in_array( $hook_suffix, $allowed_hooks, true ) ) {
        return;
    }

    wp_enqueue_style(
        'ehba-admin',
        get_template_directory_uri() . '/assets/css/ehba-admin.css',
        array(),
        EHBA_VERSION
    );
}
add_action( 'admin_enqueue_scripts', 'ehba_enqueue_admin_assets' );

/**
 * Count users who match one or more roles.
 *
 * @param array<int, string> $roles User roles.
 * @return int
 */
function ehba_count_users_by_roles( $roles ) {
    $roles = array_filter( array_map( 'sanitize_key', (array) $roles ) );
    if ( empty( $roles ) ) {
        return 0;
    }

    $user_ids = array();
    foreach ( $roles as $role ) {
        if ( ! role_exists( $role ) ) {
            continue;
        }

        $users = get_users( array(
            'role' => $role,
            'fields' => array( 'ID' ),
            'number' => 0,
        ) );

        foreach ( $users as $user ) {
            $user_ids[] = (int) $user->ID;
        }
    }

    return count( array_unique( $user_ids ) );
}

/**
 * Retrieve a lightweight summary of business metrics for the EHBA admin overview.
 *
 * @return array<string, array<string, mixed>>
 */
function ehba_get_admin_business_overview_data() {
    return ehba_get_cached_data( 'admin-business-overview', function () {
        $salon_bookings = 0;
    $booking_post_types = array( 'amelia_booking', 'amelya_booking', 'booking', 'ehba_booking' );
    foreach ( $booking_post_types as $post_type ) {
        if ( post_type_exists( $post_type ) ) {
            $count = wp_count_posts( $post_type );
            if ( ! empty( $count->publish ) ) {
                $salon_bookings = (int) $count->publish;
                break;
            }
        }
    }

    $service_posts = array();
    if ( post_type_exists( 'ehba_service' ) ) {
        $service_query = new WP_Query( array(
            'post_type' => 'ehba_service',
            'post_status' => 'publish',
            'posts_per_page' => 3,
            'orderby' => 'modified',
            'order' => 'DESC',
        ) );

        if ( $service_query->have_posts() ) {
            while ( $service_query->have_posts() ) {
                $service_query->the_post();
                $service_posts[] = array(
                    'title' => get_the_title(),
                    'url' => get_edit_post_link( get_the_ID(), 'raw' ),
                );
            }
            wp_reset_postdata();
        }
    }

    $academy_students = ehba_count_users_by_roles( array( 'student', 'tutor_student' ) );
    $academy_enrollments = 0;
    if ( function_exists( 'tutor_utils' ) ) {
        $utils = tutor_utils();
        if ( method_exists( $utils, 'get_total_enrolled_students' ) ) {
            $academy_enrollments = (int) $utils->get_total_enrolled_students();
        }
    }

    $academy_course_post_type = ehba_get_tutor_course_post_type();
    $academy_courses = 0;
    if ( post_type_exists( $academy_course_post_type ) ) {
        $academy_courses = (int) wp_count_posts( $academy_course_post_type )->publish;
    }

    $shop_orders = 0;
    $shop_sales = 0;
    if ( class_exists( 'WC_Order_Query' ) ) {
        $order_query = new WC_Order_Query( array(
            'limit' => -1,
            'return' => 'ids',
            'status' => array( 'wc-completed', 'wc-processing', 'wc-on-hold' ),
        ) );
        $orders = $order_query->get_orders();
        $shop_orders = count( $orders );

        foreach ( $orders as $order_id ) {
            if ( function_exists( 'wc_get_order' ) ) {
                $order = wc_get_order( $order_id );
                if ( $order ) {
                    $shop_sales += (float) $order->get_total();
                }
            }
        }
    }

    $crm_leads = ehba_count_users_by_roles( array( 'subscriber' ) );
    $crm_campaigns = 0;
    $campaign_post_types = array( 'fluentcrm_campaign', 'fluent_campaign', 'campaign', 'ehba_campaign' );
    foreach ( $campaign_post_types as $post_type ) {
        if ( post_type_exists( $post_type ) ) {
            $count = wp_count_posts( $post_type );
            if ( ! empty( $count->publish ) ) {
                $crm_campaigns = (int) $count->publish;
                break;
            }
        }
    }

    $shop_currency = '$';
    if ( function_exists( 'get_woocommerce_currency_symbol' ) ) {
        $shop_currency = get_woocommerce_currency_symbol();
    } elseif ( function_exists( 'get_woocommerce_currency' ) ) {
        $shop_currency = get_woocommerce_currency();
    }

        return array(
            'salon' => array(
                'bookings' => $salon_bookings,
                'services' => $service_posts,
            ),
            'academy' => array(
                'students' => $academy_students,
                'enrollments' => $academy_enrollments,
                'courses' => $academy_courses,
            ),
            'shop' => array(
                'orders' => $shop_orders,
                'sales' => $shop_sales,
                'currency' => $shop_currency,
            ),
            'crm' => array(
                'leads' => $crm_leads,
                'campaigns' => $crm_campaigns,
            ),
        );
    }, 300 );
}

/**
 * Render the EHBA admin business overview.
 *
 * @return string
 */
function ehba_render_admin_business_overview() {
    $data = ehba_get_admin_business_overview_data();
    $scalability = ehba_get_scalability_readiness();
    ob_start();
    ?>
    <div class="ehba-admin-overview">
        <div class="ehba-admin-overview__intro">
            <h2><?php esc_html_e( 'Business overview', 'ehba-luxury-academy' ); ?></h2>
            <p><?php esc_html_e( 'Monitor salon activity, academy momentum, shop performance and CRM health from a single admin view.', 'ehba-luxury-academy' ); ?></p>
        </div>
        <div class="ehba-admin-overview__grid">
            <section class="ehba-admin-overview__card">
                <div class="ehba-admin-overview__card-head">
                    <h3><?php esc_html_e( 'Salon', 'ehba-luxury-academy' ); ?></h3>
                    <p><?php esc_html_e( 'Bookings and service momentum', 'ehba-luxury-academy' ); ?></p>
                </div>
                <div class="ehba-admin-overview__metrics">
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Bookings', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $data['salon']['bookings'] ) ); ?></strong>
                    </article>
                    <article class="ehba-admin-overview__metric ehba-admin-overview__metric--list">
                        <span><?php esc_html_e( 'Popular services', 'ehba-luxury-academy' ); ?></span>
                        <?php if ( ! empty( $data['salon']['services'] ) ) : ?>
                            <ul>
                                <?php foreach ( $data['salon']['services'] as $service ) : ?>
                                    <li>
                                        <?php if ( ! empty( $service['url'] ) ) : ?>
                                            <a href="<?php echo esc_url( $service['url'] ); ?>">
                                                <?php echo esc_html( $service['title'] ); ?>
                                            </a>
                                        <?php else : ?>
                                            <?php echo esc_html( $service['title'] ); ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p><?php esc_html_e( 'Publish salon services to surface them here.', 'ehba-luxury-academy' ); ?></p>
                        <?php endif; ?>
                    </article>
                </div>
            </section>

            <section class="ehba-admin-overview__card">
                <div class="ehba-admin-overview__card-head">
                    <h3><?php esc_html_e( 'Academy', 'ehba-luxury-academy' ); ?></h3>
                    <p><?php esc_html_e( 'Student growth and course activity', 'ehba-luxury-academy' ); ?></p>
                </div>
                <div class="ehba-admin-overview__metrics">
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Students', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $data['academy']['students'] ) ); ?></strong>
                    </article>
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Enrollments', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $data['academy']['enrollments'] ) ); ?></strong>
                    </article>
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Courses', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $data['academy']['courses'] ) ); ?></strong>
                    </article>
                </div>
            </section>

            <section class="ehba-admin-overview__card">
                <div class="ehba-admin-overview__card-head">
                    <h3><?php esc_html_e( 'Shop', 'ehba-luxury-academy' ); ?></h3>
                    <p><?php esc_html_e( 'Orders and revenue', 'ehba-luxury-academy' ); ?></p>
                </div>
                <div class="ehba-admin-overview__metrics">
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Orders', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $data['shop']['orders'] ) ); ?></strong>
                    </article>
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Sales', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( $data['shop']['currency'] . number_format_i18n( $data['shop']['sales'], 2 ) ); ?></strong>
                    </article>
                </div>
            </section>

            <section class="ehba-admin-overview__card">
                <div class="ehba-admin-overview__card-head">
                    <h3><?php esc_html_e( 'CRM', 'ehba-luxury-academy' ); ?></h3>
                    <p><?php esc_html_e( 'Leads and campaigns', 'ehba-luxury-academy' ); ?></p>
                </div>
                <div class="ehba-admin-overview__metrics">
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Leads', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $data['crm']['leads'] ) ); ?></strong>
                    </article>
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Campaigns', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $data['crm']['campaigns'] ) ); ?></strong>
                    </article>
                </div>
            </section>

            <section class="ehba-admin-overview__card">
                <div class="ehba-admin-overview__card-head">
                    <h3><?php esc_html_e( 'Scalability readiness', 'ehba-luxury-academy' ); ?></h3>
                    <p><?php esc_html_e( 'Architecture supports future growth without overhauling the system.', 'ehba-luxury-academy' ); ?></p>
                </div>
                <div class="ehba-admin-overview__metrics">
                    <article class="ehba-admin-overview__metric">
                        <span><?php esc_html_e( 'Locations', 'ehba-luxury-academy' ); ?></span>
                        <strong><?php echo esc_html( number_format_i18n( $scalability['location_count'] ) ); ?></strong>
                    </article>
                    <article class="ehba-admin-overview__metric ehba-admin-overview__metric--list">
                        <span><?php esc_html_e( 'Readiness checks', 'ehba-luxury-academy' ); ?></span>
                        <ul>
                            <li><?php echo esc_html( $scalability['multi_instructor_ready'] ? __( 'Multi-instructor ready', 'ehba-luxury-academy' ) : __( 'Instructor expansion pending', 'ehba-luxury-academy' ) ); ?></li>
                            <li><?php echo esc_html( $scalability['multi_location_ready'] ? __( 'Multi-location ready', 'ehba-luxury-academy' ) : __( 'Location structure pending', 'ehba-luxury-academy' ) ); ?></li>
                            <li><?php echo esc_html( $scalability['high_volume_ready'] ? __( 'High-volume ready', 'ehba-luxury-academy' ) : __( 'Performance hardening pending', 'ehba-luxury-academy' ) ); ?></li>
                        </ul>
                    </article>
                </div>
            </section>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

function ehba_admin_menu() {
    if ( ! current_user_can( 'edit_posts' ) ) {
        return;
    }

    $cap = 'edit_posts';
    $parent_slug = 'ehba-luxury-academy';

    add_menu_page(
        __( 'EHBA', 'ehba-luxury-academy' ),
        __( 'EHBA', 'ehba-luxury-academy' ),
        $cap,
        $parent_slug,
        'ehba_admin_dashboard_callback',
        'dashicons-businessperson',
        56
    );

    add_submenu_page( $parent_slug, __( 'Overview', 'ehba-luxury-academy' ), __( 'Overview', 'ehba-luxury-academy' ), $cap, $parent_slug, 'ehba_admin_dashboard_callback' );
    add_submenu_page( $parent_slug, __( 'Services', 'ehba-luxury-academy' ), __( 'Services', 'ehba-luxury-academy' ), $cap, 'edit.php?post_type=ehba_service' );
    add_submenu_page( $parent_slug, __( 'Courses', 'ehba-luxury-academy' ), __( 'Courses', 'ehba-luxury-academy' ), $cap, 'edit.php?post_type=' . ( post_type_exists( 'courses' ) ? 'courses' : ( post_type_exists( 'tutor_course' ) ? 'tutor_course' : 'page' ) ) );
    add_submenu_page( $parent_slug, __( 'Students', 'ehba-luxury-academy' ), __( 'Students', 'ehba-luxury-academy' ), 'list_users', 'users.php' );
    add_submenu_page( $parent_slug, __( 'Instructors', 'ehba-luxury-academy' ), __( 'Instructors', 'ehba-luxury-academy' ), $cap, 'edit.php?post_type=ehba_instructor' );
    add_submenu_page( $parent_slug, __( 'Gallery', 'ehba-luxury-academy' ), __( 'Gallery', 'ehba-luxury-academy' ), $cap, 'edit.php?post_type=ehba_gallery' );
    add_submenu_page( $parent_slug, __( 'Testimonials', 'ehba-luxury-academy' ), __( 'Testimonials', 'ehba-luxury-academy' ), $cap, 'edit.php?post_type=ehba_testimonial' );
    add_submenu_page( $parent_slug, __( 'Announcements', 'ehba-luxury-academy' ), __( 'Announcements', 'ehba-luxury-academy' ), $cap, 'edit.php' );
    add_submenu_page( $parent_slug, __( 'Enrollments', 'ehba-luxury-academy' ), __( 'Enrollments', 'ehba-luxury-academy' ), $cap, 'edit.php?post_type=' . ( post_type_exists( 'courses' ) ? 'courses' : ( post_type_exists( 'tutor_course' ) ? 'tutor_course' : 'page' ) ) );
    add_submenu_page( $parent_slug, __( 'Reports', 'ehba-luxury-academy' ), __( 'Reports', 'ehba-luxury-academy' ), 'manage_options', class_exists( 'WooCommerce' ) ? 'wc-reports' : 'index.php' );
    add_submenu_page( $parent_slug, __( 'General Settings', 'ehba-luxury-academy' ), __( 'General Settings', 'ehba-luxury-academy' ), 'manage_options', 'customize.php' );
}
add_action( 'admin_menu', 'ehba_admin_menu', 50 );

function ehba_admin_dashboard_callback() {
    if ( ! current_user_can( 'edit_posts' ) ) {
        return;
    }

    echo '<div class="wrap ehba-admin-dashboard">';
    echo '<h1>' . esc_html__( 'EHBA content management', 'ehba-luxury-academy' ) . '</h1>';
    echo '<p>' . esc_html__( 'Manage services, dynamic content, instructors, galleries, and the Academy layer from one place while keeping Tutor LMS, Amelia, and WooCommerce as the system of record.', 'ehba-luxury-academy' ) . '</p>';
    echo '<div class="ehba-admin-quick-links">';
    echo '<ul>';
    echo '<li><a href="' . esc_url( ehba_get_admin_section_url( 'services' ) ) . '">' . esc_html__( 'Services', 'ehba-luxury-academy' ) . '</a></li>';
    echo '<li><a href="' . esc_url( ehba_get_admin_section_url( 'courses' ) ) . '">' . esc_html__( 'Courses', 'ehba-luxury-academy' ) . '</a></li>';
    echo '<li><a href="' . esc_url( ehba_get_admin_section_url( 'students' ) ) . '">' . esc_html__( 'Students', 'ehba-luxury-academy' ) . '</a></li>';
    echo '<li><a href="' . esc_url( ehba_get_admin_section_url( 'instructors' ) ) . '">' . esc_html__( 'Instructors', 'ehba-luxury-academy' ) . '</a></li>';
    echo '<li><a href="' . esc_url( ehba_get_admin_section_url( 'gallery' ) ) . '">' . esc_html__( 'Gallery', 'ehba-luxury-academy' ) . '</a></li>';
    echo '<li><a href="' . esc_url( ehba_get_admin_section_url( 'testimonials' ) ) . '">' . esc_html__( 'Testimonials', 'ehba-luxury-academy' ) . '</a></li>';
    echo '<li><a href="' . esc_url( ehba_get_admin_section_url( 'settings' ) ) . '">' . esc_html__( 'General Settings', 'ehba-luxury-academy' ) . '</a></li>';
    echo '</ul>';
    echo '</div>';
    echo ehba_render_admin_business_overview();
    echo '</div>';
}

/**
 * Add admin columns to EHBA content types for easier maintenance.
 */
function ehba_admin_columns() {
    add_filter( 'manage_ehba_service_posts_columns', 'ehba_service_admin_columns' );
    add_action( 'manage_ehba_service_posts_custom_column', 'ehba_render_service_admin_column', 10, 2 );

    add_filter( 'manage_ehba_instructor_posts_columns', 'ehba_instructor_admin_columns' );
    add_action( 'manage_ehba_instructor_posts_custom_column', 'ehba_render_instructor_admin_column', 10, 2 );

    add_filter( 'manage_ehba_gallery_posts_columns', 'ehba_gallery_admin_columns' );
    add_action( 'manage_ehba_gallery_posts_custom_column', 'ehba_render_gallery_admin_column', 10, 2 );

    add_filter( 'manage_ehba_testimonial_posts_columns', 'ehba_testimonial_admin_columns' );
    add_action( 'manage_ehba_testimonial_posts_custom_column', 'ehba_render_testimonial_admin_column', 10, 2 );
}
add_action( 'admin_init', 'ehba_admin_columns' );

function ehba_service_admin_columns( $columns ) {
    $columns['ehba_service_price'] = __( 'Price', 'ehba-luxury-academy' );
    $columns['ehba_service_duration'] = __( 'Duration', 'ehba-luxury-academy' );
    $columns['ehba_amelia_service_id'] = __( 'Amelia Ref', 'ehba-luxury-academy' );
    return $columns;
}

function ehba_render_service_admin_column( $column, $post_id ) {
    switch ( $column ) {
        case 'ehba_service_price':
            echo esc_html( get_post_meta( $post_id, 'service_price', true ) );
            break;
        case 'ehba_service_duration':
            echo esc_html( get_post_meta( $post_id, 'service_duration', true ) );
            break;
        case 'ehba_amelia_service_id':
            echo esc_html( get_post_meta( $post_id, '_ehba_amelia_service_id', true ) );
            break;
    }
}

function ehba_instructor_admin_columns( $columns ) {
    $columns['ehba_instructor_role'] = __( 'Role', 'ehba-luxury-academy' );
    $columns['ehba_instructor_specialty'] = __( 'Specialty', 'ehba-luxury-academy' );
    return $columns;
}

function ehba_render_instructor_admin_column( $column, $post_id ) {
    switch ( $column ) {
        case 'ehba_instructor_role':
            echo esc_html( get_post_meta( $post_id, 'instructor_position', true ) ?: __( 'Instructor', 'ehba-luxury-academy' ) );
            break;
        case 'ehba_instructor_specialty':
            $terms = get_the_terms( $post_id, 'instructor_specialty' );
            if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                $labels = array();
                foreach ( $terms as $term ) {
                    $labels[] = esc_html( $term->name );
                }
                echo esc_html( implode( ', ', $labels ) );
            }
            break;
    }
}

function ehba_gallery_admin_columns( $columns ) {
    $columns['ehba_gallery_preview'] = __( 'Preview', 'ehba-luxury-academy' );
    return $columns;
}

function ehba_render_gallery_admin_column( $column, $post_id ) {
    if ( 'ehba_gallery_preview' === $column ) {
        $images = get_post_meta( $post_id, 'gallery_images', true );
        if ( ! empty( $images ) ) {
            $thumb_id = is_array( $images ) ? (int) $images[0] : (int) $images;
            if ( $thumb_id ) {
                echo wp_get_attachment_image( $thumb_id, array( 48, 48 ), true, array( 'style' => 'max-width:48px;height:auto;border-radius:4px;' ) );
            }
        }
    }
}

function ehba_testimonial_admin_columns( $columns ) {
    $columns['ehba_testimonial_rating'] = __( 'Rating', 'ehba-luxury-academy' );
    return $columns;
}

function ehba_render_testimonial_admin_column( $column, $post_id ) {
    if ( 'ehba_testimonial_rating' === $column ) {
        $rating = get_post_meta( $post_id, 'rating', true );
        echo esc_html( $rating ? $rating . '/5' : __( 'Not rated', 'ehba-luxury-academy' ) );
    }
}

/**
 * Add contextual help text to EHBA admin edit screens for JetEngine-compatible fields.
 *
 * @return void
 */
function ehba_admin_content_help() {
    $screen = get_current_screen();
    if ( ! $screen ) {
        return;
    }

    $valid_screens = array( 'edit-ehba_service', 'edit-ehba_instructor', 'edit-ehba_gallery', 'edit-ehba_testimonial' );
    if ( ! in_array( $screen->id, $valid_screens, true ) ) {
        return;
    }

    $content = '<p>' . esc_html__( 'EHBA content fields are intentionally JetEngine-friendly and can be maintained directly in the admin without editing PHP. Use the service Amelia reference for real appointment routing, and preserve the primary plugin systems as the data source of truth.', 'ehba-luxury-academy' ) . '</p>';
    $content .= '<p><strong>' . esc_html__( 'Key fields:', 'ehba-luxury-academy' ) . '</strong> ' . esc_html__( 'Service price, duration, Amelia ID, gallery, instructor specialty, testimonial rating, and gallery preview.', 'ehba-luxury-academy' ) . '</p>';

    $screen->add_help_tab( array(
        'id' => 'ehba_content_field_guide',
        'title' => __( 'EHBA field guide', 'ehba-luxury-academy' ),
        'content' => $content,
    ) );
}
add_action( 'current_screen', 'ehba_admin_content_help' );
