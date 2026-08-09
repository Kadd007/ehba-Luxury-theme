<?php
/**
 * EHBA Analytics Customizer Settings
 * 
 * Provides theme customizer controls for Google Analytics,
 * Google Tag Manager, and conversion tracking configuration.
 * 
 * @package ehba-luxury-academy
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add analytics section to customizer
 * 
 * @param WP_Customize_Manager $wp_customize Customizer manager instance
 */
function ehba_analytics_customize_register( $wp_customize ) {
	// Add analytics section
	$wp_customize->add_section(
		'ehba_analytics',
		array(
			'title'       => esc_html__( 'EHBA Analytics & Tracking', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Configure Google Analytics, Google Tag Manager, and conversion tracking.', 'ehba-luxury-academy' ),
			'priority'    => 200,
		)
	);
	
	// Google Tag Manager ID
	$wp_customize->add_setting(
		'ehba_gtm_id',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	
	$wp_customize->add_control(
		'ehba_gtm_id',
		array(
			'label'       => esc_html__( 'Google Tag Manager ID', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'e.g., GTM-XXXXXXX. Enables GTM data layer and event tracking.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'text',
			'priority'    => 10,
		)
	);
	
	// Google Analytics ID (GA4)
	$wp_customize->add_setting(
		'ehba_ga_id',
		array(
			'type'              => 'theme_mod',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	
	$wp_customize->add_control(
		'ehba_ga_id',
		array(
			'label'       => esc_html__( 'Google Analytics ID (GA4)', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'e.g., G-XXXXXXXXXX. Used for direct GA4 tracking.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'text',
			'priority'    => 20,
		)
	);
	
	// Rank Math Integration
	$wp_customize->add_setting(
		'ehba_rank_math_enabled',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_rank_math_enabled',
		array(
			'label'       => esc_html__( 'Integrate with Rank Math SEO', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Enable tracking integration with Rank Math for SEO analytics.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'checkbox',
			'priority'    => 30,
		)
	);
	
	// Track Admin Users
	$wp_customize->add_setting(
		'ehba_track_admins',
		array(
			'type'              => 'theme_mod',
			'default'           => false,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_track_admins',
		array(
			'label'       => esc_html__( 'Track Admin Users', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Include analytics tracking for logged-in admin users. Useful for testing.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'checkbox',
			'priority'    => 40,
		)
	);
	
	// Anonymous Tracking
	$wp_customize->add_setting(
		'ehba_anonymous_tracking',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_anonymous_tracking',
		array(
			'label'       => esc_html__( 'Anonymous Tracking Mode', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Enable anonymous tracking for GDPR/privacy compliance. Does not track logged-in users.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'checkbox',
			'priority'    => 50,
		)
	);
	
	// Conversion Funnels
	$wp_customize->add_setting(
		'ehba_track_salon_conversions',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_track_salon_conversions',
		array(
			'label'       => esc_html__( 'Track Salon Service Conversions', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Track views, bookings, and booking completions for salon services.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'checkbox',
			'priority'    => 60,
		)
	);
	
	$wp_customize->add_setting(
		'ehba_track_academy_conversions',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_track_academy_conversions',
		array(
			'label'       => esc_html__( 'Track Academy Course Conversions', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Track views, enrollment clicks, and enrollment completions for courses.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'checkbox',
			'priority'    => 70,
		)
	);
	
	$wp_customize->add_setting(
		'ehba_track_shop_conversions',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_track_shop_conversions',
		array(
			'label'       => esc_html__( 'Track Shop Product Conversions', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Track views, cart events, and purchases for shop products.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'checkbox',
			'priority'    => 80,
		)
	);
	
	$wp_customize->add_setting(
		'ehba_track_crm_events',
		array(
			'type'              => 'theme_mod',
			'default'           => true,
			'sanitize_callback' => function( $value ) {
				return rest_sanitize_boolean( $value );
			},
		)
	);
	
	$wp_customize->add_control(
		'ehba_track_crm_events',
		array(
			'label'       => esc_html__( 'Track CRM Events', 'ehba-luxury-academy' ),
			'description' => esc_html__( 'Track lead creation, email sends, and email opens in FluentCRM.', 'ehba-luxury-academy' ),
			'section'     => 'ehba_analytics',
			'type'        => 'checkbox',
			'priority'    => 90,
		)
	);
}
add_action( 'customize_register', 'ehba_analytics_customize_register' );

/**
 * Add analytics panel to admin dashboard
 */
function ehba_analytics_admin_menu() {
	add_submenu_page(
		'themes.php',
		esc_html__( 'Analytics Dashboard', 'ehba-luxury-academy' ),
		esc_html__( 'Analytics', 'ehba-luxury-academy' ),
		'manage_options',
		'ehba-analytics',
		'ehba_analytics_dashboard_page'
	);
}
add_action( 'admin_menu', 'ehba_analytics_admin_menu' );

/**
 * Render analytics dashboard page
 */
function ehba_analytics_dashboard_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'ehba-luxury-academy' ) );
	}
	
	$dashboard = ehba_get_analytics_dashboard();
	
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		
		<div class="ehba-analytics-grid">
			<!-- Configuration Status -->
			<div class="ehba-analytics-card">
				<h2><?php esc_html_e( 'Configuration Status', 'ehba-luxury-academy' ); ?></h2>
				<table class="wp-list-table fixed striped">
					<tbody>
						<tr>
							<td><?php esc_html_e( 'Google Tag Manager', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( $dashboard['gtm_enabled'] ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Enabled', 'ehba-luxury-academy' ) . '</span>';
									echo ' <code>' . esc_html( $dashboard['gtm_id'] ) . '</code>';
								} else {
									echo '<span style="color: orange;">⚠ ' . esc_html__( 'Not Configured', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'Google Analytics 4', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( $dashboard['ga_enabled'] ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Enabled', 'ehba-luxury-academy' ) . '</span>';
									echo ' <code>' . esc_html( $dashboard['ga_id'] ) . '</code>';
								} else {
									echo '<span style="color: orange;">⚠ ' . esc_html__( 'Not Configured', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'Rank Math Integration', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( $dashboard['rank_math'] ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Installed', 'ehba-luxury-academy' ) . '</span>';
								} else {
									echo '<span style="color: gray;">○ ' . esc_html__( 'Not Installed', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'FluentCRM Integration', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( $dashboard['fluent_crm'] ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Installed', 'ehba-luxury-academy' ) . '</span>';
								} else {
									echo '<span style="color: gray;">○ ' . esc_html__( 'Not Installed', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
			
			<!-- Business Area Tracking -->
			<div class="ehba-analytics-card">
				<h2><?php esc_html_e( 'Business Area Tracking', 'ehba-luxury-academy' ); ?></h2>
				<table class="wp-list-table fixed striped">
					<tbody>
						<tr>
							<td><?php esc_html_e( 'Salon Services', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( get_theme_mod( 'ehba_track_salon_conversions', true ) ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Enabled', 'ehba-luxury-academy' ) . '</span>';
								} else {
									echo '<span style="color: gray;">○ ' . esc_html__( 'Disabled', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'Academy Courses', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( get_theme_mod( 'ehba_track_academy_conversions', true ) ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Enabled', 'ehba-luxury-academy' ) . '</span>';
								} else {
									echo '<span style="color: gray;">○ ' . esc_html__( 'Disabled', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'Shop Products', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( get_theme_mod( 'ehba_track_shop_conversions', true ) ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Enabled', 'ehba-luxury-academy' ) . '</span>';
								} else {
									echo '<span style="color: gray;">○ ' . esc_html__( 'Disabled', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'CRM Events', 'ehba-luxury-academy' ); ?></td>
							<td>
								<?php
								if ( get_theme_mod( 'ehba_track_crm_events', true ) ) {
									echo '<span style="color: green;">✓ ' . esc_html__( 'Enabled', 'ehba-luxury-academy' ) . '</span>';
								} else {
									echo '<span style="color: gray;">○ ' . esc_html__( 'Disabled', 'ehba-luxury-academy' ) . '</span>';
								}
								?>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		
		<!-- Conversion Funnels -->
		<div class="ehba-analytics-funnels">
			<h2><?php esc_html_e( 'Conversion Funnels', 'ehba-luxury-academy' ); ?></h2>
			
			<div class="funnels-grid">
				<?php
				foreach ( $dashboard['funnels'] as $area => $funnel ) {
					?>
					<div class="funnel-card">
						<h3><?php echo esc_html( ucfirst( $area ) ); ?></h3>
						<ul class="funnel-steps">
							<?php
							foreach ( $funnel as $step ) {
								?>
								<li>
									<span class="funnel-icon">🔹</span>
									<span class="funnel-name"><?php echo esc_html( $step['name'] ); ?></span>
									<code><?php echo esc_html( $step['metric'] ); ?></code>
								</li>
								<?php
							}
							?>
						</ul>
					</div>
					<?php
				}
				?>
			</div>
		</div>
		
		<!-- Configuration Guide -->
		<div class="ehba-analytics-guide">
			<h2><?php esc_html_e( 'Configuration Guide', 'ehba-luxury-academy' ); ?></h2>
			
			<div class="guide-section">
				<h3><?php esc_html_e( 'Getting Started', 'ehba-luxury-academy' ); ?></h3>
				<ol>
					<li>
						<?php esc_html_e( 'Go to Appearance > Customize > EHBA Analytics & Tracking', 'ehba-luxury-academy' ); ?>
					</li>
					<li>
						<?php esc_html_e( 'Add your Google Tag Manager ID (GTM-XXXXXXX)', 'ehba-luxury-academy' ); ?>
					</li>
					<li>
						<?php esc_html_e( 'Optionally add your Google Analytics 4 ID (G-XXXXXXXXXX)', 'ehba-luxury-academy' ); ?>
					</li>
					<li>
						<?php esc_html_e( 'Enable tracking for each business area (salon, academy, shop, CRM)', 'ehba-luxury-academy' ); ?>
					</li>
					<li>
						<?php esc_html_e( 'Test events in Google Tag Manager or Google Analytics', 'ehba-luxury-academy' ); ?>
					</li>
				</ol>
			</div>
			
			<div class="guide-section">
				<h3><?php esc_html_e( 'Event Types Tracked', 'ehba-luxury-academy' ); ?></h3>
				<ul>
					<li><strong><?php esc_html_e( 'Website:', 'ehba-luxury-academy' ); ?></strong> page_visit, page_view</li>
					<li><strong><?php esc_html_e( 'Salon:', 'ehba-luxury-academy' ); ?></strong> service_view, booking_form_view, booking_complete</li>
					<li><strong><?php esc_html_e( 'Academy:', 'ehba-luxury-academy' ); ?></strong> course_view, course_enrollment_clicked, course_enrollment_complete</li>
					<li><strong><?php esc_html_e( 'Shop:', 'ehba-luxury-academy' ); ?></strong> product_view, view_cart, purchase</li>
					<li><strong><?php esc_html_e( 'CRM:', 'ehba-luxury-academy' ); ?></strong> lead_created, campaign_sent, campaign_opened</li>
				</ul>
			</div>
			
			<div class="guide-section">
				<h3><?php esc_html_e( 'Customizer Link', 'ehba-luxury-academy' ); ?></h3>
				<p>
					<a href="<?php echo esc_url( $dashboard['setup_guide'] ); ?>" class="button button-primary">
						<?php esc_html_e( 'Go to Analytics Settings', 'ehba-luxury-academy' ); ?>
					</a>
				</p>
			</div>
		</div>
		
		<style>
			.ehba-analytics-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
				gap: 20px;
				margin: 20px 0;
			}
			
			.ehba-analytics-card {
				background: #fff;
				border: 1px solid #ccc;
				border-radius: 4px;
				padding: 20px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.1);
			}
			
			.ehba-analytics-card h2 {
				margin-top: 0;
				border-bottom: 2px solid #8C1D40;
				padding-bottom: 10px;
			}
			
			.funnels-grid {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
				gap: 20px;
				margin: 20px 0;
			}
			
			.funnel-card {
				background: #f9f9f9;
				border-left: 4px solid #8C1D40;
				padding: 20px;
				border-radius: 4px;
			}
			
			.funnel-card h3 {
				margin-top: 0;
				color: #8C1D40;
			}
			
			.funnel-steps {
				list-style: none;
				padding: 0;
				margin: 0;
			}
			
			.funnel-steps li {
				padding: 10px 0;
				display: flex;
				align-items: center;
				gap: 10px;
				border-bottom: 1px solid #ddd;
			}
			
			.funnel-steps li:last-child {
				border-bottom: none;
			}
			
			.funnel-icon {
				color: #8C1D40;
				font-size: 14px;
			}
			
			.funnel-name {
				flex: 1;
				font-weight: 500;
			}
			
			.funnel-steps code {
				background: #fff;
				padding: 2px 6px;
				border-radius: 3px;
				font-size: 11px;
				color: #666;
			}
			
			.ehba-analytics-guide {
				background: #fff;
				border: 1px solid #ccc;
				border-radius: 4px;
				padding: 20px;
				margin-top: 20px;
			}
			
			.guide-section {
				margin-bottom: 20px;
				padding-bottom: 20px;
				border-bottom: 1px solid #ddd;
			}
			
			.guide-section:last-child {
				margin-bottom: 0;
				padding-bottom: 0;
				border-bottom: none;
			}
			
			.guide-section h3 {
				color: #8C1D40;
				margin-top: 0;
			}
			
			.guide-section ol,
			.guide-section ul {
				margin: 10px 0;
				padding-left: 30px;
			}
		</style>
	</div>
	<?php
}
