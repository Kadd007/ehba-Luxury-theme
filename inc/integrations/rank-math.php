<?php
/**
 * Rank Math compatibility helpers for EHBA.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether Rank Math is active.
 *
 * @return bool
 */
if ( ! function_exists( 'ehba_is_rank_math_active' ) ) {
	function ehba_is_rank_math_active() {
		if ( defined( 'RANK_MATH_VERSION' ) ) {
			return true;
		}

		if ( class_exists( 'RankMath\Frontend' ) || class_exists( 'RankMath' ) ) {
			return true;
		}

		if ( function_exists( 'rank_math' ) ) {
			return true;
		}

		return false;
	}
}

/**
 * Return the fallback page title for the current request.
 *
 * @return string
 */
if ( ! function_exists( 'ehba_get_fallback_seo_title' ) ) {
	function ehba_get_fallback_seo_title() {
		$site_name = get_bloginfo( 'name' );
		$separator = apply_filters( 'document_title_separator', '-' );

		if ( is_front_page() || is_home() ) {
			return $site_name;
		}

		if ( is_singular() ) {
			$post = get_post();
			if ( $post ) {
				$title = get_the_title( $post->ID );
				if ( $title ) {
					return $title . ' ' . $separator . ' ' . $site_name;
				}
			}
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term && ! is_wp_error( $term ) && isset( $term->name ) ) {
				return $term->name . ' ' . $separator . ' ' . $site_name;
			}
		}

		if ( is_post_type_archive() ) {
			$post_type = get_query_var( 'post_type' );
			if ( is_array( $post_type ) ) {
				$post_type = reset( $post_type );
			}
			if ( $post_type ) {
				$post_type_object = get_post_type_object( $post_type );
				if ( $post_type_object && isset( $post_type_object->labels->name ) ) {
					return $post_type_object->labels->name . ' ' . $separator . ' ' . $site_name;
				}
			}
		}

		return wp_get_document_title();
	}
}

/**
 * Return the fallback meta description for the current request.
 *
 * @return string
 */
if ( ! function_exists( 'ehba_get_fallback_seo_description' ) ) {
	function ehba_get_fallback_seo_description() {
		if ( is_singular() ) {
			$post = get_post();
			if ( $post ) {
				if ( has_excerpt( $post->ID ) ) {
					return wp_strip_all_tags( get_the_excerpt( $post->ID ) );
				}

				$content = wp_strip_all_tags( apply_filters( 'the_content', $post->post_content ) );
				if ( ! empty( $content ) ) {
					return wp_trim_words( $content, 35, '...' );
				}
			}
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term && ! is_wp_error( $term ) && isset( $term->description ) && $term->description ) {
				return wp_strip_all_tags( $term->description );
			}
		}

		return get_bloginfo( 'description' );
	}
}

/**
 * Return the fallback canonical URL for the current request.
 *
 * @return string
 */
if ( ! function_exists( 'ehba_get_fallback_canonical_url' ) ) {
	function ehba_get_fallback_canonical_url() {
		if ( is_singular() ) {
			$permalink = get_permalink();
			if ( $permalink ) {
				return $permalink;
			}
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term && ! is_wp_error( $term ) && isset( $term->term_id ) ) {
				$link = get_term_link( $term );
				if ( ! is_wp_error( $link ) ) {
					return $link;
				}
			}
		}

		if ( is_home() || is_archive() ) {
			$home_url = home_url( '/' );
			if ( $home_url ) {
				return $home_url;
			}
		}

		return false;
	}
}

/**
 * Set a fallback document title only when Rank Math is not active.
 *
 * @param array $title_parts Title parts.
 * @return array
 */
if ( ! function_exists( 'ehba_filter_document_title_parts' ) ) {
	function ehba_filter_document_title_parts( $title_parts ) {
		if ( ehba_is_rank_math_active() ) {
			return $title_parts;
		}

		$title_parts['title'] = ehba_get_fallback_seo_title();
		return $title_parts;
	}
	add_filter( 'document_title_parts', 'ehba_filter_document_title_parts' );
}

/**
 * Output fallback SEO tags only when Rank Math is not active.
 *
 * @return void
 */
if ( ! function_exists( 'ehba_output_fallback_seo_tags' ) ) {
function ehba_output_fallback_seo_tags() {
	if ( ehba_is_rank_math_active() ) {
		return;
	}

	$title = ehba_get_fallback_seo_title();
	$description = ehba_get_fallback_seo_description();
	$canonical = ehba_get_fallback_canonical_url();
	$image = '';

	if ( is_singular() ) {
		$post = get_post();
		if ( $post ) {
			$image_id = get_post_thumbnail_id( $post->ID );
			if ( $image_id ) {
				$image = wp_get_attachment_image_url( $image_id, 'full' );
			}
		}
	}

	if ( $title ) {
		echo '<meta name="title" content="' . esc_attr( wp_strip_all_tags( $title ) ) . '" />' . PHP_EOL;
	}

	if ( $description ) {
		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '" />' . PHP_EOL;
	}

	if ( $canonical ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . PHP_EOL;
	}

	if ( is_singular() ) {
		echo '<meta property="og:type" content="article" />' . PHP_EOL;
	} else {
		echo '<meta property="og:type" content="website" />' . PHP_EOL;
	}

	if ( $title ) {
		echo '<meta property="og:title" content="' . esc_attr( wp_strip_all_tags( $title ) ) . '" />' . PHP_EOL;
	}

	if ( $description ) {
		echo '<meta property="og:description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '" />' . PHP_EOL;
	}

	if ( $canonical ) {
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . PHP_EOL;
	}

	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . PHP_EOL;
	}

	if ( $image ) {
		echo '<meta name="twitter:image" content="' . esc_url( $image ) . '" />' . PHP_EOL;
	}

	if ( $title ) {
		echo '<meta name="twitter:title" content="' . esc_attr( wp_strip_all_tags( $title ) ) . '" />' . PHP_EOL;
	}

	if ( $description ) {
		echo '<meta name="twitter:description" content="' . esc_attr( wp_strip_all_tags( $description ) ) . '" />' . PHP_EOL;
	}

	echo '<meta name="twitter:card" content="summary_large_image" />' . PHP_EOL;

	$schema = ehba_get_fallback_schema();
	if ( $schema ) {
		echo '<script type="application/ld+json">' . wp_kses_post( wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . '</script>' . PHP_EOL;
	}
}
	add_action( 'wp_head', 'ehba_output_fallback_seo_tags', 5 );
}

/**
 * Build fallback schema data for supported EHBA content.
 *
 * @return array|null
 */
if ( ! function_exists( 'ehba_get_fallback_schema' ) ) {
function ehba_get_fallback_schema() {
	$site_name = get_bloginfo( 'name' );
	$site_url = home_url( '/' );

	if ( is_front_page() || is_home() ) {
		return array(
			'@context' => 'https://schema.org',
			'@type' => 'WebSite',
			'name' => $site_name,
			'url' => $site_url,
		);
	}

	if ( is_singular( 'post' ) ) {
		$post = get_post();
		if ( $post ) {
			return array(
				'@context' => 'https://schema.org',
				'@type' => 'Article',
				'headline' => get_the_title( $post->ID ),
				'url' => get_permalink( $post->ID ),
				'author' => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $post->post_author ) ),
				'publisher' => array( '@type' => 'Organization', 'name' => $site_name ),
			);
		}
	}

	if ( is_singular( 'ehba_service' ) ) {
		$post = get_post();
		if ( $post ) {
			return array(
				'@context' => 'https://schema.org',
				'@type' => 'Service',
				'name' => get_the_title( $post->ID ),
				'url' => get_permalink( $post->ID ),
				'description' => wp_strip_all_tags( get_the_excerpt( $post->ID ) ),
			);
		}
	}

	if ( is_singular( 'ehba_course' ) ) {
		$post = get_post();
		if ( $post ) {
			return array(
				'@context' => 'https://schema.org',
				'@type' => 'Course',
				'name' => get_the_title( $post->ID ),
				'description' => wp_strip_all_tags( get_the_excerpt( $post->ID ) ),
				'url' => get_permalink( $post->ID ),
			);
		}
	}

	if ( is_singular( 'ehba_instructor' ) ) {
		$post = get_post();
		if ( $post ) {
			return array(
				'@context' => 'https://schema.org',
				'@type' => 'Person',
				'name' => get_the_title( $post->ID ),
				'url' => get_permalink( $post->ID ),
				'description' => wp_strip_all_tags( get_the_excerpt( $post->ID ) ),
			);
		}
	}

	if ( is_singular( 'ehba_testimonial' ) ) {
		$post = get_post();
		if ( $post ) {
			return array(
				'@context' => 'https://schema.org',
				'@type' => 'Review',
				'itemReviewed' => array( '@type' => 'Organization', 'name' => $site_name ),
				'reviewBody' => wp_strip_all_tags( get_the_excerpt( $post->ID ) ),
				'author' => array( '@type' => 'Person', 'name' => get_the_title( $post->ID ) ),
			);
		}
	}

	if ( is_singular( 'page' ) ) {
		$post = get_post();
		if ( $post ) {
			return array(
				'@context' => 'https://schema.org',
				'@type' => 'WebPage',
				'name' => get_the_title( $post->ID ),
				'url' => get_permalink( $post->ID ),
			);
		}
	}

	return null;
}
} // end if function_exists ehba_get_fallback_schema
