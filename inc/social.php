<?php
/**
 * EHBA Social Media Integration
 * 
 * Implements social sharing, Open Graph metadata, and social proof components
 * for enhanced social media presence and organic reach.
 * 
 * Features:
 * - Open Graph metadata for rich social previews
 * - Twitter Card support
 * - Social sharing buttons (strategic placement)
 * - Instagram feed integration
 * - Social proof components (testimonials, results, student work)
 * - Performance-optimized lazy loading
 * 
 * @package ehba-luxury-academy
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Initialize social media on theme setup
 */
function ehba_social_init() {
	// Add Open Graph meta tags
	add_action( 'wp_head', 'ehba_add_open_graph_meta', 5 );
	
	// Add Twitter Card meta tags
	add_action( 'wp_head', 'ehba_add_twitter_meta', 6 );
	
	// Add social sharing buttons where appropriate
	add_filter( 'the_content', 'ehba_add_social_share_buttons', 15 );
	
	// Enqueue social media scripts
	add_action( 'wp_enqueue_scripts', 'ehba_enqueue_social_scripts' );
}
add_action( 'after_setup_theme', 'ehba_social_init' );

/**
 * Add Open Graph meta tags for rich social previews
 */
function ehba_add_open_graph_meta() {
	// Don't add meta tags on admin pages
	if ( is_admin() ) {
		return;
	}
	
	$og_data = ehba_get_open_graph_data();
	
	// Open Graph protocol
	?>
	<!-- Open Graph Meta Tags -->
	<meta property="og:type" content="<?php echo esc_attr( $og_data['type'] ); ?>" />
	<meta property="og:url" content="<?php echo esc_attr( $og_data['url'] ); ?>" />
	<meta property="og:title" content="<?php echo esc_attr( $og_data['title'] ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( $og_data['description'] ); ?>" />
	<meta property="og:image" content="<?php echo esc_attr( $og_data['image'] ); ?>" />
	<meta property="og:image:width" content="1200" />
	<meta property="og:image:height" content="630" />
	<meta property="og:site_name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
	<?php
	
	// Locale
	$locale = str_replace( '-', '_', get_locale() );
	?>
	<meta property="og:locale" content="<?php echo esc_attr( $locale ); ?>" />
	<?php
}

/**
 * Add Twitter Card meta tags
 */
function ehba_add_twitter_meta() {
	if ( is_admin() ) {
		return;
	}
	
	$twitter_handle = get_theme_mod( 'ehba_twitter_handle', '' );
	
	if ( empty( $twitter_handle ) ) {
		return;
	}
	
	$og_data = ehba_get_open_graph_data();
	
	?>
	<!-- Twitter Card Meta Tags -->
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:site" content="<?php echo esc_attr( '@' . $twitter_handle ); ?>" />
	<meta name="twitter:title" content="<?php echo esc_attr( $og_data['title'] ); ?>" />
	<meta name="twitter:description" content="<?php echo esc_attr( $og_data['description'] ); ?>" />
	<meta name="twitter:image" content="<?php echo esc_attr( $og_data['image'] ); ?>" />
	<?php
}

/**
 * Get Open Graph data for current page
 * 
 * @return array Open Graph data
 */
function ehba_get_open_graph_data() {
	$site_url = home_url();
	$title    = wp_get_document_title();
	$description = get_bloginfo( 'description' );
	$image    = '';
	$type     = 'website';
	
	// Get featured image or custom image
	if ( is_singular() ) {
		$type = 'article';
		
		// Get post excerpt
		$post = get_post();
		if ( has_excerpt() ) {
			$description = wp_strip_all_tags( get_the_excerpt() );
		} else {
			$description = wp_strip_all_tags( substr( get_the_content(), 0, 160 ) );
		}
		
		// Get featured image
		if ( has_post_thumbnail() ) {
			$image = get_the_post_thumbnail_url( null, 'large' );
		}
		
		// Get title
		$title = get_the_title();
	} elseif ( is_archive() ) {
		$type = 'website';
		$title = single_term_title( '', false ) ?: $title;
	}
	
	// Fallback to site logo if no image
	if ( empty( $image ) ) {
		$image = ehba_get_social_image();
	}
	
	// Ensure image is absolute URL
	if ( ! empty( $image ) && ! preg_match( '/^https?:/', $image ) ) {
		$image = home_url( $image );
	}
	
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_url( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$og_data = array(
		'type'        => $type,
		'url'         => esc_url( wp_get_canonical_url() ?: home_url( $request_uri ) ),
		'title'       => $title,
		'description' => sanitize_text_field( $description ),
		'image'       => $image ?: '',
	);
	
	return apply_filters( 'ehba_open_graph_data', $og_data );
}

/**
 * Get default social sharing image
 * 
 * @return string Image URL
 */
function ehba_get_social_image() {
	// Check theme mod for social image
	$social_image = get_theme_mod( 'ehba_social_image', '' );
	
	if ( ! empty( $social_image ) ) {
		return $social_image;
	}
	
	// Fall back to site logo
	$logo_id = get_theme_mod( 'custom_logo' );
	
	if ( $logo_id ) {
		return wp_get_attachment_image_url( $logo_id, 'large' );
	}
	
	// Fall back to site icon
	$icon_id = get_option( 'site_icon' );
	
	if ( $icon_id ) {
		return wp_get_attachment_image_url( $icon_id, 'large' );
	}
	
	return '';
}

/**
 * Add social share buttons to content
 * 
 * @param string $content Post content
 * @return string Content with share buttons
 */
function ehba_add_social_share_buttons( $content ) {
	// Only add on singular posts and pages
	if ( ! is_singular( array( 'post', 'page', 'ehba_service', 'tutor_course', 'product' ) ) ) {
		return $content;
	}
	
	// Don't add in admin or feeds
	if ( is_admin() || is_feed() ) {
		return $content;
	}
	
	// Get share settings
	$post_type = get_post_type();
	$setting_key = "ehba_share_buttons_{$post_type}";
	
	if ( ! get_theme_mod( $setting_key, true ) ) {
		return $content;
	}
	
	// Build share buttons
	$share_html = ehba_get_social_share_buttons();
	
	// Add after content
	return $content . $share_html;
}

/**
 * Get social share buttons HTML
 * 
 * @return string Share buttons HTML
 */
function ehba_get_social_share_buttons() {
	$post_id = get_the_ID();
	$title = get_the_title();
	$url = get_the_permalink();
	$excerpt = get_the_excerpt() ?: wp_strip_all_tags( substr( get_the_content(), 0, 100 ) );
	
	$facebook_url = 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode( $url );
	$twitter_url = 'https://twitter.com/intent/tweet?text=' . urlencode( $title ) . '&url=' . urlencode( $url );
	$linkedin_url = 'https://www.linkedin.com/sharing/share-offsite/?url=' . urlencode( $url );
	$whatsapp_url = 'https://wa.me/?text=' . urlencode( $title . ' ' . $url );
	$pinterest_url = 'https://pinterest.com/pin/create/button/?url=' . urlencode( $url ) . '&description=' . urlencode( $title );
	
	ob_start();
	?>
	<div class="ehba-social-share" data-post-id="<?php echo esc_attr( $post_id ); ?>">
		<div class="ehba-social-share-header">
			<h3><?php esc_html_e( 'Share This', 'ehba-luxury-academy' ); ?></h3>
		</div>
		<div class="ehba-social-share-buttons">
			<a href="<?php echo esc_url( $facebook_url ); ?>" 
			   class="ehba-social-share-button facebook" 
			   title="<?php esc_attr_e( 'Share on Facebook', 'ehba-luxury-academy' ); ?>"
			   target="_blank" 
			   rel="noopener noreferrer">
				<span class="icon">f</span>
				<span class="label"><?php esc_html_e( 'Facebook', 'ehba-luxury-academy' ); ?></span>
			</a>
			
			<a href="<?php echo esc_url( $twitter_url ); ?>" 
			   class="ehba-social-share-button twitter" 
			   title="<?php esc_attr_e( 'Share on Twitter', 'ehba-luxury-academy' ); ?>"
			   target="_blank" 
			   rel="noopener noreferrer">
				<span class="icon">𝕏</span>
				<span class="label"><?php esc_html_e( 'Twitter', 'ehba-luxury-academy' ); ?></span>
			</a>
			
			<a href="<?php echo esc_url( $linkedin_url ); ?>" 
			   class="ehba-social-share-button linkedin" 
			   title="<?php esc_attr_e( 'Share on LinkedIn', 'ehba-luxury-academy' ); ?>"
			   target="_blank" 
			   rel="noopener noreferrer">
				<span class="icon">in</span>
				<span class="label"><?php esc_html_e( 'LinkedIn', 'ehba-luxury-academy' ); ?></span>
			</a>
			
			<a href="<?php echo esc_url( $whatsapp_url ); ?>" 
			   class="ehba-social-share-button whatsapp" 
			   title="<?php esc_attr_e( 'Share on WhatsApp', 'ehba-luxury-academy' ); ?>"
			   target="_blank" 
			   rel="noopener noreferrer">
				<span class="icon">✓</span>
				<span class="label"><?php esc_html_e( 'WhatsApp', 'ehba-luxury-academy' ); ?></span>
			</a>
			
			<a href="<?php echo esc_url( $pinterest_url ); ?>" 
			   class="ehba-social-share-button pinterest" 
			   title="<?php esc_attr_e( 'Save to Pinterest', 'ehba-luxury-academy' ); ?>"
			   target="_blank" 
			   rel="noopener noreferrer">
				<span class="icon">P</span>
				<span class="label"><?php esc_html_e( 'Pinterest', 'ehba-luxury-academy' ); ?></span>
			</a>
			
			<button class="ehba-social-share-button copy-link" 
					id="copy-link-<?php echo esc_attr( $post_id ); ?>"
					title="<?php esc_attr_e( 'Copy link to clipboard', 'ehba-luxury-academy' ); ?>">
				<span class="icon">🔗</span>
				<span class="label"><?php esc_html_e( 'Copy', 'ehba-luxury-academy' ); ?></span>
			</button>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Enqueue social media scripts
 */
function ehba_enqueue_social_scripts() {
	// Only on frontend
	if ( is_admin() ) {
		return;
	}
	
	// Enqueue sharing script
	wp_enqueue_script(
		'ehba-social-share',
		EHBA_URI . '/assets/js/social-share.js',
		array(),
		EHBA_VERSION,
		true
	);
	
	// Localize for copy-to-clipboard
	wp_localize_script(
		'ehba-social-share',
		'ehlaSocialShare',
		array(
			'copied' => esc_html__( 'Copied to clipboard!', 'ehba-luxury-academy' ),
		)
	);
}

/**
 * Get social proof components
 * Returns reusable social proof elements
 */
function ehba_get_social_proof_components() {
	return array(
		'testimonial' => array(
			'name'      => esc_html__( 'Testimonial', 'ehba-luxury-academy' ),
			'template'  => 'ehba_social_proof_testimonial',
		),
		'result'      => array(
			'name'      => esc_html__( 'Transformation Result', 'ehba-luxury-academy' ),
			'template'  => 'ehba_social_proof_result',
		),
		'student_work' => array(
			'name'      => esc_html__( 'Student Work', 'ehba-luxury-academy' ),
			'template'  => 'ehba_social_proof_student_work',
		),
		'stat'        => array(
			'name'      => esc_html__( 'Statistic', 'ehba-luxury-academy' ),
			'template'  => 'ehba_social_proof_stat',
		),
	);
}

/**
 * Render testimonial social proof
 * 
 * @param array $args Component arguments
 */
function ehba_social_proof_testimonial( $args = array() ) {
	$defaults = array(
		'name'        => '',
		'title'       => '',
		'text'        => '',
		'rating'      => 5,
		'image_url'   => '',
		'class'       => '',
	);
	
	$args = wp_parse_args( $args, $defaults );
	extract( $args );
	?>
	<div class="ehba-social-proof ehba-social-proof-testimonial <?php echo esc_attr( $class ); ?>">
		<div class="proof-header">
			<?php if ( ! empty( $image_url ) ) : ?>
				<img src="<?php echo esc_url( $image_url ); ?>" 
					 alt="<?php echo esc_attr( $name ); ?>" 
					 class="proof-image"
					 loading="lazy" />
			<?php endif; ?>
			<div class="proof-info">
				<?php if ( ! empty( $name ) ) : ?>
					<div class="proof-name"><?php echo esc_html( $name ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $title ) ) : ?>
					<div class="proof-title"><?php echo esc_html( $title ); ?></div>
				<?php endif; ?>
				<?php if ( $rating > 0 ) : ?>
					<div class="proof-rating" data-rating="<?php echo esc_attr( $rating ); ?>">
						<?php
						for ( $i = 1; $i <= 5; $i++ ) {
							echo $i <= $rating ? '★' : '☆';
						}
						?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( ! empty( $text ) ) : ?>
			<div class="proof-text"><?php echo wp_kses_post( $text ); ?></div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render transformation result social proof
 * 
 * @param array $args Component arguments
 */
function ehba_social_proof_result( $args = array() ) {
	$defaults = array(
		'before_image'  => '',
		'after_image'   => '',
		'description'   => '',
		'service'       => '',
		'class'         => '',
	);
	
	$args = wp_parse_args( $args, $defaults );
	extract( $args );
	?>
	<div class="ehba-social-proof ehba-social-proof-result <?php echo esc_attr( $class ); ?>">
		<?php if ( ! empty( $description ) || ! empty( $service ) ) : ?>
			<div class="result-header">
				<?php if ( ! empty( $service ) ) : ?>
					<div class="result-service"><?php echo esc_html( $service ); ?></div>
				<?php endif; ?>
				<?php if ( ! empty( $description ) ) : ?>
					<div class="result-description"><?php echo wp_kses_post( $description ); ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		
		<div class="result-images">
			<?php if ( ! empty( $before_image ) ) : ?>
				<div class="result-image-wrapper">
					<img src="<?php echo esc_url( $before_image ); ?>" 
						 alt="<?php esc_attr_e( 'Before', 'ehba-luxury-academy' ); ?>"
						 class="result-image before"
						 loading="lazy" />
					<div class="result-label"><?php esc_html_e( 'Before', 'ehba-luxury-academy' ); ?></div>
				</div>
			<?php endif; ?>
			
			<?php if ( ! empty( $after_image ) ) : ?>
				<div class="result-image-wrapper">
					<img src="<?php echo esc_url( $after_image ); ?>" 
						 alt="<?php esc_attr_e( 'After', 'ehba-luxury-academy' ); ?>"
						 class="result-image after"
						 loading="lazy" />
					<div class="result-label"><?php esc_html_e( 'After', 'ehba-luxury-academy' ); ?></div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Render student work social proof
 * 
 * @param array $args Component arguments
 */
function ehba_social_proof_student_work( $args = array() ) {
	$defaults = array(
		'student_name'  => '',
		'course'        => '',
		'image_url'     => '',
		'description'   => '',
		'class'         => '',
	);
	
	$args = wp_parse_args( $args, $defaults );
	extract( $args );
	?>
	<div class="ehba-social-proof ehba-social-proof-student-work <?php echo esc_attr( $class ); ?>">
		<?php if ( ! empty( $image_url ) ) : ?>
			<div class="work-image-wrapper">
				<img src="<?php echo esc_url( $image_url ); ?>" 
					 alt="<?php echo esc_attr( $student_name ); ?>"
					 class="work-image"
					 loading="lazy" />
			</div>
		<?php endif; ?>
		
		<div class="work-info">
			<?php if ( ! empty( $student_name ) ) : ?>
				<div class="work-student"><?php echo esc_html( $student_name ); ?></div>
			<?php endif; ?>
			<?php if ( ! empty( $course ) ) : ?>
				<div class="work-course"><?php echo esc_html( $course ); ?></div>
			<?php endif; ?>
			<?php if ( ! empty( $description ) ) : ?>
				<div class="work-description"><?php echo wp_kses_post( $description ); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Render statistic social proof
 * 
 * @param array $args Component arguments
 */
function ehba_social_proof_stat( $args = array() ) {
	$defaults = array(
		'number'    => '',
		'label'     => '',
		'format'    => '',
		'class'     => '',
	);
	
	$args = wp_parse_args( $args, $defaults );
	extract( $args );
	
	$display_number = $number;
	
	if ( ! empty( $format ) ) {
		switch ( $format ) {
			case 'percent':
				$display_number = $number . '%';
				break;
			case 'plus':
				$display_number = '+' . $number;
				break;
			case 'k':
				$display_number = number_format( $number / 1000, 1 ) . 'K';
				break;
		}
	}
	?>
	<div class="ehba-social-proof ehba-social-proof-stat <?php echo esc_attr( $class ); ?>">
		<div class="stat-number"><?php echo esc_html( $display_number ); ?></div>
		<?php if ( ! empty( $label ) ) : ?>
			<div class="stat-label"><?php echo esc_html( $label ); ?></div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Get Instagram sections metadata
 * Returns section configurations for Instagram-focused content
 */
function ehba_get_instagram_sections() {
	return array(
		'transformations' => array(
			'name'        => esc_html__( 'Transformations', 'ehba-luxury-academy' ),
			'slug'        => 'transformations',
			'icon'        => 'sparkles',
			'description' => esc_html__( 'Before & after salon transformation results', 'ehba-luxury-academy' ),
			'hashtags'    => array( '#transformation', '#salonresults', '#beforeandafter', '#beautygoals' ),
		),
		'student_work'    => array(
			'name'        => esc_html__( 'Student Work', 'ehba-luxury-academy' ),
			'slug'        => 'student-work',
			'icon'        => 'award',
			'description' => esc_html__( 'Showcase of student projects and achievements', 'ehba-luxury-academy' ),
			'hashtags'    => array( '#studentwork', '#beautystudent', '#achievements', '#learning' ),
		),
		'salon_results'   => array(
			'name'        => esc_html__( 'Salon Results', 'ehba-luxury-academy' ),
			'slug'        => 'salon-results',
			'icon'        => 'star',
			'description' => esc_html__( 'Gallery of our best salon work and client satisfaction', 'ehba-luxury-academy' ),
			'hashtags'    => array( '#salonlife', '#beautyservices', '#clientlove', '#hairgoals' ),
		),
	);
}

/**
 * Get social media account links
 * Returns configured social media URLs
 */
function ehba_get_social_media_links() {
	return array(
		'instagram' => array(
			'name'  => esc_html__( 'Instagram', 'ehba-luxury-academy' ),
			'icon'  => 'instagram',
			'url'   => get_theme_mod( 'ehba_instagram_url', '' ),
		),
		'facebook'  => array(
			'name'  => esc_html__( 'Facebook', 'ehba-luxury-academy' ),
			'icon'  => 'facebook',
			'url'   => get_theme_mod( 'ehba_facebook_url', '' ),
		),
		'tiktok'    => array(
			'name'  => esc_html__( 'TikTok', 'ehba-luxury-academy' ),
			'icon'  => 'tiktok',
			'url'   => get_theme_mod( 'ehba_tiktok_url', '' ),
		),
		'pinterest' => array(
			'name'  => esc_html__( 'Pinterest', 'ehba-luxury-academy' ),
			'icon'  => 'pinterest',
			'url'   => get_theme_mod( 'ehba_pinterest_url', '' ),
		),
		'youtube'   => array(
			'name'  => esc_html__( 'YouTube', 'ehba-luxury-academy' ),
			'icon'  => 'youtube',
			'url'   => get_theme_mod( 'ehba_youtube_url', '' ),
		),
	);
}

/**
 * Output social media links with icons
 * 
 * @param array $args Display arguments
 */
function ehba_social_media_links( $args = array() ) {
	$defaults = array(
		'class'    => '',
		'link_class' => '',
	);
	
	$args = wp_parse_args( $args, $defaults );
	$links = ehba_get_social_media_links();
	
	// Filter out empty URLs
	$links = array_filter( $links, function( $link ) {
		return ! empty( $link['url'] );
	} );
	
	if ( empty( $links ) ) {
		return;
	}
	
	?>
	<div class="ehba-social-media-links <?php echo esc_attr( $args['class'] ); ?>">
		<?php
		foreach ( $links as $link ) {
			?>
			<a href="<?php echo esc_url( $link['url'] ); ?>" 
			   title="<?php echo esc_attr( $link['name'] ); ?>"
			   class="ehba-social-link <?php echo esc_attr( $link['icon'] . ' ' . $args['link_class'] ); ?>"
			   target="_blank"
			   rel="noopener noreferrer">
				<span class="icon" aria-hidden="true">📱</span>
				<span class="label"><?php echo esc_html( $link['name'] ); ?></span>
			</a>
			<?php
		}
		?>
	</div>
	<?php
}
