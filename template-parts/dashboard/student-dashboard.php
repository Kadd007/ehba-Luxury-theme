<?php
/**
 * Student dashboard content section
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
$student_courses = ehba_get_student_enrolled_courses( $current_user->ID );
$certificates = ehba_get_user_certificates( $current_user->ID );
$average_progress = 0;
$course_ids = array();
if ( ! empty( $student_courses ) ) {
    $total_progress = 0;
    $course_count = 0;
    foreach ( $student_courses as $course ) {
        $course_id = is_object( $course ) && isset( $course->ID ) ? (int) $course->ID : ( is_numeric( $course ) ? (int) $course : 0 );
        if ( ! $course_id ) {
            continue;
        }
        $course_ids[] = $course_id;
        $course_count++;
        $total_progress += ehba_get_user_course_progress( $course_id, $current_user->ID );
    }
    if ( $course_count ) {
        $average_progress = (int) round( $total_progress / $course_count );
    }
}

$recommended_courses = array();
$recommended_query = null;
$recommended_args = array(
    'post_type' => ehba_get_tutor_course_post_type(),
    'post_status' => 'publish',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
);
if ( ! empty( $course_ids ) ) {
    $recommended_args['post__not_in'] = $course_ids;
}
$taxonomy = ehba_get_tutor_course_category_taxonomy();
if ( $taxonomy && ! empty( $course_ids ) ) {
    $term_ids = array();
    foreach ( $course_ids as $course_id ) {
        $course_terms = get_the_terms( $course_id, $taxonomy );
        if ( ! empty( $course_terms ) && ! is_wp_error( $course_terms ) ) {
            foreach ( $course_terms as $term ) {
                $term_ids[] = (int) $term->term_id;
            }
        }
    }
    $term_ids = array_values( array_unique( $term_ids ) );
    if ( ! empty( $term_ids ) ) {
        $recommended_args['tax_query'] = array(
            array(
                'taxonomy' => $taxonomy,
                'field' => 'term_id',
                'terms' => $term_ids,
                'operator' => 'IN',
            ),
        );
    }
}
$recommended_query = new WP_Query( $recommended_args );
if ( $recommended_query->have_posts() ) {
    while ( $recommended_query->have_posts() ) {
        $recommended_query->the_post();
        $recommended_courses[] = get_post();
    }
    wp_reset_postdata();
}

$upcoming_learning_items = array();
if ( ! empty( $student_courses ) ) {
    foreach ( $student_courses as $course ) {
        $course_id = is_object( $course ) && isset( $course->ID ) ? (int) $course->ID : ( is_numeric( $course ) ? (int) $course : 0 );
        if ( ! $course_id ) {
            continue;
        }
        $upcoming_learning_items[] = array(
            'id' => $course_id,
            'progress' => ehba_get_user_course_progress( $course_id, $current_user->ID ),
        );
    }
    usort( $upcoming_learning_items, function ( $a, $b ) {
        return $a['progress'] <=> $b['progress'];
    } );
}
$upcoming_learning_ids = array_slice( array_map( function ( $item ) { return (int) $item['id']; }, $upcoming_learning_items ), 0, 3 );
$upcoming_learning_query = null;
if ( ! empty( $upcoming_learning_ids ) ) {
    $upcoming_learning_query = new WP_Query( array(
        'post_type' => ehba_get_tutor_course_post_type(),
        'post__in' => $upcoming_learning_ids,
        'orderby' => 'post__in',
        'posts_per_page' => 3,
    ) );
}

$achievements = array();
if ( ! empty( $certificates ) ) {
    $achievements[] = array(
        'title' => sprintf( _n( '%d certificate earned', '%d certificates earned', count( $certificates ), 'ehba-luxury-academy' ), count( $certificates ) ),
        'description' => esc_html__( 'Your completed learning milestones are ready to download.', 'ehba-luxury-academy' ),
    );
}
if ( $average_progress >= 50 ) {
    $achievements[] = array(
        'title' => esc_html__( 'Momentum milestone', 'ehba-luxury-academy' ),
        'description' => esc_html__( 'You are building strong momentum with steady course progress.', 'ehba-luxury-academy' ),
    );
}
if ( $average_progress >= 80 ) {
    $achievements[] = array(
        'title' => esc_html__( 'Completion streak', 'ehba-luxury-academy' ),
        'description' => esc_html__( 'You are close to finishing your current learning path.', 'ehba-luxury-academy' ),
    );
}
?>
<div class="ehba-dashboard-layout">
    <aside class="ehba-dashboard-sidebar">
        <div class="ehba-dashboard-card ehba-dashboard-profile-card">
            <div class="ehba-dashboard-avatar"><?php echo get_avatar( $current_user->ID, 96 ); ?></div>
            <h2><?php echo esc_html( $current_user->display_name ); ?></h2>
            <p><?php echo esc_html( $current_user->user_email ); ?></p>
            <p class="ehba-dashboard-status"><?php esc_html_e( 'Student', 'ehba-luxury-academy' ); ?></p>
        </div>
        <div class="ehba-dashboard-card">
            <h3><?php esc_html_e( 'Account Summary', 'ehba-luxury-academy' ); ?></h3>
            <ul class="ehba-dashboard-summary-list">
                <li><span><?php esc_html_e( 'Active Courses', 'ehba-luxury-academy' ); ?></span><strong><?php echo esc_html( count( $student_courses ) ); ?></strong></li>
                <li><span><?php esc_html_e( 'Certificates', 'ehba-luxury-academy' ); ?></span><strong><?php echo esc_html( count( $certificates ) ); ?></strong></li>
                <li><span><?php esc_html_e( 'Average Progress', 'ehba-luxury-academy' ); ?></span><strong><?php echo esc_html( $average_progress . '%' ); ?></strong></li>
            </ul>
        </div>
    </aside>
    
    <main class="ehba-dashboard-main">
        <section class="ehba-dashboard-card ehba-dashboard-welcome-card">
            <div class="ehba-dashboard-welcome-content">
                <div>
                    <span class="eyebrow"><?php esc_html_e( 'EHBA Student Portal', 'ehba-luxury-academy' ); ?></span>
                    <h3><?php echo esc_html( sprintf( __( 'Welcome back, %s.', 'ehba-luxury-academy' ), $current_user->display_name ) ); ?></h3>
                    <p><?php esc_html_e( 'Your salon-ready learning path, certificates and next lessons are waiting for you.', 'ehba-luxury-academy' ); ?></p>
                </div>
                <div class="ehba-dashboard-quick-links">
                    <a class="ehba-button secondary" href="<?php echo esc_url( home_url( '/courses/' ) ); ?>"><?php esc_html_e( 'Browse Courses', 'ehba-luxury-academy' ); ?></a>
                    <a class="ehba-button primary" href="<?php echo esc_url( home_url( '/appointments/' ) ); ?>"><?php esc_html_e( 'Book Salon Visit', 'ehba-luxury-academy' ); ?></a>
                </div>
            </div>
        </section>
        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Learning Snapshot', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <div class="ehba-dashboard-summary-grid">
                <div class="ehba-dashboard-metric">
                    <span class="ehba-dashboard-metric-label"><?php esc_html_e( 'Active Courses', 'ehba-luxury-academy' ); ?></span>
                    <strong><?php echo esc_html( count( $student_courses ) ); ?></strong>
                </div>
                <div class="ehba-dashboard-metric">
                    <span class="ehba-dashboard-metric-label"><?php esc_html_e( 'Progress', 'ehba-luxury-academy' ); ?></span>
                    <strong><?php echo esc_html( $average_progress . '%' ); ?></strong>
                </div>
                <div class="ehba-dashboard-metric">
                    <span class="ehba-dashboard-metric-label"><?php esc_html_e( 'Certificates', 'ehba-luxury-academy' ); ?></span>
                    <strong><?php echo esc_html( count( $certificates ) ); ?></strong>
                </div>
            </div>
        </section>
        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Active Courses', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <?php if ( ! empty( $student_courses ) ) : ?>
                <div class="ehba-cards-grid ehba-dashboard-courses-grid">
                    <?php
                    $course_ids = array();
                    foreach ( $student_courses as $course ) {
                        if ( is_object( $course ) && isset( $course->ID ) ) {
                            $course_ids[] = (int) $course->ID;
                        } elseif ( is_numeric( $course ) ) {
                            $course_ids[] = (int) $course;
                        }
                    }
                    if ( ! empty( $course_ids ) ) :
                        $course_query = new WP_Query( array(
                            'post_type' => ehba_get_tutor_course_post_type(),
                            'post__in' => $course_ids,
                            'orderby' => 'post__in',
                            'posts_per_page' => -1,
                        ) );
                        if ( $course_query->have_posts() ) :
                            while ( $course_query->have_posts() ) : $course_query->the_post();
                                $progress = ehba_get_user_course_progress( get_the_ID(), $current_user->ID );
                                ?>
                                <article class="ehba-card ehba-dashboard-course-card">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <div class="ehba-dashboard-course-media"><?php the_post_thumbnail( 'ehba-course' ); ?></div>
                                    <?php endif; ?>
                                    <div class="ehba-card-body">
                                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                        <div class="ehba-progress-bar">
                                            <div class="ehba-progress-bar-fill" style="width:<?php echo esc_attr( $progress ); ?>%;"></div>
                                        </div>
                                        <span class="ehba-progress-label"><?php echo esc_html( $progress ); ?>% <?php esc_html_e( 'Complete', 'ehba-luxury-academy' ); ?></span>
                                        <a class="ehba-button secondary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Continue Course', 'ehba-luxury-academy' ); ?></a>
                                    </div>
                                </article>
                                <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                    endif;
                    ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e( 'You have not enrolled in any courses yet. Visit the academy to begin your next lesson.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </section>

        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Achievements', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <?php if ( ! empty( $achievements ) ) : ?>
                <ul class="ehba-dashboard-achievement-list">
                    <?php foreach ( $achievements as $achievement ) : ?>
                        <li>
                            <strong><?php echo esc_html( $achievement['title'] ); ?></strong>
                            <span><?php echo esc_html( $achievement['description'] ); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p><?php esc_html_e( 'Keep learning to unlock new milestones.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </section>

        <?php echo ehba_render_community_sections( $current_user->ID ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Upcoming Learning', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <?php if ( ! empty( $upcoming_learning_ids ) && $upcoming_learning_query instanceof WP_Query && $upcoming_learning_query->have_posts() ) : ?>
                <ul class="ehba-dashboard-upcoming-list">
                    <?php while ( $upcoming_learning_query->have_posts() ) : $upcoming_learning_query->the_post(); ?>
                        <?php $progress = ehba_get_user_course_progress( get_the_ID(), $current_user->ID ); ?>
                        <li>
                            <div>
                                <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                <p><?php echo esc_html( sprintf( __( 'Progress: %d%%', 'ehba-luxury-academy' ), $progress ) ); ?></p>
                            </div>
                            <a class="ehba-button secondary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Continue', 'ehba-luxury-academy' ); ?></a>
                        </li>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                </ul>
            <?php else : ?>
                <p><?php esc_html_e( 'Your next learning steps will appear here as soon as you enroll in a course.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </section>

        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Recommended Courses', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <?php if ( ! empty( $recommended_courses ) ) : ?>
                <div class="ehba-cards-grid ehba-dashboard-recommended-grid">
                    <?php foreach ( $recommended_courses as $course ) : ?>
                        <?php global $post; $post = $course; setup_postdata( $post ); ?>
                        <?php get_template_part( 'template-parts/academy/course-card' ); ?>
                    <?php endforeach; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e( 'Explore the academy to discover more learning experiences.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </section>

        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Recent Orders', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <?php if ( ehba_is_woocommerce_active() && class_exists( 'WC_Order_Query' ) ) : ?>
                <?php
                $order_query = new WC_Order_Query( array(
                    'customer_id' => $current_user->ID,
                    'limit' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC',
                ) );
                $orders = $order_query->get_orders();
                ?>
                <?php if ( ! empty( $orders ) ) : ?>
                    <ul class="ehba-order-list">
                        <?php foreach ( $orders as $order ) : ?>
                            <li>
                                <a href="<?php echo esc_url( $order->get_view_order_url() ); ?>">
                                    <?php echo esc_html( sprintf( '#%s', $order->get_order_number() ) ); ?>
                                </a>
                                <span><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <p><?php esc_html_e( 'No recent orders found. Your course purchases will appear here.', 'ehba-luxury-academy' ); ?></p>
                <?php endif; ?>
            <?php else : ?>
                <p><?php esc_html_e( 'Connect WooCommerce to show order history in your dashboard.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </section>

        <section class="ehba-dashboard-card">
            <div class="ehba-dashboard-card-header">
                <h3><?php esc_html_e( 'Certificates', 'ehba-luxury-academy' ); ?></h3>
            </div>
            <?php if ( ! empty( $certificates ) ) : ?>
                <div class="ehba-cards-grid ehba-certificates-grid">
                    <?php foreach ( $certificates as $certificate ) : ?>
                        <?php set_query_var( 'certificate', $certificate ); ?>
                        <?php get_template_part( 'template-parts/dashboard/certificate-card' ); ?>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p><?php esc_html_e( 'Once you complete a course, certificates will appear here.', 'ehba-luxury-academy' ); ?></p>
            <?php endif; ?>
        </section>
    </main>
</div>
