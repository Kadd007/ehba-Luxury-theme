<?php
/**
 * Archive for EHBA Services
 * JetSmartFilters compatible wrapper
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;
get_header();

$post_type = ehba_get_dynamic_post_type( 'ehba_service', array( 'ehba_service', 'services' ) );
$service_filter_values = ehba_get_service_filter_values();
$service_search = get_search_query();
$service_category_terms = array();
if ( taxonomy_exists( 'service_category' ) ) {
    $terms = get_terms( array( 'taxonomy' => 'service_category', 'hide_empty' => false ) );
    $service_category_terms = is_wp_error( $terms ) ? array() : $terms;
}

$service_audience_terms = array();
if ( taxonomy_exists( 'service_audience' ) ) {
    $terms = get_terms( array( 'taxonomy' => 'service_audience', 'hide_empty' => false ) );
    $service_audience_terms = is_wp_error( $terms ) ? array() : $terms;
}
$show_native_filters = ! ehba_is_jetsmartfilters_active() || ! ehba_get_service_filter_shortcode();
$archive_url = post_type_archive_link( $post_type );

?>
<section class="ehba-section ehba-services-archive">
    <div class="ehba-container">
        <?php get_template_part( 'template-parts/global/breadcrumbs' ); ?>
        <header class="ehba-section-header">
            <h1><?php echo esc_html( post_type_archive_title( '', false ) ); ?></h1>
        </header>

        <?php if ( $show_native_filters ) : ?>
            <div class="ehba-service-filter-panel ehba-glass-panel">
                <form class="ehba-form ehba-search-form" method="get" action="<?php echo esc_url( $archive_url ); ?>">
                    <div class="ehba-grid ehba-service-filter-grid">
                        <div>
                            <label for="ehba-service-search"><?php esc_html_e( 'Search services', 'ehba-luxury-academy' ); ?></label>
                            <input id="ehba-service-search" class="ehba-search-input" type="search" name="s" value="<?php echo esc_attr( $service_search ); ?>" placeholder="<?php esc_attr_e( 'Search services, treatments and styles', 'ehba-luxury-academy' ); ?>" />
                        </div>
                        <div>
                            <label for="ehba-service-category"><?php esc_html_e( 'Service category', 'ehba-luxury-academy' ); ?></label>
                            <select id="ehba-service-category" name="service_category" class="ehba-form-control">
                                <option value=""><?php esc_html_e( 'All categories', 'ehba-luxury-academy' ); ?></option>
                                <?php foreach ( $service_category_terms as $term ) : ?>
                                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $service_filter_values['category'], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="ehba-service-audience"><?php esc_html_e( 'Audience', 'ehba-luxury-academy' ); ?></label>
                            <select id="ehba-service-audience" name="service_audience" class="ehba-form-control">
                                <option value=""><?php esc_html_e( 'All audiences', 'ehba-luxury-academy' ); ?></option>
                                <?php foreach ( $service_audience_terms as $term ) : ?>
                                    <option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $service_filter_values['audience'], $term->slug ); ?>><?php echo esc_html( $term->name ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="ehba-service-filter-actions">
                        <input type="hidden" name="post_type" value="<?php echo esc_attr( $post_type ); ?>" />
                        <button type="submit" class="ehba-button secondary"><?php esc_html_e( 'Filter', 'ehba-luxury-academy' ); ?></button>
                        <a class="ehba-button ghost" href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Reset', 'ehba-luxury-academy' ); ?></a>
                    </div>
                </form>
            </div>
        <?php else : ?>
            <?php ehba_render_service_filters(); ?>
        <?php endif; ?>

        <div class="ehba-search-summary">
            <?php
            if ( $service_search ) {
                printf( esc_html__( 'Showing services matching %s.', 'ehba-luxury-academy' ), '<strong>' . esc_html( $service_search ) . '</strong>' );
            } elseif ( $service_filter_values['category'] || $service_filter_values['audience'] ) {
                echo esc_html__( 'Filtered service results.', 'ehba-luxury-academy' );
            }
            ?>
        </div>

        <div class="ehba-filterable-services" data-post-type="<?php echo esc_attr( $post_type ); ?>">
            <div class="ehba-grid ehba-services-grid">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    <?php do_action( 'ehba_before_dynamic_card', get_post() ); ?>
                    <?php get_template_part( 'template-parts/cards/service-card' ); ?>
                    <?php do_action( 'ehba_after_dynamic_card', get_post() ); ?>
                <?php endwhile; else : ?>
                    <div class="ehba-no-results">
                        <p><?php esc_html_e( 'No services found. Try adjusting your search or filters.', 'ehba-luxury-academy' ); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ( function_exists( 'ehba_pagination' ) ) { ehba_pagination(); } ?>
    </div>
</section>

<?php get_footer();
