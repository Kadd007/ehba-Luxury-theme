<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="ehba-section ehba-academy">
	<div class="ehba-container">
		<h2><?php esc_html_e( 'Professional Academy', 'ehba-luxury-academy' ); ?></h2>
		<p><?php esc_html_e( 'Accredited courses, in-person and online.', 'ehba-luxury-academy' ); ?></p>
		<div class="ehba-grid">
			<?php
			$courses = get_posts( array( 'post_type' => 'ehba_course', 'posts_per_page' => 6 ) );
			if ( $courses ) {
				foreach ( $courses as $post ) {
					setup_postdata( $post );
					get_template_part( 'template-parts/cards/course-card' );
				}
				wp_reset_postdata();
			} else {
				echo '<p>' . esc_html__( 'No courses available.', 'ehba-luxury-academy' ) . '</p>';
			}
			?>
		</div>
	</div>
</div>