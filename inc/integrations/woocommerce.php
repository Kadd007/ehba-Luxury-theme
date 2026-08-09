<?php
/**
 * WooCommerce compatibility hooks
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'ehba_woocommerce_setup' ) ) {
    function ehba_woocommerce_setup() {
        if ( class_exists( 'WooCommerce' ) ) {
            add_theme_support( 'woocommerce' );
            add_theme_support( 'wc-product-gallery-zoom' );
            add_theme_support( 'wc-product-gallery-lightbox' );
            add_theme_support( 'wc-product-gallery-slider' );
        }
    }
    add_action( 'after_setup_theme', 'ehba_woocommerce_setup' );
}

if ( ! function_exists( 'ehba_woocommerce_body_class' ) ) {
    function ehba_woocommerce_body_class( $classes ) {
        if ( class_exists( 'WooCommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() || is_product() ) ) {
            $classes[] = 'ehba-woocommerce-page';
        }

        return $classes;
    }
    add_filter( 'body_class', 'ehba_woocommerce_body_class' );
}

if ( ! function_exists( 'ehba_woocommerce_wrapper_start' ) ) {
    function ehba_woocommerce_wrapper_start() {
        echo '<main id="main" class="site-main ehba-woocommerce-main"><section class="ehba-section ehba-woocommerce-section"><div class="ehba-container ehba-woocommerce-container">';
    }
}

if ( ! function_exists( 'ehba_woocommerce_wrapper_end' ) ) {
    function ehba_woocommerce_wrapper_end() {
        echo '</div></section></main>';
    }
}

if ( class_exists( 'WooCommerce' ) ) {
    remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
    remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
    remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
    add_action( 'woocommerce_before_main_content', 'ehba_woocommerce_breadcrumb', 5 );
    add_action( 'woocommerce_before_main_content', 'ehba_woocommerce_wrapper_start', 10 );
    add_action( 'woocommerce_after_main_content', 'ehba_woocommerce_wrapper_end', 10 );
    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
    add_action( 'woocommerce_after_single_product_summary', 'ehba_woocommerce_product_business_connection', 25 );
    add_action( 'woocommerce_before_shop_loop', 'ehba_render_shop_filter_panel', 5 );
    add_action( 'woocommerce_before_single_product', 'ehba_render_product_page_breadcrumbs', 5 );
    add_action( 'woocommerce_before_single_product_summary', 'ehba_product_single_layout_start', 1 );
    add_action( 'woocommerce_before_single_product_summary', 'ehba_product_single_layout_split', 25 );
    add_action( 'woocommerce_single_product_summary', 'ehba_product_single_layout_end', 100 );
    add_action( 'woocommerce_single_product_summary', 'ehba_render_product_category_labels', 2 );
    add_action( 'woocommerce_after_single_product_summary', 'ehba_render_product_detail_panels', 5 );
}

if ( ! function_exists( 'ehba_woocommerce_breadcrumb' ) ) {
    function ehba_woocommerce_breadcrumb() {
        if ( ! function_exists( 'ehba_display_breadcrumbs' ) ) {
            return;
        }

        ehba_display_breadcrumbs();
    }
}

if ( ! function_exists( 'ehba_woocommerce_product_business_connection' ) ) {
    function ehba_woocommerce_product_business_connection() {
        if ( ! function_exists( 'wc_get_product' ) ) {
            return;
        }

        global $product;
        if ( ! $product || ! is_object( $product ) ) {
            return;
        }

        $product_id = absint( $product->get_id() );
        if ( ! $product_id ) {
            return;
        }

        $category_names = function_exists( 'ehba_get_product_beauty_category_names' ) ? ehba_get_product_beauty_category_names( $product_id ) : array();

        if ( empty( $category_names ) && ! function_exists( 'ehba_render_business_recommendations' ) ) {
            return;
        }

        if ( ! empty( $category_names ) ) {
            echo '<section class="ehba-section ehba-product-business-categories"><div class="ehba-container">';
            echo '<div class="ehba-section-header">';
            echo '<h2 class="title">' . esc_html__( 'Beauty categories', 'ehba-luxury-academy' ) . '</h2>';
            echo '<p class="description">' . esc_html__( 'Browse the beauty categories that connect this product to services and academy content.', 'ehba-luxury-academy' ) . '</p>';
            echo '</div>';
            echo '<div class="ehba-product-categories ehba-grid row-3">';
            foreach ( $category_names as $category_name ) {
                echo '<span class="ehba-badge secondary">' . esc_html( $category_name ) . '</span>';
            }
            echo '</div>';
            echo '</div></section>';
        }

        if ( function_exists( 'ehba_render_business_recommendations' ) ) {
            ehba_render_business_recommendations( $product_id, 'product' );
        }
    }
}

if ( ! function_exists( 'ehba_render_shop_filter_panel' ) ) {
    function ehba_render_shop_filter_panel() {
        if ( ! function_exists( 'is_shop' ) || ( ! is_shop() && ! is_product_taxonomy() && ! is_product_tag() ) ) {
            return;
        }

        $term = get_queried_object();
        $current_term_id = ( is_a( $term, 'WP_Term' ) ? absint( $term->term_id ) : 0 );
        $categories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'parent'     => 0,
            'orderby'    => 'name',
            'order'      => 'ASC',
            'number'     => 10,
        ) );

        echo '<section class="ehba-section ehba-shop-filter-section"><div class="ehba-container">';
        echo '<div class="ehba-shop-filter-panel ehba-glass-panel">';
        echo '<div class="ehba-shop-filter-grid">';
        echo '<div class="ehba-shop-filter-copy">';
        echo '<span class="eyebrow">' . esc_html__( 'Beauty Boutique', 'ehba-luxury-academy' ) . '</span>';
        echo '<h2 class="title">' . esc_html__( 'Find your perfect beauty formula', 'ehba-luxury-academy' ) . '</h2>';
        echo '<p class="description">' . esc_html( ehba_get_business_content( 'shop', 'categories_intro' ) ) . '</p>';
        $all_products_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : esc_url( site_url( '/shop' ) );
        echo '<a href="' . esc_url( $all_products_url ) . '" class="ehba-shop-category-link' . ( ! $current_term_id ? ' is-active' : '' ) . '">' . esc_html__( 'All products', 'ehba-luxury-academy' ) . '</a>';
        if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) {
            foreach ( $categories as $category ) {
                echo '<a href="' . esc_url( get_term_link( $category ) ) . '" class="ehba-shop-category-link' . ( intval( $category->term_id ) === $current_term_id ? ' is-active' : '' ) . '">' . esc_html( $category->name ) . '</a>';
            }
        }
        echo '</div>';
        echo '</div>';
        echo '<div class="ehba-shop-filter-actions">';
        echo '<form role="search" method="get" class="ehba-form ehba-shop-search-form" action="' . esc_url( home_url( '/' ) ) . '">';
        echo '<label class="screen-reader-text" for="ehba-shop-search">' . esc_html__( 'Search products', 'ehba-luxury-academy' ) . '</label>';
        echo '<input id="ehba-shop-search" class="ehba-search-input" type="search" name="s" value="' . esc_attr( get_search_query() ) . '" placeholder="' . esc_attr__( 'Search premium products', 'ehba-luxury-academy' ) . '" />';
        echo '<input type="hidden" name="post_type" value="product" />';
        echo '<button type="submit" class="ehba-button secondary">' . esc_html__( 'Search', 'ehba-luxury-academy' ) . '</button>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
        echo '</div></section>';
    }
}

if ( ! function_exists( 'ehba_render_product_page_breadcrumbs' ) ) {
    function ehba_render_product_page_breadcrumbs() {
        if ( function_exists( 'ehba_display_breadcrumbs' ) ) {
            echo '<div class="ehba-product-breadcrumbs">';
            ehba_display_breadcrumbs();
            echo '</div>';
        }
    }
}

if ( ! function_exists( 'ehba_product_single_layout_start' ) ) {
    function ehba_product_single_layout_start() {
        echo '<div class="ehba-product-single-wrap">';
        echo '<div class="ehba-product-single-grid">';
        echo '<div class="ehba-product-visual">';
    }
}

if ( ! function_exists( 'ehba_product_single_layout_split' ) ) {
    function ehba_product_single_layout_split() {
        echo '</div>';
        echo '<div class="ehba-product-hero-summary">';
    }
}

if ( ! function_exists( 'ehba_product_single_layout_end' ) ) {
    function ehba_product_single_layout_end() {
        echo '</div></div></div>';
    }
}

if ( ! function_exists( 'ehba_render_product_category_labels' ) ) {
    function ehba_render_product_category_labels() {
        if ( ! function_exists( 'wc_get_product_category_list' ) ) {
            return;
        }

        global $product;
        if ( ! $product || ! is_object( $product ) ) {
            return;
        }

        $category_list = wc_get_product_category_list( $product->get_id(), ', ', '<div class="ehba-product-categories">', '</div>' );
        if ( $category_list ) {
            echo $category_list;
        }
    }
}

if ( ! function_exists( 'ehba_get_product_benefit_points' ) ) {
    function ehba_get_product_benefit_points( $product_id ) {
        $product_id = absint( $product_id );
        if ( ! $product_id ) {
            return array();
        }

        $meta_keys = array( 'product_benefits', 'ehba_product_benefits', 'benefits' );
        foreach ( $meta_keys as $meta_key ) {
            $benefits = get_post_meta( $product_id, $meta_key, true );
            if ( empty( $benefits ) ) {
                continue;
            }
            if ( is_array( $benefits ) ) {
                return array_values( array_filter( array_map( 'sanitize_text_field', $benefits ) ) );
            }
            $points = preg_split( '/\r?\n|\|/', sanitize_text_field( wp_unslash( $benefits ) ) );
            $points = array_filter( array_map( 'trim', $points ) );
            if ( ! empty( $points ) ) {
                return array_values( $points );
            }
        }

        $excerpt = wp_strip_all_tags( get_post_field( 'post_excerpt', $product_id ) );
        if ( $excerpt ) {
            return array( wp_trim_words( $excerpt, 18, '...' ) );
        }

        return array();
    }
}

if ( ! function_exists( 'ehba_get_product_usage_instructions' ) ) {
    function ehba_get_product_usage_instructions( $product_id ) {
        $product_id = absint( $product_id );
        if ( ! $product_id ) {
            return '';
        }

        $meta_keys = array( 'product_usage_instructions', 'ehba_product_usage_instructions', 'usage_instructions' );
        foreach ( $meta_keys as $meta_key ) {
            $instructions = get_post_meta( $product_id, $meta_key, true );
            if ( empty( $instructions ) ) {
                continue;
            }
            return wp_kses_post( wpautop( trim( wp_kses_post( $instructions ) ) ) );
        }

        $content = wp_strip_all_tags( get_post_field( 'post_content', $product_id ) );
        if ( $content ) {
            return wp_kses_post( wpautop( wp_trim_words( $content, 40, '...' ) ) );
        }

        return '';
    }
}

if ( ! function_exists( 'ehba_render_product_detail_panels' ) ) {
    function ehba_render_product_detail_panels() {
        if ( ! is_product() || ! function_exists( 'wc_get_product' ) ) {
            return;
        }

        global $product;
        if ( ! $product || ! is_object( $product ) ) {
            return;
        }

        $product_id = absint( $product->get_id() );
        if ( ! $product_id ) {
            return;
        }

        $benefit_points = ehba_get_product_benefit_points( $product_id );
        $usage_instructions = ehba_get_product_usage_instructions( $product_id );

        if ( empty( $benefit_points ) && empty( $usage_instructions ) ) {
            return;
        }

        echo '<section class="ehba-section ehba-product-detail-section"><div class="ehba-container">';
        echo '<div class="ehba-product-detail-panels">';

        if ( ! empty( $benefit_points ) ) {
            echo '<div class="ehba-product-panel ehba-glass-panel">';
            echo '<h2>' . esc_html__( 'Benefits', 'ehba-luxury-academy' ) . '</h2>';
            echo '<ul class="ehba-list-check">';
            foreach ( $benefit_points as $point ) {
                echo '<li>' . esc_html( $point ) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }

        if ( $usage_instructions ) {
            echo '<div class="ehba-product-panel ehba-glass-panel">';
            echo '<h2>' . esc_html__( 'How to use', 'ehba-luxury-academy' ) . '</h2>';
            echo '<div class="ehba-product-usage">' . $usage_instructions . '</div>';
            echo '</div>';
        }

        echo '</div></div></section>';
    }
}
