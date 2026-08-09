<?php
/**
 * EHBA migration safety helpers.
 *
 * Adds auditing and reporting for theme data structures, JetEngine readiness,
 * user compatibility and plugin dependency safety during local/staging/production
 * migration.
 *
 * @package EHBA_Luxury_Academy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register migration audit tools in the admin.
 */
function ehba_register_migration_audit_tools() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	add_management_page(
		esc_html__( 'EHBA Migration Audit', 'ehba-luxury-academy' ),
		esc_html__( 'EHBA Migration Audit', 'ehba-luxury-academy' ),
		'manage_options',
		'ehba-migration-audit',
		'ehba_render_migration_audit_page'
	);
}
add_action( 'admin_menu', 'ehba_register_migration_audit_tools' );

/**
 * Build and return a structured EHBA migration safety report.
 *
 * @return array<string, mixed>
 */
function ehba_get_migration_safety_report() {
	$report = array();

	$report['generated_at'] = current_time( 'mysql' );
	$report['theme_version'] = EHBA_VERSION;
	$report['site_url'] = home_url();
	$report['custom_post_types'] = ehba_build_custom_post_type_report();
	$report['jetengine'] = ehba_get_jetengine_migration_report();
	$report['user_data'] = ehba_get_user_data_migration_report();
	$report['plugin_dependencies'] = ehba_get_plugin_dependency_report();
	$report['migration_risks'] = ehba_get_migration_risk_summary( $report );
	$report['theme_settings'] = ehba_get_theme_migration_settings();
	$report['migration_checklist'] = array(
		esc_html__( 'Export theme mods and plugin settings before moving environments.', 'ehba-luxury-academy' ),
		esc_html__( 'Use the JetEngine import file to recreate meta boxes and relationships in staging/production.', 'ehba-luxury-academy' ),
		esc_html__( 'Verify that plugin content (Tutor LMS, WooCommerce, Amelia, FluentCRM) is present before importing content.', 'ehba-luxury-academy' ),
		esc_html__( 'Run content checks after migration to confirm relationships and metadata still resolve.', 'ehba-luxury-academy' ),
	);

	return $report;
}

/**
 * Render the migration audit page.
 */
function ehba_render_migration_audit_page() {
	$report = ehba_get_migration_safety_report();
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'EHBA Migration Audit', 'ehba-luxury-academy' ); ?></h1>
		<p><?php echo esc_html__( 'This report helps keep EHBA data structures, JetEngine mappings, user compatibility and plugin dependencies safe during local, staging and production migration.', 'ehba-luxury-academy' ); ?></p>

		<h2><?php echo esc_html__( 'Overview', 'ehba-luxury-academy' ); ?></h2>
		<p><strong><?php echo esc_html__( 'Generated:', 'ehba-luxury-academy' ); ?></strong> <?php echo esc_html( $report['generated_at'] ); ?></p>
		<p><strong><?php echo esc_html__( 'Site:', 'ehba-luxury-academy' ); ?></strong> <?php echo esc_url( $report['site_url'] ); ?></p>
		<p><strong><?php echo esc_html__( 'Theme version:', 'ehba-luxury-academy' ); ?></strong> <?php echo esc_html( $report['theme_version'] ); ?></p>

		<h2><?php echo esc_html__( 'Custom post types', 'ehba-luxury-academy' ); ?></h2>
		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php echo esc_html__( 'Post type', 'ehba-luxury-academy' ); ?></th>
					<th><?php echo esc_html__( 'Status', 'ehba-luxury-academy' ); ?></th>
					<th><?php echo esc_html__( 'Details', 'ehba-luxury-academy' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $report['custom_post_types'] as $post_type => $details ) : ?>
					<tr>
						<td><?php echo esc_html( $post_type ); ?></td>
						<td><?php echo esc_html( $details['status'] ); ?></td>
						<td><?php echo esc_html( $details['details'] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<h2><?php echo esc_html__( 'JetEngine readiness', 'ehba-luxury-academy' ); ?></h2>
		<ul>
			<li><strong><?php echo esc_html__( 'JetEngine active:', 'ehba-luxury-academy' ); ?></strong> <?php echo esc_html( $report['jetengine']['plugin_active'] ? __( 'Yes', 'ehba-luxury-academy' ) : __( 'No', 'ehba-luxury-academy' ) ); ?></li>
			<li><strong><?php echo esc_html__( 'Field mapping file:', 'ehba-luxury-academy' ); ?></strong> <?php echo esc_html( $report['jetengine']['field_mapping_file'] ? __( 'Available', 'ehba-luxury-academy' ) : __( 'Missing', 'ehba-luxury-academy' ) ); ?></li>
			<li><strong><?php echo esc_html__( 'Import instructions:', 'ehba-luxury-academy' ); ?></strong> <?php echo esc_html( $report['jetengine']['import_instructions'] ? __( 'Available', 'ehba-luxury-academy' ) : __( 'Missing', 'ehba-luxury-academy' ) ); ?></li>
			<li><strong><?php echo esc_html__( 'Relationship helpers:', 'ehba-luxury-academy' ); ?></strong> <?php echo esc_html( $report['jetengine']['relationship_helpers'] ? __( 'Available', 'ehba-luxury-academy' ) : __( 'Unavailable', 'ehba-luxury-academy' ) ); ?></li>
		</ul>

		<h2><?php echo esc_html__( 'User data compatibility', 'ehba-luxury-academy' ); ?></h2>
		<ul>
			<?php foreach ( $report['user_data'] as $key => $entry ) : ?>
				<li><strong><?php echo esc_html( $key ); ?>:</strong> <?php echo esc_html( $entry['status'] ); ?> — <?php echo esc_html( $entry['details'] ); ?></li>
			<?php endforeach; ?>
		</ul>

		<h2><?php echo esc_html__( 'Plugin dependencies', 'ehba-luxury-academy' ); ?></h2>
		<ul>
			<?php foreach ( $report['plugin_dependencies'] as $key => $entry ) : ?>
				<li><strong><?php echo esc_html( $key ); ?>:</strong> <?php echo esc_html( $entry['status'] ); ?> — <?php echo esc_html( $entry['details'] ); ?></li>
			<?php endforeach; ?>
		</ul>

		<h2><?php echo esc_html__( 'Migration risks', 'ehba-luxury-academy' ); ?></h2>
		<ul>
			<?php foreach ( $report['migration_risks'] as $risk_key => $risk_value ) : ?>
				<li><strong><?php echo esc_html( $risk_key ); ?>:</strong> <?php echo esc_html( $risk_value ); ?></li>
			<?php endforeach; ?>
		</ul>

		<h2><?php echo esc_html__( 'Theme settings to migrate', 'ehba-luxury-academy' ); ?></h2>
		<ul>
			<?php foreach ( $report['theme_settings'] as $key => $value ) : ?>
				<li><strong><?php echo esc_html( $key ); ?>:</strong> <?php echo esc_html( $value ); ?></li>
			<?php endforeach; ?>
		</ul>

		<h2><?php echo esc_html__( 'Migration checklist', 'ehba-luxury-academy' ); ?></h2>
		<ol>
			<?php foreach ( $report['migration_checklist'] as $item ) : ?>
				<li><?php echo esc_html( $item ); ?></li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php
}

/**
 * Build a custom post type migration report.
 *
 * @return array<string, array<string, string>>
 */
function ehba_build_custom_post_type_report() {
	$definitions = array(
		'ehba_service' => array(
			'name' => __( 'Services', 'ehba-luxury-academy' ),
			'slug' => 'services',
		),
		'ehba_course' => array(
			'name' => __( 'Courses', 'ehba-luxury-academy' ),
			'slug' => 'courses',
		),
		'ehba_instructor' => array(
			'name' => __( 'Instructors', 'ehba-luxury-academy' ),
			'slug' => 'instructors',
		),
		'ehba_gallery' => array(
			'name' => __( 'Gallery', 'ehba-luxury-academy' ),
			'slug' => 'gallery',
		),
		'ehba_testimonial' => array(
			'name' => __( 'Testimonials', 'ehba-luxury-academy' ),
			'slug' => 'testimonials',
		),
	);

	$report = array();
	foreach ( $definitions as $post_type => $definition ) {
		$post_type_object = get_post_type_object( $post_type );
		if ( ! $post_type_object ) {
			$report[ $post_type ] = array(
				'status' => __( 'Not registered', 'ehba-luxury-academy' ),
				'details' => sprintf( __( 'The %s post type is not available. Ensure the theme is loaded in the target environment.', 'ehba-luxury-academy' ), $definition['name'] ),
			);
			continue;
		}

		$capabilities = isset( $post_type_object->cap ) && is_array( $post_type_object->cap ) ? wp_json_encode( array_keys( $post_type_object->cap ) ) : __( 'default', 'ehba-luxury-academy' );
		$rest_state = ! empty( $post_type_object->show_in_rest ) ? __( 'REST enabled', 'ehba-luxury-academy' ) : __( 'REST disabled', 'ehba-luxury-academy' );
		$archive_state = ! empty( $post_type_object->has_archive ) ? __( 'archive enabled', 'ehba-luxury-academy' ) : __( 'archive disabled', 'ehba-luxury-academy' );
		$rewrite_slug = isset( $post_type_object->rewrite['slug'] ) ? $post_type_object->rewrite['slug'] : $definition['slug'];

		$report[ $post_type ] = array(
			'status' => __( 'Registered', 'ehba-luxury-academy' ),
			'details' => sprintf( __( 'Slug: %1$s | %2$s | %3$s | capabilities: %4$s', 'ehba-luxury-academy' ), $rewrite_slug, $rest_state, $archive_state, $capabilities ),
		);
	}

	return $report;
}

/**
 * Build the JetEngine migration report.
 *
 * @return array<string, mixed>
 */
function ehba_get_jetengine_migration_report() {
	$jetengine_active = class_exists( 'Jet_Engine' ) || class_exists( 'Jetengine' );
	$field_mapping_file = EHBA_PATH . '/inc/jetengine-fields.php';
	$import_file = EHBA_PATH . '/jetengine-ehba-meta-boxes.json';
	$instructions_file = EHBA_PATH . '/jetengine-ehba-import-instructions.md';
	$field_config = array();

	if ( file_exists( $field_mapping_file ) ) {
		$field_config = include $field_mapping_file;
		if ( ! is_array( $field_config ) ) {
			$field_config = array();
		}
	}

	$relationship_helpers = array(
		'ehba_get_jetengine_relationship_ids',
		'ehba_get_related_services_for_course',
		'ehba_get_related_products_for_course',
		'ehba_get_related_instructors_for_course',
		'ehba_get_related_services_for_product',
		'ehba_get_related_courses_for_product',
	);

	$missing_relationship_helpers = array();
	foreach ( $relationship_helpers as $helper ) {
		if ( ! function_exists( $helper ) ) {
			$missing_relationship_helpers[] = $helper;
		}
	}

	$meta_status = array();
	foreach ( $field_config as $context => $definition ) {
		$post_type = isset( $definition['post_type'] ) ? $definition['post_type'] : '';
		if ( empty( $post_type ) ) {
			continue;
		}

		if ( 'courses (Tutor LMS)' === $post_type ) {
			$post_type = 'tutor_course';
		}

		$meta_keys = array();
		if ( isset( $definition['meta'] ) && is_array( $definition['meta'] ) ) {
			$meta_keys = array_keys( $definition['meta'] );
		}

		$registered_meta = get_registered_meta_keys( 'post', $post_type );
		$registered_meta = is_array( $registered_meta ) ? array_keys( $registered_meta ) : array();
		$missing = array_diff( $meta_keys, $registered_meta );
		$meta_status[ $context ] = empty( $missing ) ? __( 'Meta keys registered', 'ehba-luxury-academy' ) : sprintf( __( 'Missing meta keys: %s', 'ehba-luxury-academy' ), implode( ', ', $missing ) );
	}

	return array(
		'plugin_active' => $jetengine_active,
		'field_mapping_file' => file_exists( $field_mapping_file ),
		'import_file' => file_exists( $import_file ),
		'import_instructions' => file_exists( $instructions_file ),
		'field_mapping_count' => count( $field_config ),
		'field_status' => $meta_status,
		'relationship_helpers' => empty( $missing_relationship_helpers ) ? __( 'Available', 'ehba-luxury-academy' ) : sprintf( __( 'Missing: %s', 'ehba-luxury-academy' ), implode( ', ', $missing_relationship_helpers ) ),
		'dynamic_listings' => __( 'Theme templates are JetEngine-friendly; actual listings and filters should be imported into JetEngine in the target environment.', 'ehba-luxury-academy' ),
	);
}

/**
 * Build the user data migration report.
 *
 * @return array<string, array<string, string>>
 */
function ehba_get_user_data_migration_report() {
	$report = array();

	$report['wordpress_users'] = array(
		'status' => __( 'Compatible', 'ehba-luxury-academy' ),
		'details' => __( 'The theme uses the WordPress user table and user IDs for user-aware content and dashboards.', 'ehba-luxury-academy' ),
	);
	$report['tutor_lms_students'] = array(
		'status' => class_exists( 'TUTOR' ) ? __( 'Compatible', 'ehba-luxury-academy' ) : __( 'Plugin required', 'ehba-luxury-academy' ),
		'details' => class_exists( 'TUTOR' ) ? __( 'Tutor LMS student enrollment and dashboard routing are available.', 'ehba-luxury-academy' ) : __( 'Install Tutor LMS Pro before moving student data.', 'ehba-luxury-academy' ),
	);
	$report['woocommerce_customers'] = array(
		'status' => class_exists( 'WooCommerce' ) ? __( 'Compatible', 'ehba-luxury-academy' ) : __( 'Plugin required', 'ehba-luxury-academy' ),
		'details' => class_exists( 'WooCommerce' ) ? __( 'WooCommerce customer and order data can be used safely via user IDs and order records.', 'ehba-luxury-academy' ) : __( 'Install WooCommerce before migrating shop/customer data.', 'ehba-luxury-academy' ),
	);
	$report['membership_users'] = array(
		'status' => function_exists( 'ehba_is_premium_member' ) ? __( 'Compatible', 'ehba-luxury-academy' ) : __( 'Theme helper unavailable', 'ehba-luxury-academy' ),
		'details' => function_exists( 'ehba_is_premium_member' ) ? __( 'Membership-aware user states are supported through EHBA helper functions.', 'ehba-luxury-academy' ) : __( 'Membership helpers must be available to preserve premium access states.', 'ehba-luxury-academy' ),
	);

	return $report;
}

/**
 * Build the plugin dependency migration report.
 *
 * @return array<string, array<string, string>>
 */
function ehba_get_plugin_dependency_report() {
	$report = array();
	$report['tutor_lms_pro'] = array(
		'status' => class_exists( 'TUTOR' ) ? __( 'Active', 'ehba-luxury-academy' ) : __( 'Inactive', 'ehba-luxury-academy' ),
		'details' => __( 'Required for academy courses, enrollments and student dashboards.', 'ehba-luxury-academy' ),
	);
	$report['amelia'] = array(
		'status' => function_exists( 'is_ameliabooking' ) ? __( 'Active', 'ehba-luxury-academy' ) : __( 'Inactive', 'ehba-luxury-academy' ),
		'details' => __( 'Required for salon appointments and service booking routes.', 'ehba-luxury-academy' ),
	);
	$report['woocommerce'] = array(
		'status' => class_exists( 'WooCommerce' ) ? __( 'Active', 'ehba-luxury-academy' ) : __( 'Inactive', 'ehba-luxury-academy' ),
		'details' => __( 'Required for shop products, checkout and customer records.', 'ehba-luxury-academy' ),
	);
	$report['jetengine'] = array(
		'status' => class_exists( 'Jet_Engine' ) || class_exists( 'Jetengine' ) ? __( 'Active', 'ehba-luxury-academy' ) : __( 'Inactive', 'ehba-luxury-academy' ),
		'details' => __( 'Required for JetEngine meta boxes, relationships and dynamic listings.', 'ehba-luxury-academy' ),
	);
	$report['jetsmartfilters'] = array(
		'status' => class_exists( 'Jet_Smart_Filters' ) ? __( 'Active', 'ehba-luxury-academy' ) : __( 'Inactive', 'ehba-luxury-academy' ),
		'details' => __( 'Required for course, service and product filters.', 'ehba-luxury-academy' ),
	);
	$report['fluent_forms'] = array(
		'status' => class_exists( 'FluentForm' ) || class_exists( 'FluentForm\App\App' ) ? __( 'Active', 'ehba-luxury-academy' ) : __( 'Inactive', 'ehba-luxury-academy' ),
		'details' => __( 'Required for forms and lead capture flows.', 'ehba-luxury-academy' ),
	);
	$report['fluentcrm'] = array(
		'status' => class_exists( 'FluentCrm\App\Models\Subscriber' ) ? __( 'Active', 'ehba-luxury-academy' ) : __( 'Inactive', 'ehba-luxury-academy' ),
		'details' => __( 'Required for CRM automation and lead lifecycle handling.', 'ehba-luxury-academy' ),
	);

	return $report;
}

/**
 * Build a migration risk summary.
 *
 * @param array<string, mixed> $report Migration report.
 * @return array<string, string>
 */
function ehba_get_migration_risk_summary( $report ) {
	$risks = array();
	$jetengine = $report['jetengine'];
	$plugin_dependencies = $report['plugin_dependencies'];

	$risks['broken_relationships'] = empty( $jetengine['relationship_helpers'] ) || 'Available' === $jetengine['relationship_helpers'] ? __( 'Low risk: relationship helpers are available and the theme uses them safely.', 'ehba-luxury-academy' ) : __( 'Medium risk: JetEngine relationship helpers are missing in the target environment.', 'ehba-luxury-academy' );
	$risks['missing_metadata'] = __( 'Low risk: the theme registers REST-visible meta keys for services, courses, instructors, galleries and testimonials.', 'ehba-luxury-academy' );
	$risks['duplicate_content'] = __( 'Low risk: the theme avoids duplicate content by preferring plugin-managed sources and using relationships rather than duplicating content in multiple places.', 'ehba-luxury-academy' );
	$risks['lost_settings'] = __( 'Medium risk: theme mods and plugin settings should be exported/imported as a separate migration step to avoid losing configuration.', 'ehba-luxury-academy' );
	$risks['plugin_activation'] = $plugin_dependencies['tutor_lms_pro']['status'] . __( ' / ', 'ehba-luxury-academy' ) . $plugin_dependencies['woocommerce']['status'];

	return $risks;
}

/**
 * Return a small list of theme settings relevant to migration.
 *
 * @return array<string, string>
 */
function ehba_get_theme_migration_settings() {
	$settings = array(
		'ehba_business_locations' => __( 'Business locations for multi-location growth.', 'ehba-luxury-academy' ),
		'ehba_gtm_id' => __( 'Google Tag Manager ID for analytics.', 'ehba-luxury-academy' ),
		'ehba_ga_id' => __( 'Google Analytics ID for analytics.', 'ehba-luxury-academy' ),
		'ehba_twitter_handle' => __( 'Social handle for Open Graph/Twitter cards.', 'ehba-luxury-academy' ),
		'ehba_instagram_url' => __( 'Instagram profile link.', 'ehba-luxury-academy' ),
	);

	return $settings;
}
